<template>
  <div>
    <hero-banner title="Welcome to AnimeStream Vue Edition" />
    <featured-animes />
  </div>
</template>

<script>
import HeroBanner from '../components/HeroBanner.vue'
import FeaturedAnimes from '../components/FeaturedAnimes.vue'

export default {
  components: {
    HeroBanner,
    FeaturedAnimes
  }
}
</script>