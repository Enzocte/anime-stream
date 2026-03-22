import { createRouter, createWebHistory } from 'vue-router'
import AnimeList from '../views/AnimeList.vue'
import AnimeDetails from '../views/AnimeDetails.vue'
import AnimeWatch from '../views/AnimeWatch.vue'

const routes = [
    {
        path: '/',
        name: 'home',
        component: AnimeList
    },
    {
        path: '/animes/:id',
        name: 'anime-details',
        component: AnimeDetails
    },
    {
        path: '/animes/:id/watch',
        name: 'anime-watch',
        component: AnimeWatch,
        props: (route) => ({
            episode: parseInt(route.query.episode || '1')
        })
    }
]

const router = createRouter({
    history: createWebHistory('/app'),
    routes
})

export default router