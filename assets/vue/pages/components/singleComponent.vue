<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          composants</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            <span class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">{{
                component.name
              }}</span>
          </h1>
        </div>
      </div>

      <div class="w-full grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-4">
        <div>
          <div class="rounded-xl p-8 space-y-4 bg-slate-900">
            <img :src="`/images/default/${component.imageName ? component.imageName : 'defaultGPU.webp'}`"
                 :alt="`L'image de ${component.name}`"
                 class="rounded-xl w-full">
            <div class="w-full py-2">
              <div class="h-0.5 mx-auto w-full bg-lime-600"></div>
            </div>
            <div>
              <p><span class="font-bold">Marque: </span>
                <router-link class="hover:underline" :to="{name: 'singleBrand', params: {slug: component.brand.slug}}">
                  {{ component.brand.name }}
                </router-link>
              </p>
              <p><span class="font-bold">Puce: </span>
                <router-link class="hover:underline" :to="{name: 'singleChipset', params: {slug: component.chipset.slug}}">
                  {{ component.chipset.name }}
                </router-link>
              </p>
              <p><span class="font-bold">Date de création: </span>17 avril 2021</p>
              <p><span class="font-bold">Fréquence OC/Base: </span>{{ component.freqOc }}MHz/{{ component.freqBase }}MHz</p>
              <p><span class="font-bold">Bande passante: </span>{{ component.bandwidth }}Go/s</p>
              <p><span class="font-bold">Interface mémoire: </span>{{ component.memoryInterface }} bit(s)</p>
              <p><span class="font-bold">Consommation: </span>{{ component.power }} W</p>
<!--              <p><span class="font-bold">Hash moyen: </span>50MH/s</p>-->
              <p><span class="font-bold">Nombre de benchmarks: </span>{{ component.benchmarksNumber }}</p>
              <p><span class="font-bold">Prix: </span>{{ component.price }}€</p>
            </div>
          </div>
        </div>
        <div class="md:col-span-3 space-y-4">
          <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900">
            <div class="space-y-4">
              <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
                Derniers benchmarks avec une carte graphique Gigabyte GTX 1660 SUPER Windforce 3Go
              </h2>
              <div class="h-0.5 mx-auto w-full bg-slate-700"></div>
            </div>

            <div class="relative space-y-4">
              <div class="overflow-x-auto relative">
                <table class="table-auto w-full text-sm text-left text-gray-400">
                  <thead class="text-xs uppercase text-gray-400 border-b border-gray-800">
                  <tr>
                    <th scope="col" class="px-4 py-3">
                      Id
                    </th>
                    <th scope="col" class="px-4 py-3">
                      Hash moyen
                    </th>
                    <th scope="col" class="px-4 py-3">
                      Date
                    </th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr v-for="(benchmark, index) in benchmarks"
                      :key="index"
                      class="border-b border-gray-700 hover:bg-gray-600">
                    <th scope="row" class="px-4 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: benchmark.id}}"
                          class="hover:underline"
                      >
                        <p>{{ benchmark.id }}</p>
                      </router-link>
                    </th>
                    <td class="px-4 py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: benchmark.id}}"
                          class="hover:underline"
                      >
                        <p>{{ benchmark.hash }}H/s</p>
                      </router-link>
                    </td>
                    <td class="px-4 py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: benchmark.id}}"
                          class="hover:underline"
                      >
                        {{ benchmark.createdAtAgo }}
                      </router-link>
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
import {fetchSingleComponent} from "@/vue/services/components";
import {fetchBenchmarks} from "@/vue/services/benchmarks";

export default {
  name: "singleComponent",
  data() {
    return {
      component: {},
      loading: true,
      benchmarks: {},
    }
  },
  created() {
    this.loadSingleComponent();
  },
  methods: {
    async loadSingleComponent() {
      this.loading = true;
      let response;
      try {
        response = await fetchSingleComponent(this.$route.params.slug);
        await this.loadBenchmarks();
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.component = response.data["hydra:member"][0];
    },

    async loadBenchmarks() {
      this.loading = true;
      let response;
      try {
        response = await fetchBenchmarks(null, this.$route.params.slug);
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.benchmarks = response.data["hydra:member"];
    },
  },
}
</script>

<style scoped>

</style>