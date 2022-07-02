<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          algorithmes</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            <span class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">{{
                algorithm.name
              }}</span>
          </h1>
        </div>
      </div>

      <div class="w-full">
        <div class="space-y-4">
          <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900">
            <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
              Coins à miner avec {{ algorithm.name }}
            </h2>
            <div class="h-0.5 mx-auto w-full bg-slate-700"></div>

            <div class="relative space-y-4">
              <div class="overflow-x-auto relative rounded-lg">
                <table class="table-auto w-full text-sm text-left text-gray-400">
                  <thead class="text-xs uppercase bg-gray-700 text-gray-400">
                  <tr>
                    <th scope="col" class="px-6 py-3">
                      Coin
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Nombre de pools
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Nombre de benchmarks
                    </th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr
                      v-for="(coin, index) in algorithm.coins"
                      :key="index"
                      class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600"
                  >
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleCoin', params: {slug: coin.slug}}"
                          class="hover:underline"
                      >
                        <h3>{{ coin.name }}</h3>
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      {{ coin.poolsNumber }}
                    </td>
                    <td class="px-6 py-4">
                      {{ coin.benchmarksNumber }}
                    </td>
                  </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {fetchSingleAlgorithm} from "@/vue/services/algorithms";

export default {
  name: "singleCoin",
  data() {
    return {
      algorithm: [],
      loading: true,
    }
  },
  created() {
    this.loadSingleAlgorithm();
  },
  methods: {
    async loadSingleAlgorithm() {
      this.loading = true;
      let response;
      try {
        response = await fetchSingleAlgorithm(this.$route.params.slug);
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.algorithm = response.data['hydra:member'][0];
    },
  },
}
</script>

<style scoped>

</style>