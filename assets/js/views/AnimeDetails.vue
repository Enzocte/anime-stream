<template>
  <div>
    <div v-if="loading" class="text-center my-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>

    <div v-else-if="error" class="alert alert-danger">
      {{ error }}
    </div>

    <div v-else-if="anime">
      <div class="row mb-4">
        <div class="col-md-4">
          <img
              :src="anime.imagePath ? anime.imagePath : 'https://placehold.co/600x800/333/white?text=No+Image'"
              class="img-fluid rounded"
              :alt="anime.nom"
          >
        </div>
        <div class="col-md-8">
          <h1>{{ anime.nom }}</h1>

          <div class="mb-3">
            <span
                v-for="category in anime.categories"
                :key="category.id"
                class="badge bg-secondary me-1"
            >
              {{ category.nom }}
            </span>
          </div>

          <p>{{ anime.description }}</p>

          <div class="d-flex mb-4">
            <router-link
                :to="`/animes/${anime.id}/watch`"
                class="btn btn-primary me-2"
            >
              <i class="bi bi-play-fill"></i> Watch Now
            </router-link>
            <button class="btn btn-outline-light">
              <i class="bi bi-heart"></i> Add to Favorites
            </button>
          </div>

          <div class="row g-3">
            <div class="col-6 col-md-3">
              <div class="card bg-dark text-center p-2">
                <div class="fs-4 mb-1">{{ anime.episodes || '??' }}</div>
                <div class="small text-muted">Episodes</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card bg-dark text-center p-2">
                <div class="fs-4 mb-1">{{ anime.rating || '?' }} <i class="bi bi-star-fill text-warning small"></i></div>
                <div class="small text-muted">Rating</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card bg-dark text-center p-2">
                <div class="fs-4 mb-1">{{ anime.releaseYear || '?' }}</div>
                <div class="small text-muted">Year</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card bg-dark text-center p-2">
                <div class="fs-4 mb-1">{{ anime.status || '?' }}</div>
                <div class="small text-muted">Status</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Episodes -->
      <div class="card bg-dark mb-4">
        <div class="card-header">
          <h3>Episodes</h3>
        </div>
        <div class="card-body">
          <div class="list-group bg-dark">
            <a
                v-for="i in 12"
                :key="i"
                :href="`/animes/${anime.id}/watch?episode=${i}`"
                class="list-group-item list-group-item-action bg-dark"
            >
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <strong>Episode {{ i }}</strong>
                  <div class="text-muted small">Episode Title</div>
                </div>
                <span class="badge bg-primary">24:15</span>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { computed, onMounted } from 'vue'
import { useAnimeStore } from '../stores/animeStore'
import { useRoute } from 'vue-router'

export default {
  setup() {
    const animeStore = useAnimeStore()
    const route = useRoute()

    onMounted(async () => {
      await animeStore.fetchAnimeById(route.params.id)
    })

    return {
      anime: computed(() => animeStore.currentAnime),
      loading: computed(() => animeStore.loading),
      error: computed(() => animeStore.error)
    }
  }
}
</script>