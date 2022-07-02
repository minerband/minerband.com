<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          convertisseur</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            Convertisseur de <span
              class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">hash</span>
          </h1>
        </div>
      </div>

      <div class="w-full space-y-4">
        <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900">
          <div class="relative w-full md:flex md:space-x-4 space-y-4 md:space-y-0">
            <div class="w-full">
              <div class="relative w-full flex space-x-2">
                <div class="w-full">
                  <label for="table-search-carte" class="sr-only">Search hash</label>
                  <input type="number"
                         id="table-search-carte"
                         class="border text-sm focus:outline-none rounded-lg block w-full p-3 bg-gray-700 border-gray-600 placeholder-gray-400 text-white"
                         min="0"
                         v-model="hash"
                         :placeholder="`Entrez votre hash obtenu ici`"
                  >
                </div>
                <select name="hashType"
                        id="hashType"
                        class="border text-sm focus:outline-none rounded-lg block p-3 bg-gray-700 border-gray-600 placeholder-gray-400 text-white"
                        v-model="key"
                >
                  <option value=1 selected>H/s</option>
                  <option value=100>kH/s</option>
                  <option value=100000>MH/s</option>
                  <option value=100000000>GH/s</option>
                  <option value=100000000000>TH/s</option>
                </select>
              </div>
            </div>
            <div class="w-full">
              <label for="table-search-crypto" class="sr-only">Search crypto</label>
              <input type="text"
                     v-model="searchTerm"
                     @input="onInput"
                     id="table-search-crypto"
                     class="border text-sm focus:outline-none rounded-lg block w-full p-3 bg-gray-700 border-gray-600 placeholder-gray-400 text-white"
                     :placeholder="`Rechercher un coin`"
              >
            </div>
          </div>
          <div class="overflow-x-auto relative rounded-lg">
            <table class="table-fixed w-full text-sm text-left text-gray-400">
              <thead class="text-xs uppercase bg-gray-700 text-gray-400">
              <tr>
                <th scope="col" class="px-6 py-3">
                  Coin
                </th>
                <th scope="col" class="px-6 py-3">
                  Algorithm
                </th>
                <th scope="col" class="px-6 py-3">
                  par heure (en €)
                </th>
                <th scope="col" class="px-6 py-3">
                  par jour (en €)
                </th>
                <th scope="col" class="px-6 py-3">
                  par semaine (en €)
                </th>
              </tr>
              </thead>
              <tbody>
              <tr
                  class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600"
                  v-for="(coin, index) in coins"
                  :key="index"
              >
                <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                  <router-link
                      :to="{name: 'singleCoin', params: {slug: coin.slug}}"
                      class="hover:underline"
                  >
                    <h3>{{ coin.name }}</h3>
                  </router-link>
                </th>
                <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                  <router-link
                      v-for="(algorithm, index) in coin.algorithm"
                      :key="index"
                      :to="{name: 'singleAlgorithm', params: {slug: algorithm.slug}}"
                      class="hover:underline"
                  >
                    {{ algorithm.name }}
                  </router-link>
                </th>
                <td class="px-6 py-4">
                  {{ coin.eurByHash * hash * key }}
                </td>
                <td class="px-6 py-4">
                  {{ coin.eurByHash * 24 * hash * key }}
                </td>
                <td class="px-6 py-4">
                  {{ coin.eurByHash * 168 * hash * key }}
                </td>
              </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {fetchCoins} from "@/vue/services/coins";

export default {
  name: "calculator",
  data() {
    return {
      hash: 10,
      key: 1,
      coins: [],
      loading: true,
      searchTerm: null,
      searchTimeout: null,
    }
  },
  created() {
    this.loadCoins();
  },
  methods: {
    async loadCoins() {
      this.loading = true;
      let response;
      try {
        response = await fetchCoins(this.searchTerm);
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.coins = response.data['hydra:member'];
    },

    onInput() {
      if (this.searchTimeout) {
        clearTimeout(this.searchTimeout);
      }
      this.searchTimeout = setTimeout(() => {
        this.loadCoins();
        this.searchTimeout = null;
      }, 500);
    }
  },
}
</script>

<style scoped>

</style>
