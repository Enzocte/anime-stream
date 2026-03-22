import requests
from bs4 import BeautifulSoup
import mysql.connector
import time

def search_anime(anime_name, retries=3, backoff_factor=1):
    url = "https://api.myanimelist.net/v2/anime"
    params = {
        "q": anime_name,
        "limit": 5,
        "fields": "id,title,synopsis,episodes,mean,genres,main_picture"
    }
    headers = {
        "X-MAL-CLIENT-ID": "5649145621b57b812727155df7a4cd8a"
    }

    for attempt in range(retries):
        try:
            response = requests.get(url, headers=headers, params=params)
            response.raise_for_status()  # Raise an HTTPError for bad responses (4xx and 5xx)
            return response.json()
        except requests.exceptions.HTTPError as http_err:
            print(f"HTTP error occurred: {http_err} - Response: {response.text}")
            if response.status_code == 500:
                time.sleep(backoff_factor * (2 ** attempt))  # Exponential backoff
            else:
                break
        except Exception as err:
            print(f"Other error occurred: {err}")
            break
    return None


def insert_anime(anime_data):
    conn = mysql.connector.connect(
        host="192.168.1.38",
        port=3306,
        user="root",
        password="2712",
        database="AnimeStreaming"
    )
    cursor = conn.cursor()

    for anime in anime_data["data"]:
        anime_info = anime["node"]
        id_anime = anime_info["id"]
        title = anime_info["title"]
        synopsis = anime_info.get("synopsis", "Pas de description")
        episodes = anime_info.get("episodes", 0)
        score = anime_info.get("mean", 0.0)
        image = anime_info["main_picture"]["medium"]

        cursor.execute("SELECT COUNT(*) FROM animes WHERE id = %s", (id_anime,))
        if cursor.fetchone()[0] == 0:
            sql = """
            INSERT INTO animes (id, nom, description, image_path)
            VALUES (%s, %s, %s, %s)
            """
            cursor.execute(sql, (id_anime, title, synopsis, image))
            print(f"Inserted anime: {title}")

            # Handle categories separately
            for genre in anime_info.get("genres", []):
                category_name = genre["name"]

                # Ensure category exists
                cursor.execute("SELECT id FROM categories WHERE nom = %s", (category_name,))
                result = cursor.fetchone()

                if result:
                    category_id = result[0]
                else:
                    cursor.execute("INSERT INTO categories (nom) VALUES (%s)", (category_name,))
                    category_id = cursor.lastrowid

                # Link anime to category
                cursor.execute(
                    "INSERT IGNORE INTO anime_categories (anime_id, categorie_id) VALUES (%s, %s)",
                    (id_anime, category_id)
                )

    conn.commit()
    cursor.close()
    conn.close()

def scrape_streaming_site_info(url):
    response = requests.get(url)
    if response.status_code != 200:  # Removed the extra closing parenthesis
        print(f"Failed to retrieve the page. Status code: {response.status_code}")
        return None

    soup = BeautifulSoup(response.content, 'html.parser')

    title_tag = soup.find('h4', id='titreOeuvre')
    title = title_tag.text.strip() if title_tag else 'Title not found'

    description_tag = soup.find('p', class_='text-sm text-gray-400 mt-2')
    description = description_tag.text.strip() if description_tag else 'Description not found'

    genre_tag = soup.find('a', class_='text-sm text-gray-300 mt-2')
    genre = genre_tag.text.strip() if genre_tag else 'Genre not found'

    image_tag = soup.find('img', id='coverOeuvre')
    image_url = image_tag['src'] if image_tag else 'Image URL not found'

    anime_info = {
        'title': title,
        'description': description,
        'genre': genre,
        'image_url': image_url
    }

    print(f"Scraped anime info: {anime_info}")
    return anime_info

def scrape_streaming_site_links(url):
    response = requests.get(url)
    if response.status_code != 200:
        print(f"Failed to retrieve the page. Status code: {response.status_code}")
        return None

    soup = BeautifulSoup(response.content, 'html.parser')

    link_tags = soup.find_all('a', class_='flex divide-x')
    links = [link_tag['href'] for link_tag in link_tags if 'href' in link_tag.attrs]

    return {'Links': links}

def scrape_streaming_site_cat(url):
    response = requests.get(url)
    if response.status_code != 200:
        print(f"Failed to retrieve the page. Status code: {response.status_code}")
        return None

    soup = BeautifulSoup(response.content, 'html.parser')

    link_tags = soup.find_all('label', class_='text-center m-1 text-white font-medium text-xs cursor-pointer')
    links = [link_tag.text.strip() for link_tag in link_tags]

    return {'Links': links}


def insert_scraped_anime(anime_info):
    conn = mysql.connector.connect(
        host="192.168.1.38",
        port=3306,
        user="root",
        password="2712",
        database="AnimeStreaming"
    )
    cursor = conn.cursor()

    cursor.execute("SELECT COUNT(*) FROM animes WHERE nom = %s", (anime_info['title'],))
    if cursor.fetchone()[0] == 0:
        # Remove 'categorie' from the column list
        sql = """
        INSERT INTO animes (nom, description, image_path)
        VALUES (%s, %s, %s)
        """
        cursor.execute(sql, (anime_info['title'], anime_info['description'], anime_info['image_url']))

        # Get the inserted anime's ID
        cursor.execute("SELECT id FROM animes WHERE nom = %s", (anime_info['title'],))
        anime_id = cursor.fetchone()[0]

        # Handle categories separately
        categories = anime_info['genre'].split(', ')
        for category in categories:
            # First ensure the category exists
            cursor.execute("SELECT id FROM categories WHERE nom = %s", (category,))
            result = cursor.fetchone()
            if result:
                category_id = result[0]
                # Link anime to category
                cursor.execute(
                    "INSERT INTO anime_categories (anime_id, categorie_id) VALUES (%s, %s)",
                    (anime_id, category_id)
                )

        print(f"Inserted scraped anime: {anime_info['title']}")

    conn.commit()
    cursor.close()
    conn.close()


def insert_scraped_cat(category):
    conn = mysql.connector.connect(
        host="192.168.1.38",
        port=3306,
        user="root",
        password="2712",
        database="AnimeStreaming"
    )
    cursor = conn.cursor()

    cursor.execute("SELECT COUNT(*) FROM categories WHERE nom = %s", (category,))
    if cursor.fetchone()[0] == 0:
        sql = """
        INSERT INTO categories (nom)
        VALUES (%s)
        """
        cursor.execute(sql, (category,))
        print(f"Inserted category: {category}")

    conn.commit()
    cursor.close()
    conn.close()


def categorize_animes():
    conn = mysql.connector.connect(
        host="192.168.1.38",
        port=3306,
        user="root",
        password="2712",
        database="AnimeStreaming"
    )
    cursor = conn.cursor()

    try:
        # Get all animes that don't have categories assigned yet
        cursor.execute("""
            SELECT a.id, a.nom
            FROM animes a
            LEFT JOIN anime_categories ac ON a.id = ac.anime_id
            WHERE ac.anime_id IS NULL
        """)

        animes_without_categories = cursor.fetchall()

        if not animes_without_categories:
            print("All animes already have categories assigned.")
            return

        # For each anime, search for appropriate categories
        for anime_id, anime_name in animes_without_categories:
            # Search for anime info using MAL API to get genres
            anime_data = search_anime(anime_name)

            if anime_data and "data" in anime_data and len(anime_data["data"]) > 0:
                anime_info = anime_data["data"][0]["node"]

                if "genres" in anime_info:
                    for genre in anime_info["genres"]:
                        category_name = genre["name"]

                        # Check if category exists
                        cursor.execute("SELECT id FROM categories WHERE nom = %s", (category_name,))
                        result = cursor.fetchone()

                        if result:
                            category_id = result[0]
                        else:
                            # Create category if it doesn't exist
                            cursor.execute("INSERT INTO categories (nom) VALUES (%s)", (category_name,))
                            conn.commit()  # Commit after category insert
                            category_id = cursor.lastrowid

                        # Insert into junction table
                        try:
                            cursor.execute(
                                "INSERT INTO anime_categories (anime_id, categorie_id) VALUES (%s, %s)",
                                (anime_id, category_id)
                            )
                            conn.commit()  # Commit after each association
                            print(f"Assigned category '{category_name}' to anime '{anime_name}'")
                        except mysql.connector.Error as err:
                            print(f"Error assigning category: {err}")

            # Commit after processing each anime
            conn.commit()

    except mysql.connector.Error as err:
        print(f"Database error: {err}")
        conn.rollback()
    finally:
        cursor.close()
        conn.close()

def main():
    # Scrape links from all 27 pages
    base_url = "https://anime-sama.fr/catalogue/index.php?type%5B0%5D=Anime&langue%5B0%5D=VOSTFR&search=&page="
    all_links = []
    for page in range(1, 28):
        url = base_url + str(page)
        page_links = scrape_streaming_site_links(url)
        if page_links:
            all_links.extend(page_links['Links'])

    # Scrape and insert anime details for each link
    for link in all_links:
        anime_info = scrape_streaming_site_info(link)
        if anime_info:
            insert_scraped_anime(anime_info)

    # Categorize animes
    categorize_animes()

if __name__ == "__main__":
    main()