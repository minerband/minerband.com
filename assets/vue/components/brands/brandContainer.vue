<template>
  <div>
    <loading v-show="loading"/>

    <span
        v-show="!loading && brands.length === 0"
    >
        Aucune marque trouvée
      </span>
    <brand-card
        class="w-full grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mx-auto"
        v-for="(brand, index) in brands"
        v-show="!loading"
        :key="index"
        :article="brands"
    />
  </div>
</template>

<script>
import Loading from "../loading";
import BrandCard from "./brandCard";

export default {
  name: "brandContainer",
  components: {BrandCard, Loading},
  props: {
    loading: {
      type: Boolean,
      required: true,
    },
    brands: {
      type: Array,
      required: true,
    },
  },
}
</script>

<style scoped>

</style>