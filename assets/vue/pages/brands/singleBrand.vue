<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          marques</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            <span class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">
              {{ brand.name }}
            </span>
          </h1>
        </div>
      </div>

      <div class="w-full grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-4">
        <div class="md:space-y-4">
          <div class="rounded-xl p-8 space-y-4 bg-slate-900">
            <img src="@/images/langfr-1920px-Gigabyte_Technology_logo_20080107.svg.png" alt="" class="rounded-xl">
            <div class="w-full py-2">
              <div class="h-0.5 mx-auto w-full bg-blue-600"></div>
            </div>
            <p>
              {{ brand.description }}
            </p>
            <div>
              <p><span class="font-bold">Nombre de cartes graphiques: </span>{{ brand.componentsNumber }}</p>
            </div>
          </div>
          <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900 hidden md:block">
            <div class="space-y-4">
              <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
                Derniers benchmarks avec une carte graphique de chez {{ brand.name }}
              </h2>
              <div class="h-0.5 mx-auto w-full bg-slate-700"></div>
            </div>

            <div class="relative space-y-4">
              <div class="overflow-x-auto relative">
                <table class="table-auto w-full text-sm text-left text-gray-400">
                  <thead class="text-xs uppercase text-gray-400 border-b border-gray-800">
                  <tr>
                    <th scope="col" class="py-3">
                      Id
                    </th>
                    <th scope="col" class="py-3">
                      Puce
                    </th>
                    <th scope="col" class="py-3">
                      Hash moyen
                    </th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr class="border-b border-gray-700 hover:bg-gray-600">
                    <th scope="row" class="py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <p>2k54Sld5</p>
                      </router-link>
                    </th>
                    <td class="py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </td>
                    <td class="py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <p>17MH/s</p>
                      </router-link>
                    </td>
                  </tr>
                  <tr class="border-b border-gray-700 hover:bg-gray-600">
                    <th scope="row" class="py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <p>2k54Sld5</p>
                      </router-link>
                    </th>
                    <td class="py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </td>
                    <td class="py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <p>17MH/s</p>
                      </router-link>
                    </td>
                  </tr>
                  <tr class="border-b border-gray-700 hover:bg-gray-600">
                    <th scope="row" class="py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <p>2k54Sld5</p>
                      </router-link>
                    </th>
                    <td class="py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </td>
                    <td class="py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <p>17MH/s</p>
                      </router-link>
                    </td>
                  </tr>
                  <tr class="border-b border-gray-700 hover:bg-gray-600">
                    <th scope="row" class="py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <p>2k54Sld5</p>
                      </router-link>
                    </th>
                    <td class="py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </td>
                    <td class="py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <p>17MH/s</p>
                      </router-link>
                    </td>
                  </tr>
                  <tr class="border-b border-gray-700 hover:bg-gray-600">
                    <th scope="row" class="py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <p>2k54Sld5</p>
                      </router-link>
                    </th>
                    <td class="py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </td>
                    <td class="py-4">
                      <router-link
                          :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                          class="hover:underline"
                      >
                        <p>17MH/s</p>
                      </router-link>
                    </td>
                  </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
        <div class="md:col-span-3 space-y-4">
          <gpu-table
              class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900"
              :brand="brand.name"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {fetchSingleBrand} from "@/vue/services/brands";
import {fetchComponents} from "@/vue/services/components";
import GpuTable from "@/vue/components/tables/gpuTable";

export default {
  name: "singleBrand",
  components: {GpuTable},
  data() {
    return {
      brand: {},
      components: {},
      loading: true,
      componentSearch: "",
      searchTimeout: null,
    }
  },
  created() {
    this.loadBrand();
  },
  methods: {
    async loadBrand() {
      this.loading = true;
      let response;
      try {
        response = await fetchSingleBrand(1);
        await this.loadComponents(response.data.name);
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.brand = response.data;
    },
    async loadComponents(brandName) {
      let response;
      try {
        response = await fetchComponents(1, this.componentSearch, brandName);
      } catch (e) {
        return;
      }
      this.components = response.data["hydra:member"];
    },

    onInput() {
      if (this.searchTimeout) {
        clearTimeout(this.searchTimeout);
      }
      this.searchTimeout = setTimeout(() => {
        this.loadComponents();
        this.searchTimeout = null;
      }, 500);
    },
  },
}
</script>

<style scoped>

</style>