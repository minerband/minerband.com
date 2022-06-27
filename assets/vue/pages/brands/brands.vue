<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          marques</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            Les <span
              class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">marques</span>
          </h1>
        </div>
      </div>

      <brand-container
          :loading="loading"
          :brands="brands"
      />

    </div>
  </div>
</template>

<script>
import BrandContainer from "../../components/brands/brandContainer";
import {fetchSingleBrand} from "../../services/brands";

export default {
  name: "brands",
  components: {BrandContainer},
  data() {
    return {
      brands: [],
      loading: true,
    }
  },
  created() {
    this.loadBrands();
  },
  methods: {
    async loadBrands() {
      this.loading = true;
      let response;
      try {
        response = await fetchSingleBrand(this.$route.params.slug);
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.brands = response.data["hydra:member"];
    },
  },
}
</script>

<style scoped>

</style>