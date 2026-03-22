<template>
  <div>
    <h2 class="mb-4">Featured Animes</h2>
    <div v-if="loading" class="text-center">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>
    <div v-else-if="error" class="alert alert-danger">
      {{ error }}
    </div>
    <div v-else class="row">
      <anime-card
          v-for="anime in animes.slice(0, 4)"
          :key="anime.id"
          :anime="anime"
      />
    </div>
  </div>
</template>

<script>
import { useAnimeStore } from '../stores/animeStore'
import { onMounted } from 'vue'
import AnimeCard from './AnimeCard.vue'

export default {
  components: {
    AnimeCard
  },
  setup() {
    const animeStore = useAnimeStore()

    onMounted(async () => {
      if (animeStore.animes.length === 0) {
        await animeStore.fetchAnimes()
      }
    })

    return {
      animes: animeStore.animes,
      loading: animeStore.loading,
      error: animeStore.error
    }
  }
}
</script>