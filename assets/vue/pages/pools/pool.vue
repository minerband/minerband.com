<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          pools</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            Les <span
              class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">pools de minage</span>
          </h1>
        </div>
      </div>

      <div class="w-full">
        <div class="space-y-4">
          <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900">
            <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
              Pools de minage
            </h2>
            <div class="h-0.5 mx-auto w-full bg-slate-700"></div>

            <div class="relative space-y-4">
              <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                  <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                       xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                          d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                          clip-rule="evenodd"></path>
                  </svg>
                </div>
                <label for="table-search-carte" class="sr-only">Search</label>
                <input type="text"
                       id="table-search-carte"
                       v-model="searchTerm"
                       @input="onInput"
                       class="border text-sm focus:outline-none rounded-lg block w-full pl-10 p-2.5 bg-gray-700 border-gray-600 placeholder-gray-400 text-white"
                       :placeholder="`Rechercher parmi les pools de minage`">
              </div>
              <div class="overflow-x-auto relative rounded-lg">
                <table class="table-auto w-full text-sm text-left text-gray-400">
                  <thead class="text-xs uppercase bg-gray-700 text-gray-400">
                  <tr>
                    <th scope="col" class="px-6 py-3">
                      Pool
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Date de création
                    </th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr
                      v-for="(pool, index) in pools"
                      :key="index"
                      class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600"
                  >
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singlePool', params: {slug: pool.slug}}"
                          class="hover:underline"
                      >
                        <h3>{{ pool.name }}</h3>
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      {{ new Date(pool.foundedAt).getFullYear() }}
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
import {fetchPools} from "@/vue/services/pools";

export default {
  name: "poolPage",
  data() {
    return {
      pools: [],
      loading: true,
      searchTerm: "",
      searchTimeout: null,
    }
  },
  created() {
    this.loadPools();
  },
  methods: {
    async loadPools() {
      let response;
      try {
        response = await fetchPools(this.searchTerm);
      } catch (e) {
        return;
      }
      this.pools = response.data["hydra:member"];
    },
    onInput() {
      if (this.searchTimeout) {
        clearTimeout(this.searchTimeout);
      }
      this.searchTimeout = setTimeout(() => {
        this.loadPools();
        this.searchTimeout = null;
      }, 500);
    },
  },

}
</script>

<style scoped>

</style>