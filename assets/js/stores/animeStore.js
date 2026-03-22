import { defineStore } from 'pinia'
import axios from 'axios'

export const useAnimeStore = defineStore('anime', {
    state: () => ({
        animes: [],
        currentAnime: null,
        loading: false,
        error: null
    }),

    actions: {
        async fetchAnimes() {
            this.loading = true
            this.error = null

            try {
                const response = await axios.get('/api/animes')
                this.animes = response.data
            } catch (error) {
                console.error('Error fetching animes:', error)
                this.error = 'Failed to load animes. Please try again later.'
            } finally {
                this.loading = false
            }
        },

        async fetchAnimeById(id) {
            this.loading = true
            this.error = null

            try {
                const response = await axios.get(`/api/animes/${id}`)
                this.currentAnime = response.data
            } catch (error) {
                console.error(`Error fetching anime ${id}:`, error)
                this.error = 'Failed to load anime details. Please try again later.'
            } finally {
                this.loading = false
            }
        }
    }
})