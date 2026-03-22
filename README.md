# Anime Streaming Platform

A Symfony-based web application for browsing, filtering, and viewing anime content.

## Features

- Browse anime catalog with filtering options
- Filter anime by categories
- View detailed anime information
- See related anime recommendations based on category
- Responsive design for all devices

## Technical Stack

- **Backend**: Symfony 6+, PHP 8+
- **Database**: Doctrine ORM with MySQL/PostgreSQL
- **Frontend**: Bootstrap 5, Twig templates
- **Styling**: Custom CSS with Bootstrap theming

## Project Structure

- `src/Entity/`: Database entities (Anime, Categorie)
- `src/Controller/`: Application controllers
- `src/DataFixtures/`: Sample data fixtures
- `templates/`: Twig templates for rendering views

## Setup Instructions

1. Clone the repository
2. Install dependencies:
   ```
   composer install
   ```
3. Configure your database in `.env`
4. Create database and run migrations:
   ```
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```
5. Load sample data:
   ```
   php bin/console doctrine:fixtures:load
   ```
6. Start the development server:
   ```
   symfony server:start
   ```

## Current Functionality

- Homepage with featured anime
- Browse all anime with category filtering
- Detailed anime page showing information and specifications
- Related anime recommendations based on same category
- Basic UI components (navigation, cards, details)

## Roadmap

- User authentication and profiles
- Favorites and watch lists
- Comments and ratings
- Advanced search functionality
- Video streaming integration

## License

This project is licensed under the MIT License.