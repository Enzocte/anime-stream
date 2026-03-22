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

    <div v-else-if="anime" class="row">
      <div class="col-lg-8">
        <!-- Video Player -->
        <div class="card bg-dark mb-4">
          <div class="ratio ratio-16x9">
            <div class="d-flex align-items-center justify-content-center bg-black text-white video-player">
              <div class="text-center">
                <i class="bi bi-play-circle fs-1 mb-3"></i>
                <h5>Video Player</h5>
                <p class="text-muted">{{ anime.nom }} - Episode {{ currentEpisode }}</p>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h4 class="card-title mb-0">{{ anime.nom }} - Episode {{ currentEpisode }}</h4>
              <div>
                <span class="badge bg-primary">Sub</span>
                <span class="badge bg-secondary">HD</span>
              </div>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <div class="btn-group">
                <button
                    class="btn btn-sm btn-outline-secondary"
                    :disabled="currentEpisode <= 1"
                    @click="goToEpisode(currentEpisode - 1)"
                >
                  <i class="bi bi-arrow-left"></i> Previous
                </button>
                <button
                    class="btn btn-sm btn-outline-secondary"
                    :disabled="currentEpisode >= totalEpisodes"
                    @click="goToEpisode(currentEpisode + 1)"
                >
                  Next <i class="bi bi-arrow-right"></i>
                </button>
              </div>
              <div>
                <button class="btn btn-sm btn-outline-warning" @click="addToWatchlist">
                  <i class="bi bi-bookmark-plus"></i> Add to Watchlist
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Episode Information -->
        <div class="card bg-dark mb-4">
          <div class="card-header d-flex justify-content-between">
            <h5 class="mb-0">Episode Information</h5>
            <span class="text-muted">Aired: {{ formatDate(anime.createdAt) }}</span>
          </div>
          <div class="card-body">
            <p>{{ anime.description }}</p>

            <div class="d-flex mb-3">
              <div class="me-3">
                <i class="bi bi-eye"></i> {{ (Math.random() * 100000).toFixed(0) }} views
              </div>
              <div class="me-3">
                <i class="bi bi-hand-thumbs-up"></i> {{ (Math.random() * 5000).toFixed(0) }}
              </div>
              <div>
                <i class="bi bi-hand-thumbs-down"></i> {{ (Math.random() * 100).toFixed(0) }}
              </div>
            </div>

            <div class="d-flex">
              <button class="btn btn-sm btn-outline-primary me-2">
                <i class="bi bi-share"></i> Share
              </button>
              <button class="btn btn-sm btn-outline-danger">
                <i class="bi bi-flag"></i> Report
              </button>
            </div>
          </div>
        </div>

        <!-- Comments Section -->
        <div class="card bg-dark">
          <div class="card-header">
            <h5 class="mb-0">Comments ({{ comments.length }})</h5>
          </div>
          <div class="card-body">
            <!-- Comment Form -->
            <div class="mb-4">
              <textarea
                  v-model="newComment"
                  class="form-control mb-2"
                  rows="3"
                  placeholder="Add a comment..."
              ></textarea>
              <button class="btn btn-primary" @click="postComment">Post Comment</button>
            </div>

            <!-- Comments List -->
            <div class="comment-list">
              <div v-for="(comment, index) in comments" :key="index" class="d-flex mb-4">
                <div class="flex-shrink-0">
                  <div class="avatar bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                    <i class="bi bi-person"></i>
                  </div>
                </div>
                <div class="ms-3">
                  <div class="d-flex align-items-center mb-1">
                    <h6 class="mb-0 me-2">{{ comment.username }}</h6>
                    <small class="text-muted">{{ comment.time }}</small>
                  </div>
                  <p>{{ comment.text }}</p>
                  <div>
                    <button class="btn btn-sm btn-link text-light p-0 me-2">
                      <i class="bi bi-hand-thumbs-up"></i> {{ comment.likes }}
                    </button>
                    <button class="btn btn-sm btn-link text-light p-0 me-2">
                      <i class="bi bi-hand-thumbs-down"></i> {{ comment.dislikes }}
                    </button>
                    <button class="btn btn-sm btn-link text-light p-0">Reply</button>
                  </div>
                </div>
              </div>

              <div v-if="comments.length >= 3" class="text-center mt-3">
                <button class="btn btn-outline-light">Load More Comments</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <!-- Episode List -->
        <div class="card bg-dark mb-4">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Episodes</h5>
            <div class="dropdown">
              <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                Season 1
              </button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Season 1</a></li>
              </ul>
            </div>
          </div>
          <div class="list-group list-group-flush">
            <a
                v-for="i in totalEpisodes"
                :key="i"
                :class="['list-group-item', 'list-group-item-action', 'bg-dark', i === currentEpisode ? 'active' : '']"
                @click.prevent="goToEpisode(i)"
                href="#"
            >
              <div class="d-flex w-100 justify-content-between">
                <h6 class="mb-1">Episode {{ i }}</h6>
                <small>24:15</small>
              </div>
              <small class="text-muted">{{ anime.nom }} - Episode {{ i }}</small>
            </a>
          </div>
        </div>

        <!-- Related Animes -->
        <div class="card bg-dark">
          <div class="card-header">
            <h5 class="mb-0">You May Also Like</h5>
          </div>
          <div class="list-group list-group-flush">
            <a
                v-for="relatedAnime in relatedAnimes"
                :key="relatedAnime.id"
                :href="`/app/animes/${relatedAnime.id}`"
                class="list-group-item list-group-item-action bg-dark"
            >
              <div class="d-flex">
                <div class="flex-shrink-0" style="width: 80px; height: 45px;">
                  <img
                      v-if="relatedAnime.imagePath"
                      :src="relatedAnime.imagePath"
                      class="img-fluid h-100 w-100 object-fit-cover"
                      :alt="relatedAnime.nom"
                  >
                  <div v-else class="bg-secondary h-100 d-flex align-items-center justify-content-center">
                    <i class="bi bi-image"></i>
                  </div>
                </div>
                <div class="ms-3">
                  <h6 class="mb-0">{{ relatedAnime.nom }}</h6>
                  <div class="d-flex small">
                    <span class="me-2"><i class="bi bi-star-fill text-warning"></i> {{ relatedAnime.rating || '4.8' }}</span>
                    <span class="text-muted">{{ relatedAnime.episodes || '24' }} episodes</span>
                  </div>
                </div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted, watch } from 'vue'
import { useAnimeStore } from '../stores/animeStore'
import { useRoute, useRouter } from 'vue-router'

export default {
  setup() {
    const animeStore = useAnimeStore()
    const route = useRoute()
    const router = useRouter()

    const currentEpisode = ref(parseInt(route.query.episode || '1'))
    const totalEpisodes = ref(12)
    const newComment = ref('')
    const comments = ref([
      {
        username: 'User1',
        time: '2 days ago',
        text: 'This episode was amazing! The animation quality was top-notch and the story keeps getting better.',
        likes: 42,
        dislikes: 3
      },
      {
        username: 'AnimeFan',
        time: '3 days ago',
        text: 'The fight scene at the end was epic. Can\'t wait for the next episode!',
        likes: 28,
        dislikes: 1
      },
      {
        username: 'OtakuMaster',
        time: '5 days ago',
        text: 'This is definitely becoming one of my favorite anime series of all time.',
        likes: 17,
        dislikes: 0
      }
    ])
    const relatedAnimes = ref([])

    const loadRelatedAnimes = async () => {
      if (animeStore.currentAnime && animeStore.currentAnime.id) {
        try {
          const response = await fetch(`/api/animes/${animeStore.currentAnime.id}/related`)
          if (response.ok) {
            relatedAnimes.value = await response.json()
          }
        } catch (error) {
          console.error('Failed to load related animes:', error)
          // Fallback to random animes if API fails
          if (animeStore.animes.length > 0) {
            relatedAnimes.value = animeStore.animes
                .filter(a => a.id !== parseInt(route.params.id))
                .sort(() => 0.5 - Math.random())
                .slice(0, 5)
          }
        }
      }
    }

    onMounted(async () => {
      await animeStore.fetchAnimeById(route.params.id)
      if (animeStore.currentAnime) {
        totalEpisodes.value = animeStore.currentAnime.episodes || 12
        await loadRelatedAnimes()
      }
    })

    watch(() => animeStore.currentAnime, async (newAnime) => {
      if (newAnime) {
        totalEpisodes.value = newAnime.episodes || 12
        await loadRelatedAnimes()
      }
    })

    const goToEpisode = (episode) => {
      if (episode < 1 || episode > totalEpisodes.value) return
      currentEpisode.value = episode
      router.replace({ query: { ...route.query, episode } })
    }

    const addToWatchlist = () => {
      // This would call an API to add to watchlist
      console.log('Added to watchlist:', animeStore.currentAnime?.id, 'Episode:', currentEpisode.value)
      // Visual feedback
      const btn = document.querySelector('.btn-outline-warning')
      if (btn) {
        btn.innerHTML = '<i class="bi bi-bookmark-check-fill"></i> Added to Watchlist'
        btn.classList.remove('btn-outline-warning')
        btn.classList.add('btn-warning')
      }
    }

    const postComment = () => {
      if (!newComment.value.trim()) return

      comments.value.unshift({
        username: 'You',
        time: 'Just now',
        text: newComment.value,
        likes: 0,
        dislikes: 0
      })

      newComment.value = ''
    }

    const formatDate = (dateString) => {
      if (!dateString) return 'Unknown date'
      const date = new Date(dateString)
      return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      })
    }

    return {
      anime: computed(() => animeStore.currentAnime),
      loading: computed(() => animeStore.loading),
      error: computed(() => animeStore.error),
      currentEpisode,
      totalEpisodes,
      newComment,
      comments,
      relatedAnimes,
      goToEpisode,
      addToWatchlist,
      postComment,
      formatDate
    }
  }
}
</script>

<style scoped>
.video-player {
  cursor: pointer;
}

.object-fit-cover {
  object-fit: cover;
}
</style>