<?php
namespace App\DataFixtures;

use App\Entity\Animes;
use App\Entity\Categories;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class AnimeFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager) : void
    {
        $categorieRepository = $manager->getRepository(Categories::class);
        $categories = $categorieRepository->findAll();

        if (empty($categories)) {
            throw new \RuntimeException('Categories must be loaded before animes. Please run CategorieFixtures first.');
        }

        $getCategory = function(string $nom) use ($categories) {
            foreach ($categories as $category) {
                if ($category->getNom() === $nom) {
                    return $category;
                }
            }
            return null;
        };

        $animes = [
            [
                'nom' => 'Attack on Titan',
                'description' => 'In a world where humanity lives within cities surrounded by enormous walls that protect them from gigantic man-eating humanoids referred to as Titans, the story follows Eren Yeager, his adopted sister Mikasa Ackerman, and their friend Armin Arlert, whose lives are changed forever after a Colossal Titan breaches the wall of their home town.',
                'nbEpisode' => 87,
                'note' => 4.8,
                'image' => 'https://cdn.myanimelist.net/images/anime/10/47347.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'Demon Slayer',
                'description' => 'A family is attacked by demons and only two members survive - Tanjiro and his sister Nezuko, who is turning into a demon slowly. Tanjiro sets out to become a demon slayer to avenge his family and cure his sister.',
                'nbEpisode' => 44,
                'note' => 4.7,
                'image' => 'https://cdn.myanimelist.net/images/anime/1286/99889.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'My Hero Academia',
                'description' => 'In a world where people with superpowers (called "Quirks") are the norm, middle school student Izuku Midoriya has no powers. Despite this, he dreams of becoming a superhero himself. He is scouted by All Might, Japan\'s greatest hero, who shares his powers with Izuku after recognizing his value.',
                'nbEpisode' => 138,
                'note' => 4.5,
                'image' => 'https://cdn.myanimelist.net/images/anime/10/78745.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'One Punch Man',
                'description' => 'The story of Saitama, a hero who can defeat any opponent with a single punch but seeks to find a worthy opponent after growing bored by a lack of challenge due to his overwhelming strength.',
                'nbEpisode' => 24,
                'note' => 4.6,
                'image' => 'https://cdn.myanimelist.net/images/anime/12/76049.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Fullmetal Alchemist: Brotherhood',
                'description' => 'Two brothers search for a Philosopher\'s Stone after an attempt to revive their deceased mother goes wrong, leaving them in damaged physical forms.',
                'nbEpisode' => 64,
                'note' => 4.9,
                'image' => 'https://cdn.myanimelist.net/images/anime/1223/96541.jpg',
                'categorie' => 'Aventure'
            ],
            [
                'nom' => 'Death Note',
                'description' => 'A high school student discovers a supernatural notebook that grants its user the ability to kill anyone whose name and face they know. The series centers around his attempt to create and rule a world cleansed of evil using the notebook, and the complex conflict between himself and those who try to stop him.',
                'nbEpisode' => 37,
                'note' => 4.7,
                'image' => 'https://cdn.myanimelist.net/images/anime/9/9453.jpg',
                'categorie' => 'Thriller'
            ],
            [
                'nom' => 'Naruto: Shippuden',
                'description' => 'Naruto Uzumaki, is a loud, hyperactive, adolescent ninja who constantly searches for approval and recognition, as well as to become Hokage, who is acknowledged as the leader and strongest of all ninja in the village.',
                'nbEpisode' => 500,
                'note' => 4.5,
                'image' => 'https://cdn.myanimelist.net/images/anime/5/17407.jpg',
                'categorie' => 'Aventure'
            ],
            [
                'nom' => 'Jujutsu Kaisen',
                'description' => 'A boy swallows a cursed talisman - the finger of a demon - and becomes cursed himself. He enters a shaman\'s school to be able to locate the demon\'s other body parts and thus exorcise himself.',
                'nbEpisode' => 38,
                'note' => 4.8,
                'image' => 'https://cdn.myanimelist.net/images/anime/1171/109222.jpg',
                'categorie' => 'Surnaturel'
            ],
            [
                'nom' => 'Spy x Family',
                'description' => 'A spy, an assassin, and a telepath come together to pose as a family for their own individual reasons, unaware of each other\'s true identities.',
                'nbEpisode' => 37,
                'note' => 4.6,
                'image' => 'https://cdn.myanimelist.net/images/anime/1441/122795.jpg',
                'categorie' => 'Comédie'
            ],
            [
                'nom' => 'Tokyo Revengers',
                'description' => 'A 26-year-old man learns he can time-leap back to his middle school days. He goes back in time to save his ex-girlfriend who was killed by the Tokyo Manji Gang.',
                'nbEpisode' => 48,
                'note' => 4.3,
                'image' => 'https://cdn.myanimelist.net/images/anime/1839/122012.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'Hunter x Hunter',
                'description' => 'The story focuses on a young boy named Gon Freecss, who discovers that his father, who he was told was dead, is actually alive and a world-renowned Hunter. Gon decides to become a Hunter as well, and eventually finds his father.',
                'nbEpisode' => 148,
                'note' => 4.8,
                'image' => 'https://cdn.myanimelist.net/images/anime/1337/99013.jpg',
                'categorie' => 'Aventure'
            ],
            [
                'nom' => 'Vinland Saga',
                'description' => 'Thorfinn pursues a journey with his father\'s killer in order to take revenge and end his life in a duel as an honorable Viking warrior.',
                'nbEpisode' => 48,
                'note' => 4.7,
                'image' => 'https://cdn.myanimelist.net/images/anime/1500/103005.jpg',
                'categorie' => 'Action'
            ],
            // Additional animes
            [
                'nom' => 'Steins;Gate',
                'description' => 'A self-proclaimed mad scientist rents out a room to make ends meet, but his hobby of inventing futuristic gadgets soon becomes a life-and-death struggle as he works to prevent a global catastrophe.',
                'nbEpisode' => 24,
                'note' => 4.9,
                'image' => 'https://cdn.myanimelist.net/images/anime/5/73199.jpg',
                'categorie' => 'Science-fiction'
            ],
            [
                'nom' => 'Your Lie in April',
                'description' => 'A piano prodigy who lost his ability to play after suffering a traumatic event meets a violinist who helps him return to the music world.',
                'nbEpisode' => 22,
                'note' => 4.7,
                'image' => 'https://cdn.myanimelist.net/images/anime/3/72929.jpg',
                'categorie' => 'Romance'
            ],
            [
                'nom' => 'Made in Abyss',
                'description' => 'An orphaned girl descends into a vast and treacherous abyss to find her mother, joining a team of cave raiders along the way.',
                'nbEpisode' => 13,
                'note' => 4.8,
                'image' => 'https://cdn.myanimelist.net/images/anime/6/86733.jpg',
                'categorie' => 'Aventure'
            ],
            [
                'nom' => 'Violet Evergarden',
                'description' => 'A former soldier learns to reintegrate into society after a war by working as a ghostwriter and understanding the meaning of the words "I love you."',
                'nbEpisode' => 13,
                'note' => 4.8,
                'image' => 'https://cdn.myanimelist.net/images/anime/1795/95088.jpg',
                'categorie' => 'Drame'
            ],
            [
                'nom' => 'Re:Zero',
                'description' => 'A high school student is transported to another world and discovers he has the ability to return to a certain point in time after dying.',
                'nbEpisode' => 50,
                'note' => 4.6,
                'image' => 'https://cdn.myanimelist.net/images/anime/1711/110623.jpg',
                'categorie' => 'Fantastique'
            ],
            [
                'nom' => 'Mushoku Tensei',
                'description' => 'A 34-year-old unemployed shut-in is reincarnated into a world of magic after dying in a traffic accident, determined to live his new life without regrets.',
                'nbEpisode' => 23,
                'note' => 4.7,
                'image' => 'https://cdn.myanimelist.net/images/anime/1530/117776.jpg',
                'categorie' => 'Fantastique'
            ],
            [
                'nom' => 'Mob Psycho 100',
                'description' => 'A psychic middle schooler tries to live a normal life and keep his growing powers under control, even though he constantly gets into trouble.',
                'nbEpisode' => 37,
                'note' => 4.8,
                'image' => 'https://cdn.myanimelist.net/images/anime/1918/96303.jpg',
                'categorie' => 'Surnaturel'
            ],
            [
                'nom' => 'Neon Genesis Evangelion',
                'description' => 'A teenage boy is recruited to pilot a giant mechanical unit designed to fight against mysterious and powerful beings called Angels.',
                'nbEpisode' => 26,
                'note' => 4.5,
                'image' => 'https://cdn.myanimelist.net/images/anime/1314/108941.jpg',
                'categorie' => 'Mecha'
            ],
            [
                'nom' => 'Haikyuu!!',
                'description' => 'A high school student joins his school\'s volleyball team, aiming to overcome his small stature and become a great player.',
                'nbEpisode' => 85,
                'note' => 4.7,
                'image' => 'https://cdn.myanimelist.net/images/anime/7/76014.jpg',
                'categorie' => 'Slice of Life'
            ],
            [
                'nom' => 'Kaguya-sama: Love is War',
                'description' => 'Two top students in love with each other engage in mind games to try to force the other to confess their feelings first.',
                'nbEpisode' => 36,
                'note' => 4.7,
                'image' => 'https://cdn.myanimelist.net/images/anime/1295/106551.jpg',
                'categorie' => 'Romance'
            ],
            [
                'nom' => 'Chainsaw Man',
                'description' => 'A young man with the ability to transform parts of his body into chainsaws makes a contract with a devil to hunt down other devils to pay off his dead father\'s debt.',
                'nbEpisode' => 12,
                'note' => 4.6,
                'image' => 'https://cdn.myanimelist.net/images/anime/1806/126216.jpg',
                'categorie' => 'Action'
            ],
            [
                'nom' => 'Berserk',
                'description' => 'A former mercenary, now known as the "Black Swordsman," seeks revenge against his former friend who betrayed his mercenary band.',
                'nbEpisode' => 25,
                'note' => 4.8,
                'image' => 'https://cdn.myanimelist.net/images/anime/1384/119988.jpg',
                'categorie' => 'Action'
            ],
        ];

        foreach ($animes as $i => $animeData) {
            $anime = new Animes(
                null,
                $animeData['nom'],
                $animeData['description'],
                $animeData['image'],
                $animeData['nbEpisode'],
                $animeData['note']
            );

            // Assign the specified category to each anime
            if (isset($animeData['categorie'])) {
                $category = $getCategory($animeData['categorie']);
                if ($category) {
                    $anime->setCategorie($category);
                }
            }

            $manager->persist($anime);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CategorieFixtures::class,
        ];
    }
}