# Compte Rendu Technique : Projet AnimeStream

## 1. Descriptif du projet

### 1.1 Contexte et objectifs

Le projet AnimeStream a été conçu pour répondre à un besoin d'apprentissage approfondi des technologies modernes de développement web, tout en créant une plateforme de streaming d'animés fonctionnelle. Dans un contexte où les services de streaming légaux ne proposent pas toujours un catalogue exhaustif d'animés, ce projet explore les aspects techniques du streaming en ligne.

> **Point clé :** Ce projet a une double finalité : éducative (comprendre les mécanismes du streaming web) et pratique (développer une application complète utilisant les frameworks modernes).

Les objectifs principaux étaient :
- Créer une interface utilisateur intuitive et responsive pour la consultation d'animés
- Implémenter un système de gestion des utilisateurs avec des fonctionnalités de profil
- Développer un backend robuste pour gérer les données des animés et leurs métadonnées
- Mettre en place un système de scraping éthique pour alimenter la base de données
- Intégrer des fonctionnalités sociales comme les commentaires et les favoris
- Respecter les normes d'éco-conception et d'accessibilité web

### 1.2 Fonctionnalités principales

Le site AnimeStream propose un ensemble de fonctionnalités centrées sur l'expérience utilisateur :

1. **Catalogue d'animés** :
    - Browsing par catégories
    - Recherche avec filtres avancés
    - Affichage des informations détaillées (synopsis, nom, catégorie, etc.)

2. **Système utilisateur** :
    - Inscription et authentification
    - Profils personnalisables avec avatars
    - Gestion des préférences

3. **Visionnage d'animés** :
    - Lecture des épisodes en streaming
    - Suivi automatique des épisodes visionnés
    - Reprise de la lecture à l'endroit exact de l'arrêt précédent

4. **Fonctionnalités sociales** :
    - Liste personnelle de favoris ("My List")
    - Système de commentaires par épisode
    - Partage sur réseaux sociaux

5. **Recommandations** :
    - Suggestions basées sur l'historique de visionnage
    - Section "Animes populaires" sur la page d'accueil
    - Affichage des dernières sorties

### 1.3 Architecture générale

L'architecture du projet suit un modèle MVC (Modèle-Vue-Contrôleur) hybride, combinant Symfony pour le backend et Vue.js pour certaines parties du frontend :

```
AnimeStream/
├── assets/              # Assets frontend (JS, CSS, Vue components)
│   ├── js/              # JavaScript et composants Vue.js
│   │   ├── components/  # Composants Vue réutilisables
│   │   ├── router/      # Configuration du routeur Vue
│   │   ├── stores/      # Store Pinia pour la gestion d'état
│   │   └── views/       # Pages Vue complètes
│   └── styles/          # Feuilles de style CSS
├── public/              # Fichiers publics (images, uploads)
├── src/                 # Code source Symfony
│   ├── Controller/      # Contrôleurs d'application et API
│   ├── Entity/          # Entités de base de données
│   ├── Repository/      # Requêtes et logique d'accès aux données
│   └── Service/         # Services métier (upload, dates, etc.)
└── templates/           # Templates Twig pour le rendu côté serveur
```

Le système suit une architecture hybride où :
- Le backend Symfony gère l'authentification, la persistance et la logique métier
- Vue.js gère les interfaces dynamiques et les interactions riches
- Une API REST sert de pont entre les deux couches

### 1.4 Choix techniques justifiés

| Technologie | Alternative considérée | Justification du choix |
|-------------|------------------------|------------------------|
| **Symfony** | Laravel, Express.js | Framework PHP mature avec écosystème riche, sécurité native et ORM performant (Doctrine) |
| **Vue.js** | React, Angular | Courbe d'apprentissage douce, modèle de composants simple, excellente intégration avec Symfony via Webpack Encore |
| **Pinia** | Vuex | API plus simple et moderne, meilleure intégration TypeScript, performances optimisées |
| **MySQL** | PostgreSQL, MongoDB | Compatibilité parfaite avec phpMyAdmin, support transactionnel, familiarité avec l'écosystème |
| **Bootstrap** | Tailwind CSS, Bulma | Rapidité de développement, composants prêts à l'emploi, personnalisation via variables SCSS |

Ces choix techniques ont été guidés par :
- La volonté de respecter le cahier des charges initial
- L'équilibre entre la productivité et la performance
- La facilité de maintenance à long terme
- La possibilité d'étendre les fonctionnalités dans le futur

## 2. Outils et méthodologie utilisés

### 2.1 Stack technique

La stack technique complète du projet AnimeStream comprend :

**Backend :**
- PHP 8.2 - Langage de programmation principal
- Symfony 6.4 - Framework PHP
- Doctrine ORM - Mapping objet-relationnel
- API Platform - Framework pour création d'API REST

**Frontend :**
- JavaScript ES6+ - Langage pour la logique client
- Vue.js 3 - Framework frontend progressif
- Pinia - Gestion d'état pour Vue.js
- Bootstrap 5 - Framework CSS
- Webpack Encore - Compilation et bundling

**Base de données :**
- MySQL 8.0 - Système de gestion de base de données
- phpMyAdmin - Interface d'administration

**Sécurité :**
- Symfony Security - Authentification et autorisation
- CSRF Protection - Protection contre les attaques CSRF
- Sanitization des entrées utilisateurs

**Infrastructure :**
- Composer - Gestionnaire de dépendances PHP
- npm - Gestionnaire de packages JavaScript
- Git - Contrôle de version
- Docker - Conteneurisation (environnement de développement)

### 2.2 Outils de développement

Le développement a été réalisé avec les outils suivants :

- **IDE :** PhpStorm 2024.2.4
    - Plugins : Symfony Support, PHP Annotations, Database Tools
    - Intégration Git native
    - Débogueur Xdebug

- **Contrôle de version :**
    - Git avec méthodologie de commits sémantiques
    - GitHub pour l'hébergement du dépôt

- **Tests et qualité :**
    - PHPUnit pour les tests unitaires
    - ESLint pour la validation du code JavaScript
    - PHP_CodeSniffer pour les standards de codage PHP

- **Déploiement :**
    - CI/CD via GitHub Actions
    - Docker pour la conteneurisation

### 2.3 phpMyAdmin

phpMyAdmin a joué un rôle central dans le développement du projet :

- **Conception de la base de données :**
    - Création visuelle des tables et relations
    - Définition des contraintes et indexation
    - Documentation automatique du schéma

- **Administration des données :**
    - Import/export des jeux de données initiaux
    - Vérification des données en temps réel
    - Exécution de requêtes SQL complexes pour le débogage

- **Optimisation :**
    - Analyse des performances des requêtes
    - Optimisation des index
    - Monitoring de l'utilisation

> **Point clé :** phpMyAdmin a permis une itération rapide sur le modèle de données sans quitter l'environnement de développement, accélérant considérablement le processus de création et validation des entités.

### 2.4 Méthodologie de développement

Le projet a été mené selon une méthodologie Agile simplifiée, adaptée pour un développeur unique :

- **Sprints courts** de 2 semaines
- **Kanban personnel** pour le suivi des tâches
- **Revues de code** auto-appliquées à la fin de chaque fonctionnalité
- **Documentation continue** intégrée au processus de développement

La progression a suivi cette séquence :

1. Définition des entités et conception de la base de données
2. Développement du backend Symfony (contrôleurs, services)
3. Création des templates Twig de base
4. Intégration progressive de Vue.js pour les composants dynamiques
5. Implémentation des fonctionnalités sociales (commentaires, favoris)
6. Optimisations de performance et UX
7. Tests et corrections de bugs

### 2.5 Organisation du travail

Le projet s'est déroulé sur une période de trois mois, organisé comme suit :

| Phase | Durée | Activités principales |
|-------|-------|----------------------|
| **Analyse et conception** | 2 semaines | Définition des besoins, maquettage, conception BDD |
| **Setup technique** | 1 semaine | Configuration environnement, structure du projet |
| **Développement core** | 4 semaines | Entités, API, fonctionnalités de base |
| **Frontend et UX** | 3 semaines | Composants Vue.js, intégration CSS |
| **Fonctionnalités avancées** | 2 semaines | Système de commentaires, liste personnelle |
| **Testing et optimisation** | 1 semaine | Tests utilisateurs, performance, sécurité |
| **Documentation et finalisation** | 1 semaine | Documentation technique, déploiement |

Les priorités ont été définies selon la valeur ajoutée pour l'utilisateur, en commençant par les fonctionnalités essentielles de navigation et visionnage.

## 3. Présentation des résultats obtenus

### 3.1 Interface utilisateur

L'interface d'AnimeStream a été conçue pour être intuitive, réactive et visuellement attrayante, s'inspirant des meilleures plateformes de streaming actuelles.

#### Page d'accueil

La page d'accueil présente :
- Un hero banner dynamique mettant en avant les animés populaires
- Une section "Featured Animes" avec sélection éditoriale
- Des carousels par catégories pour faciliter la découverte

**[Emplacement capture d'écran : Homepage montrant le hero banner avec un anime en vedette et les sections de recommandations en dessous]**

#### Détail d'anime

La page de détail offre :
- Informations complètes sur l'anime 
- Liste des épisodes disponibles avec statut de visionnage
- Système de notation et commentaires
- Boutons d'action (ajouter aux favoris, partager)

**[Emplacement capture d'écran : Page détaillée d'un anime montrant les métadonnées, la liste des épisodes et les actions disponibles]**

#### Player vidéo

Le lecteur vidéo intègre :
- Contrôles de lecture personnalisés
- Option de qualité variable
- Mémorisation de la position de lecture
- Navigation entre épisodes

**[Emplacement capture d'écran : Player vidéo en cours de lecture avec les contrôles visibles]**

#### Profil utilisateur

La page de profil comprend :
- Informations personnelles et avatar personnalisable

**[Emplacement capture d'écran : Page de profil utilisateur montrant les informations personnelles et l'historique de visionnage]**

### 3.2 Fonctionnalités développées

#### Système d'authentification

Le système utilise Symfony Security avec :
- Inscription avec validation par email
- Connexion sécurisée avec protection CSRF
- Récupération de mot de passe
- Maintien de session sécurisée

```php
// Extrait du SecurityController.php
#[Route('/login', name: 'app_login')]
public function login(AuthenticationUtils $authenticationUtils): Response
{
    $error = $authenticationUtils->getLastAuthenticationError();
    $lastUsername = $authenticationUtils->getLastUsername();

    return $this->render('security/login.html.twig', [
        'last_username' => $lastUsername,
        'error' => $error,
    ]);
}
```

#### Gestion des animés

La gestion du catalogue implémente :
- CRUD complet pour les entités Animes et Episodes
- Catégorisation multi-niveaux
- Filtrage avancé par genre, année, popularité
- Stockage optimisé des métadonnées

#### Suivi de visionnage

Le système de suivi permet :
- Marquage automatique des épisodes visionnés
- Reprise de lecture à la position exacte
- Suggestions basées sur l'historique
- Statistiques de visionnage personnelles

```php
// Extrait du WatchController.php
#[Route('/watch/{id}/progress', name: 'app_watch_progress', methods: ['POST'])]
public function saveProgress(Episode $episode, Request $request): JsonResponse
{
    $user = $this->getUser();
    $progress = $request->request->get('progress', 0);
    
    $watchedEpisode = $this->watchedRepository->findOneBy([
        'user' => $user,
        'episode' => $episode
    ]);
    
    if (!$watchedEpisode) {
        $watchedEpisode = new WatchedEpisodes();
        $watchedEpisode->setUser($user);
        $watchedEpisode->setEpisode($episode);
    }
    
    $watchedEpisode->setProgress($progress);
    $watchedEpisode->setUpdatedAt(new \DateTime());
    
    if ($progress > 90) {
        $watchedEpisode->setCompleted(true);
    }
    
    $this->entityManager->persist($watchedEpisode);
    $this->entityManager->flush();
    
    return $this->json(['status' => 'success']);
}
```

#### Intégration Vue.js

Les composants Vue.js dynamiques incluent :
- Carousels animés pour les listes d'animés
- Système de commentaires en temps réel
- Gestion de la liste de favoris sans rechargement
- Player vidéo interactif

```javascript
// Extrait du composant FeaturedAnimes.vue
<template>
  <div class="featured-animes">
    <h2 class="section-title">{{ title }}</h2>
    <div class="anime-carousel">
      <div v-for="anime in animes" :key="anime.id" class="anime-card">
        <router-link :to="{ name: 'AnimeDetails', params: { id: anime.id }}">
          <div class="anime-poster">
            <img :src="anime.poster" :alt="anime.title">
            <div class="anime-info">
              <h3>{{ anime.title }}</h3>
              <div class="anime-meta">
                <span>{{ anime.year }}</span>
                <span>{{ anime.episodes }} episodes</span>
              </div>
            </div>
          </div>
        </router-link>
      </div>
    </div>
  </div>
</template>
```

### 3.3 Base de données

Le schéma de base de données comprend 6 entités principales avec leurs relations :

1. **Animes** : Informations générales sur les animés
2. **Categories** : Catégorisation des animés
3. **Episodes** : Détails des épisodes individuels
4. **Utilisateur** : Données utilisateurs et authentification
5. **Commentaire** : Système de commentaires
6. **WatchedEpisodes** : Suivi du visionnage

#### Structure relationnelle

```
Animes ───┬─── Categories (ManyToMany)
          │
          └─── Episodes (OneToMany)
                  │
                  └─── WatchedEpisodes (OneToMany)
                           │
                           └─── Utilisateur (ManyToOne)
                  
Utilisateur ───┬─── Commentaire (OneToMany)
               │
               └─── WatchedEpisodes (OneToMany)
```

#### Optimisations

La base de données a été optimisée pour :
- Indexation stratégique des champs de recherche fréquente
- Clés étrangères avec contraintes d'intégrité
- Utilisation de procédures stockées pour les opérations complexes
- Normalisation pour éviter la redondance
- 
## 4. Éco-conception web

### 4.1 Référentiels RGAA et RGESN

#### RGAA (Référentiel Général d'Amélioration de l'Accessibilité)

Le projet a été développé en suivant les recommandations du RGAA 4.1, assurant une accessibilité pour tous les utilisateurs :

- **Perception** : Alternatives textuelles pour les contenus non-textuels
- **Utilisabilité** : Navigation au clavier complète
- **Compréhension** : Contenus lisibles et prévisibles
- **Robustesse** : Compatibilité avec les technologies d'assistance

#### RGESN (Référentiel Général d'Écoconception de Service Numérique)

L'application respecte les principes du RGESN à travers :

- **Sobriété fonctionnelle** : Fonctionnalités limitées à l'essentiel
- **Frugalité des ressources** : Optimisation des requêtes et du stockage
- **Achats responsables** : Choix d'hébergeurs écologiques
- **Durabilité logicielle** : Architecture extensible et maintenable

> **Point clé :** L'éco-conception n'est pas une fonctionnalité ajoutée mais une approche intégrée dès la conception, impactant toutes les décisions techniques.

### 4.2 Optimisation des ressources

#### Images et médias

- [x] Utilisation du format WebP pour les images (30-40% plus léger que JPEG)
- [x] Redimensionnement automatique des images uploadées
- [x] Compression des images sans perte de qualité perceptible
- [x] Chargement différé (lazy loading) des images hors-écran

```php
// Extrait du service FileUploader.php
public function optimizeImage(string $path, int $maxWidth = 800): void
{
    $imagine = new Imagine();
    $image = $imagine->open($path);
    $size = $image->getSize();
    
    if ($size->getWidth() > $maxWidth) {
        $ratio = $size->getHeight() / $size->getWidth();
        $newHeight = (int)($maxWidth * $ratio);
        
        $image->resize(new Box($maxWidth, $newHeight))
              ->save($path, ['jpeg_quality' => 80]);
    }
    
    // Conversion en WebP si le navigateur le supporte
    if ($this->webpSupported) {
        $webpPath = pathinfo($path, PATHINFO_DIRNAME) . '/' . 
                    pathinfo($path, PATHINFO_FILENAME) . '.webp';
        $image->save($webpPath, ['webp_quality' => 80]);
    }
}
```

#### CSS et JavaScript

- [x] Minification et concaténation des fichiers CSS et JavaScript
- [x] Tree-shaking pour éliminer le code non utilisé
- [x] Chargement asynchrone des scripts non-critiques
- [x] Utilisation des CSS variables pour réduire la duplication

```javascript
// Extrait de webpack.config.js
Encore
    .setOutputPath('public/build/')
    .setPublicPath('/build')
    .addEntry('app', './assets/js/app.js')
    .splitEntryChunks()
    .enableSingleRuntimeChunk()
    .cleanupOutputBeforeBuild()
    .enableSourceMaps(!Encore.isProduction())
    .enableVersioning(Encore.isProduction())
    .configureBabelPresetEnv((config) => {
        config.useBuiltIns = 'usage';
        config.corejs = 3;
    })
    .enableVueLoader()
    .enableSassLoader()
    .configureImageRule({
        type: 'asset',
        maxSize: 8 * 1024, // 8kb - inline if smaller
    })
    .configureTerserPlugin((options) => {
        options.terserOptions = {
            compress: {
                drop_console: true,
            },
        }
    })
```

### 4.3 Bonnes pratiques implémentées

#### Mise en cache

- [x] Cache HTTP avec en-têtes ETag et Last-Modified
- [x] Cache applicatif avec Symfony Cache
- [x] Service Worker pour le fonctionnement hors-ligne partiel
- [x] Stratégie "Cache-First" pour les assets statiques

```php
// Extrait du Controller avec configuration de cache
#[Route('/api/animes', name: 'api_animes')]
#[Cache(maxage: 3600, public: true)]
public function getAnimes(): JsonResponse
{
    $animes = $this->animeRepository->findAll();
    return $this->json($animes, 200, [], ['groups' => 'anime:list']);
}
```

#### Lazy loading

- [x] Chargement différé des composants Vue non-critiques
- [x] Import dynamique des modules JavaScript
- [x] Pagination pour limiter le chargement initial de données
- [x] Attribut `loading="lazy"` sur les images

```javascript
// Exemple de route avec composant chargé dynamiquement
const routes = [
  {
    path: '/anime/:id',
    name: 'AnimeDetails',
    component: () => import(/* webpackChunkName: "anime-details" */ '../views/AnimeDetails.vue')
  }
]
```

### 4.4 Accessibilité

Le site respecte les standards WCAG 2.1 niveau AA avec :

- [x] Structure sémantique HTML5 (`<header>`, `<nav>`, `<main>`, etc.)
- [x] Navigation au clavier complète (focus visible, ordre logique)
- [x] Contraste de couleurs suffisant (ratio minimum 4.5:1)
- [x] Textes alternatifs pour toutes les images
- [x] ARIA labels pour les éléments interactifs complexes
- [x] Compatibilité avec les lecteurs d'écran

```html
<!-- Exemple de composant accessible -->
<button 
  class="play-button" 
  aria-label="Play episode" 
  @click="playEpisode"
  :disabled="!episodeLoaded">
  <i class="bi bi-play-fill" aria-hidden="true"></i>
</button>
```

## 5. Conclusion

### 5.1 Objectifs atteints

Le projet AnimeStream a atteint ses objectifs principaux :

- ✅ Création d'une plateforme de streaming d'animés fonctionnelle
- ✅ Implémentation d'un backend robuste avec Symfony
- ✅ Intégration de composants dynamiques avec Vue.js
- ✅ Mise en place d'un système de gestion utilisateur complet
- ✅ Respect des normes d'accessibilité et d'éco-conception
- ✅ Acquisition de compétences techniques avancées

> **Point clé :** Ce projet démontre qu'il est possible de créer une application web moderne et performante tout en respectant les principes d'éco-conception et d'accessibilité.

### 5.2 Difficultés rencontrées

Plusieurs défis ont dû être surmontés durant le développement :

| Difficulté | Solution appliquée |
|------------|-------------------|
| Intégration Symfony/Vue.js | Utilisation de Webpack Encore et API Platform |
| Performance du streaming | Mise en cache des segments vidéo et preloading |
| Upload de fichiers volumineux | Implémentation d'upload en chunks et barre de progression |
| Compatibilité mobile | Approche Mobile-First et tests sur différents appareils |
| Protection contre le scraping abusif | Mise en place de throttling et monitoring |

### 5.3 Critiques constructives

Malgré les succès, plusieurs aspects du projet peuvent être améliorés :

- L'API pourrait être mieux documentée avec OpenAPI/Swagger
- L'internationalisation n'a pas été implémentée complètement
- Certaines optimisations de requêtes SQL pourraient réduire davantage la charge serveur
- Une PWA (Progressive Web App) complète améliorerait l'expérience mobile

### 5.4 Apports personnels

Ce projet a permis de développer plusieurs compétences clés :

- Maîtrise approfondie de Symfony et son écosystème
- Compréhension avancée de Vue.js et des SPA (Single Page Applications)
- Sensibilisation aux enjeux d'éco-conception et d'accessibilité
- Amélioration des compétences en optimisation de performance
- Gestion de projet solo avec méthodologie agile adaptée

### 5.5 Perspectives d'évolution

Les évolutions futures envisagées pour AnimeStream comprennent :

1. **Fonctionnalités supplémentaires :**
    - Système de recommandation basé sur l'IA
    - Mode hors-ligne complet via PWA
    - Support multi-langues pour les sous-titres

2. **Améliorations techniques :**
    - Migration vers une architecture microservices
    - Intégration de WebAssembly pour le décodage vidéo
    - Implémentation de WebRTC pour le partage de visionnage

3. **Éco-conception avancée :**
    - Adaptation automatique de la qualité vidéo selon l'empreinte carbone
    - Intégration d'un "mode sombre" par défaut pour économiser l'énergie
    - Affichage de l'impact écologique des choix utilisateurs

Le projet AnimeStream a non seulement permis de créer une application fonctionnelle mais aussi d'explorer les bonnes pratiques de développement web moderne, avec une attention particulière portée à l'impact environnemental et à l'accessibilité. Cette expérience constitue une base solide pour de futurs développements respectueux des standards actuels de l'industrie.