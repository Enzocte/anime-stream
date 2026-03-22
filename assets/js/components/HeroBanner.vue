<template>
  <div class="card bg-dark text-white mb-4">
    <div class="card-body text-center py-5">
      <h1 class="display-4">{{ title }}</h1>
      <p class="lead">Discover and watch your favorite anime series</p>
      <router-link to="/animes" class="btn btn-primary btn-lg">Browse Animes</router-link>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    title: {
      type: String,
      default: 'AnimeStream'
    }
  }
}
</script>