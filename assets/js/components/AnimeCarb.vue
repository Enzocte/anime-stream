<template>
  <div class="col-md-3 mb-4">
    <div class="card bg-dark h-100">
      <img
          :src="anime.imagePath ? anime.imagePath : 'https://placehold.co/600x400/333/white?text=No+Image'"
          class="card-img-top"
          :alt="anime.nom"
      >
      <div class="card-body">
        <h5 class="card-title">{{ anime.nom }}</h5>
        <p class="card-text text-truncate">{{ anime.description }}</p>
      </div>
      <div class="card-footer">
        <router-link :to="`/animes/${anime.id}`" class="btn btn-primary btn-sm w-100">
          View Details
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    anime: {
      type: Object,
      required: true
    }
  }
}
</script>