<template>
  <div>
    <h1 class="mb-4">Anime Library</h1>

    <div class="mb-4">
      <div class="input-group">
        <input
            type="text"
            class="form-control bg-dark text-light"
            placeholder="Search anime..."
            v-model="searchTerm"
        >
        <button class="btn btn-primary" type="button">
          <i class="bi bi-search"></i> Search
        </button>
      </div>
    </div>

    <div v-if="loading" class="text-center my-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>

    <div v-else-if="error" class="alert alert-danger">
      {{ error }}
    </div>

    <div v-else class="row">
      <anime-card
          v-for="anime in filteredAnimes"
          :key="anime.id"
          :anime="anime"
      />
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useAnimeStore } from '../stores/animeStore'
import AnimeCard from '../components/AnimeCard.vue'

export default {
  components: {
    AnimeCard
  },
  setup() {
    const animeStore = useAnimeStore()
    const searchTerm = ref('')

    onMounted(async () => {
      if (animeStore.animes.length === 0) {
        await animeStore.fetchAnimes()
      }
    })

    const filteredAnimes = computed(() => {
      if (!searchTerm.value) return animeStore.animes

      return animeStore.animes.filter(anime =>
          anime.nom.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
          anime.description.toLowerCase().includes(searchTerm.value.toLowerCase())
      )
    })

    return {
      animes: animeStore.animes,
      loading: animeStore.loading,
      error: animeStore.error,
      searchTerm,
      filteredAnimes
    }
  }
}
</script>