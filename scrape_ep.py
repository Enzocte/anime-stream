import time
import json
import re
from playwright.async_api import async_playwright
import requests
from bs4 import BeautifulSoup
import mysql.connector
import asyncio
from scrape import scrape_streaming_site_info
from scrape import scrape_streaming_site_links
import argparse
import os
import sys

# Debugging information
print(f"Script directory: {os.path.dirname(os.path.abspath(__file__))}")
print(f"Files in directory: {os.listdir(os.path.dirname(os.path.abspath(__file__)))}")
print(f"Python path: {sys.path}")

async def scrape_season(base_url, season, anime_id):
    season_url = f"{base_url}/saison{season}/vostfr/"
    async with async_playwright() as p:
        browser = await p.chromium.launch(headless=False)
        context = await browser.new_context(
            user_agent="Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36",
            extra_http_headers={
                "Accept-Language": "en-US,en;q=0.9",
                "Referer": "https://anime-sama.fr/"
            }
        )

        page = await context.new_page()
        await page.goto(season_url)
        await page.wait_for_load_state("domcontentloaded", timeout=90000)

        # Handle pop-up if it appears
        if await page.is_visible("text=J'ACCEPTE"):
            await page.click("text=J'ACCEPTE")

        if await page.is_visible("#msgErrorEp"):
            print(f"Season {season} does not exist at {season_url}")
            await browser.close()
            return None

        try:
            await page.wait_for_selector("#selectEpisodes", state="visible", timeout=60000)
        except:
            print(f"No episodes found for {season_url}")
            await browser.close()
            return None

        episode_options = await page.query_selector_all("#selectEpisodes option")
        total_episodes = len(episode_options)

        local_storage = await page.evaluate(f'''() => {{
            const key = "savedEpNb/{season_url}";
            return localStorage.getItem(key);
        }}''')

        current_episode = 1
        if local_storage:
            match = re.search(r'Episode (\d+)', local_storage)
            if match:
                current_episode = int(match.group(1))

        conn = mysql.connector.connect(
            host="192.168.1.38",
            port=3306,
            user="root",
            password="2712",
            database="AnimeStreaming"
        )
        cursor = conn.cursor()

        # No seasons table insertion needed

        for ep_num in range(current_episode, total_episodes + 1):
            await page.select_option("#selectEpisodes", f"Episode {ep_num}")
            await page.wait_for_timeout(2000)

            lecteurs = await page.query_selector_all("#selectLecteurs option")

            for i in range(len(lecteurs)):
                await page.select_option("#selectLecteurs", index=i)
                await page.wait_for_timeout(2000)

                if not await page.is_visible("text=vidéo indisponible"):
                    break

            await page.wait_for_selector("#playerDF", state="attached")
            iframe_src = await page.evaluate('() => document.querySelector("#playerDF").src')

            # Check if episode already exists to avoid duplicates
            cursor.execute("SELECT id FROM episode WHERE anime_id = %s AND numero = %s",
                          (anime_id, ep_num))
            if cursor.fetchone() is None:
                cursor.execute(
                    "INSERT INTO episode (anime_id, numero, lien) VALUES (%s, %s, %s)",
                    (anime_id, ep_num, iframe_src)
                )
                print(f"Added episode {ep_num} for anime_id {anime_id}")

            await page.evaluate(f'''() => {{
                const key = "savedEpNb/{season_url}";
                localStorage.setItem(key, "Episode {ep_num}");
            }}''')

            if ep_num < total_episodes:
                await page.click("#nextEpisode")
                await page.wait_for_load_state("domcontentloaded", timeout=90000)

        conn.commit()
        cursor.close()
        conn.close()

        print(f"Scraping terminé pour la saison {season}. Données insérées dans la base de données.")

        await browser.close()
        return True

async def scrape_7seeds_streaming(base_url, anime_id):
    season = 1
    while True:
        season_url = f"{base_url}/saison{season}/vostfr/"
        async with async_playwright() as p:
            browser = await p.chromium.launch(headless=False)
            context = await browser.new_context(
                user_agent="Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36",
                extra_http_headers={
                    "Accept-Language": "en-US,en;q=0.9",
                    "Referer": "https://anime-sama.fr/"
                }
            )
            page = await context.new_page()
            await page.goto(season_url)
            await page.wait_for_load_state("domcontentloaded", timeout=90000)

            if await page.is_visible("#msgErrorEp"):
                print(f"Season {season} does not exist at {season_url}")
                await browser.close()
                break

            result = await scrape_season(base_url, season, anime_id)
            if not result:
                break
            season += 1

def get_anime_id(anime_title):
    conn = mysql.connector.connect(
        host="192.168.1.38",
        port=3306,
        user="root",
        password="2712",
        database="AnimeStreaming"
    )
    cursor = conn.cursor()

    cursor.execute("SELECT id FROM animes WHERE nom = %s", (anime_title,))
    result = cursor.fetchone()
    anime_id = result[0] if result else None

    cursor.close()
    conn.close()
    return anime_id

async def main():
    base_url = "https://anime-sama.fr/catalogue/index.php?type%5B0%5D=Anime&langue%5B0%5D=VOSTFR&search=&page="
    all_links = []
    for page in range(1, 28):
        url = base_url + str(page)
        page_links = scrape_streaming_site_links(url)
        if page_links:
            all_links.extend(page_links['Links'])

    for link in all_links:
        anime_info = scrape_streaming_site_info(link)
        if anime_info:
            anime_id = get_anime_id(anime_info['title'])
            await scrape_7seeds_streaming(link, anime_id)


# Add this near the bottom of the file, before the main function call
if __name__ == "__main__":
    parser = argparse.ArgumentParser(description='Scrape anime episodes')
    parser.add_argument('--anime_id', type=int, help='ID of the anime to scrape')
    args = parser.parse_args()

    if args.anime_id:
        # Get anime details from database
        conn = mysql.connector.connect(
            host="192.168.1.38",
            port=3306,
            user="root",
            password="2712",
            database="AnimeStreaming"
        )
        cursor = conn.cursor(dictionary=True)
        cursor.execute("SELECT id, nom FROM animes WHERE id = %s", (args.anime_id,))
        anime = cursor.fetchone()
        cursor.close()
        conn.close()

        if anime:
            # Find the URL for this anime from anime-sama.fr
            base_url = "https://anime-sama.fr/catalogue/index.php?type%5B0%5D=Anime&langue%5B0%5D=VOSTFR&search=" + anime['nom']
            page_links = scrape_streaming_site_links(base_url)

            if page_links and page_links['Links']:
                anime_link = page_links['Links'][0]  # Assume first result is correct
                asyncio.run(scrape_7seeds_streaming(anime_link, anime['id']))
            else:
                print(f"Could not find anime {anime['nom']} on streaming site")
    else:
        # Original behavior - scrape all anime
        asyncio.run(main())