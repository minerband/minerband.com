<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          constructeurs</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            <span class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">{{
                constructeur.name
              }}</span>
          </h1>
        </div>
      </div>

      <div class="w-full grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-4">
        <div class="md:space-y-4">
          <div class="rounded-xl p-8 space-y-4 bg-slate-900">
            <img :src="`/images/default/${constructeur.imageName ? constructeur.imageName : 'unknown.svg'}`"
                 :alt="`L'image de ${constructeur.name}`"
                 class="rounded-xl">
            <div class="w-full py-2">
              <div class="h-0.5 mx-auto w-full bg-lime-600"></div>
            </div>
            <p>{{ constructeur.description }}</p>
            <div>
              <!--              <p><span class="font-bold">Hash moyen: </span>50MH/s</p>-->
              <p><span class="font-bold">Nombre de puces: </span>{{ constructeur.chipsetsNumber }}</p>
            </div>
          </div>
        </div>
        <div class="md:col-span-3 space-y-4">
          <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900">
            <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
              Puces graphiques de {{ constructeur.name }}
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
                <label for="table-search-puce" class="sr-only">Search</label>
                <input type="text"
                       id="table-search-puce"
                       v-model="searchTerm"
                       @input="onInput"
                       class="border text-sm focus:outline-none rounded-lg block w-full pl-10 p-2.5 bg-gray-700 border-gray-600 placeholder-gray-400 text-white"
                       :placeholder="`Rechercher parmi les puces de ${constructeur.name}`">
              </div>
              <div class="overflow-x-auto relative rounded-lg">
                <table class="table-auto w-full text-sm text-left text-gray-400">
                  <thead class="text-xs uppercase bg-gray-700 text-gray-400">
                  <tr>
                    <th scope="col" class="px-6 py-3">
                      Puce
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Date de sortie
                    </th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr v-for="(chipset, index) in chipsets"
                      :key="index"
                      class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChipset', params: {slug: chipset.slug}}"
                          class="hover:underline"
                      >
                        <h3>{{ chipset.name }}</h3>
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      {{ new Date(chipset.productedAt).toISOString().split('T')[0] }}
                    </td>
                  </tr>
                  </tbody>
                </table>
              </div>

              <!--              <nav aria-label="Page navigation example" class="flex justify-center">-->
              <!--                <ul class="inline-flex items-center -space-x-px">-->
              <!--                  <li>-->
              <!--                    <a href="#"-->
              <!--                       class="rounded-l-lg block py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">-->
              <!--                      <span class="sr-only">Previous</span>-->
              <!--                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">-->
              <!--                        <path fill-rule="evenodd"-->
              <!--                              d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"-->
              <!--                              clip-rule="evenodd"></path>-->
              <!--                      </svg>-->
              <!--                    </a>-->
              <!--                  </li>-->
              <!--                  <li>-->
              <!--                    <a href="#"-->
              <!--                       class="z-10 py-2 px-3 leading-tight border hover:bg-blue-100 hover:text-blue-700 border-gray-700 bg-gray-700 text-white">1</a>-->
              <!--                  </li>-->
              <!--                  <li>-->
              <!--                    <a href="#"-->
              <!--                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">2</a>-->
              <!--                  </li>-->
              <!--                  <li>-->
              <!--                    <a href="#" aria-current="page"-->
              <!--                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">3</a>-->
              <!--                  </li>-->
              <!--                  <li>-->
              <!--                    <a href="#"-->
              <!--                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">4</a>-->
              <!--                  </li>-->
              <!--                  <li>-->
              <!--                    <a href="#"-->
              <!--                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">5</a>-->
              <!--                  </li>-->
              <!--                  <li>-->
              <!--                    <a href="#"-->
              <!--                       class="rounded-r-lg block py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">-->
              <!--                      <span class="sr-only">Next</span>-->
              <!--                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">-->
              <!--                        <path fill-rule="evenodd"-->
              <!--                              d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"-->
              <!--                              clip-rule="evenodd"></path>-->
              <!--                      </svg>-->
              <!--                    </a>-->
              <!--                  </li>-->
              <!--                </ul>-->
              <!--              </nav>-->

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {fetchSingleConstructor} from "@/vue/services/constructors";
import {fetchChipsets} from "@/vue/services/chipsets";

export default {
  name: "singleConstructor",
  data() {
    return {
      constructeur: {},
      loading: true,

      chipsets: [],
      searchTerm: null,
      searchTimeout: null,
    }
  },
  created() {
    this.loadSingleConstructor();
  },
  methods: {
    async loadSingleConstructor() {
      this.loading = true;
      let response;
      try {
        response = await fetchSingleConstructor(this.$route.params.slug);
        await this.loadChipsets();
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.constructeur = response.data["hydra:member"][0];
    },

    async loadChipsets() {
      this.loading = true;
      let response;
      try {
        response = await fetchChipsets(this.searchTerm, this.$route.params.slug);
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.chipsets = response.data["hydra:member"];
    },

    onInput() {
      if (this.searchTimeout) {
        clearTimeout(this.searchTimeout);
      }
      this.searchTimeout = setTimeout(() => {
        this.loadChipsets();
        this.searchTimeout = null;
      }, 500);
    }
  },
}
</script>

<style scoped>

</style>