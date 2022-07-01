<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          comparateur</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            Comparateur de <span
              class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">matériel</span>
          </h1>
        </div>
      </div>

      <div>
        <div class="w-full grid grid-cols-2 md:grid-cols-5 gap-4">
          <div class="md:col-span-2">
            <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900">
              <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
                {{ gpu1Thing.name ? gpu1Thing.name : 'GPU1' }}
              </h2>
              <select
                  name="gpu1"
                  id="gpu1"
                  class="border text-sm focus:outline-none rounded-lg block p-3 bg-gray-700 border-gray-600 placeholder-gray-400 text-white w-full"
                  @change="gpuChange('gpu1')"
                  v-model="gpu1"
              >
                <option
                    value=""
                    disabled
                    v-show="loading"
                >
                  Chargement des cartes graphiques...
                </option>
                <option
                    value=""
                    disabled
                    selected
                    v-show="!loading && components.length === 0"
                >
                  Sélectionnez une carte graphique
                </option>
                <option
                    v-if="!loading"
                    v-for="(gpu, index) in components"
                    :key="index"
                    :value="gpu.slug"
                >
                  {{ gpu.name }}
                </option>
              </select>
              <div v-if="gpu1Thing.length !== 0" class="space-y-4">
                <img :src="`/images/default/${gpu1Thing.imageName ? gpu1Thing.imageName : 'defaultGPU.webp'}`"
                     :alt="`L'image de ${gpu1Thing.name}`"
                     class="rounded-xl w-1/2 h-48 mx-auto bg-white object-cover"
                >
                <div class="w-full py-2">
                  <div class="h-0.5 mx-auto w-full bg-lime-600"></div>
                </div>
                <div>
                  <p><span class="font-bold">Marque: </span>
                    <router-link class="hover:underline" :to="{name: 'singleBrand', params: {slug: gpu1Thing.brand.slug}}">
                      {{ gpu1Thing.brand.name }}
                    </router-link>
                  </p>
                  <p><span class="font-bold">Puce: </span>
                    <router-link class="hover:underline" :to="{name: 'singleChip', params: {slug: gpu1Thing.chip.slug}}">
                      {{ gpu1Thing.chip.name }}
                    </router-link>
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="hidden md:grid col-span-1 place-content-center">
            <span
                class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold text-7xl">VS</span>
          </div>
          <div class="md:col-span-2">
            <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900">
              <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
                {{ gpu2Thing.name ? gpu2Thing.name : 'GPU2' }}
              </h2>
              <select
                  name="gpu2"
                  id="gpu2"
                  class="border text-sm focus:outline-none rounded-lg block p-3 bg-gray-700 border-gray-600 placeholder-gray-400 text-white w-full"
                  @change="gpuChange('gpu2')"
                  v-model="gpu2"
              >
                <option
                    value=""
                    disabled
                    v-show="loading"
                >
                  Chargement des cartes graphiques...
                </option>
                <option
                    value=""
                    disabled
                    selected
                    v-show="!loading && components.length === 0"
                >
                  Sélectionnez une carte graphique
                </option>
                <option
                    v-if="!loading"
                    v-for="(gpu, index) in components"
                    :key="index"
                    :value="gpu.slug"
                >
                  {{ gpu.name }}
                </option>
              </select>
              <div v-if="gpu2Thing.length !== 0" class="space-y-4">
                <img :src="`/images/default/${gpu2Thing.imageName ? gpu2Thing.imageName : 'defaultGPU.webp'}`"
                     :alt="`L'image de ${gpu2Thing.name}`"
                     class="rounded-xl w-1/2 h-48 mx-auto bg-white object-cover"
                >
                <div class="w-full py-2">
                  <div class="h-0.5 mx-auto w-full bg-lime-600"></div>
                </div>
                <div>
                  <p><span class="font-bold">Marque: </span>
                    <router-link class="hover:underline" :to="{name: 'singleBrand', params: {slug: gpu2Thing.brand.slug}}">
                      {{ gpu2Thing.brand.name }}
                    </router-link>
                  </p>
                  <p><span class="font-bold">Puce: </span>
                    <router-link class="hover:underline" :to="{name: 'singleChip', params: {slug: gpu2Thing.chip.slug}}">
                      {{ gpu2Thing.chip.name }}
                    </router-link>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="overflow-x-auto relative" v-if="gpu1 !== null && gpu2 !== null">
          <table class="table-fixed w-full text-sm text-left text-gray-400 text-center">
            <thead>
            <tr>
              <th scope="col" class="p-3 w-1/2 md:w-2/5">

              </th>
              <th scope="col" class="p-3 w-1/5 hidden md:block">

              </th>
              <th scope="col" class="p-3 w-1/2 md:w-2/5">

              </th>
            </tr>
            </thead>
            <tbody>
            <tr
                class="border-y border-gray-700 hover:bg-slate-900"
            >
              <td class="p-4 space-y-4 font-bold text-2xl">
                <p>{{ gpu1Thing.getAverageHash }} H/s</p>
                <div
                    class="hidden h-4 mx-auto w-full md:w-1/2 font-mono text-white text-xs font-bold bg-stripes-green rounded-lg relative">
                  <p class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">+21%</p>
                  <div class="bg-green-600 h-full rounded-lg" style="width: 21%"></div>
                </div>

              </td>
              <td class="hidden md:grid place-content-center h-full p-4 font-bold text-white whitespace-nowrap uppercase text-2xl">
                <p>Hash moyen</p>
              </td>
              <td class="p-4 space-y-4 font-bold text-2xl">
                <p>{{ gpu2Thing.getAverageHash }} H/s</p>
                <div class="h-4 relative"></div>
              </td>
            </tr>

            <tr
                class="border-y border-gray-700 hover:bg-slate-900"
            >
              <td class="p-4 space-y-4">
                <p>{{ gpu1Thing.freqOc }} MHz</p>
                <div class="h-4 relative"></div>
              </td>
              <td class="hidden md:inline p-4 font-medium text-white whitespace-nowrap uppercase">
                <p>Fréquence OC</p>
              </td>
              <td class="p-4 space-y-4">
                <p>{{ gpu2Thing.freqOc }} MHz</p>
                <div
                    class="hidden h-4 mx-auto w-full md:w-1/2 font-mono text-white text-xs font-bold bg-stripes-green rounded-lg relative">
                  <p class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">+50%</p>
                  <div class="bg-green-600 h-full rounded-lg" style="width: 50%"></div>
                </div>
              </td>
            </tr>

            <tr
                class="border-y border-gray-700 hover:bg-slate-900"
            >
              <td class="p-4 space-y-4">
                <p>{{ gpu1Thing.freqBase }} MHz</p>
                <div class="h-4 relative"></div>
              </td>
              <td class="hidden md:inline p-4 font-medium text-white whitespace-nowrap uppercase">
                <p>Fréquence Base</p>
              </td>
              <td class="p-4 space-y-4">
                <p>{{ gpu2Thing.freqBase }} MHz</p>
                <div
                    class="hidden h-4 mx-auto w-full md:w-1/2 font-mono text-white text-xs font-bold bg-stripes-green rounded-lg relative">
                  <p class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">+14%</p>
                  <div class="bg-green-600 h-full rounded-lg" style="width: 14%"></div>
                </div>
              </td>
            </tr>

            <tr
                class="border-y border-gray-700 hover:bg-slate-900"
            >
              <td class="p-4 space-y-4">
                <p>{{ gpu1Thing.bandwidth }} Go/s</p>
                <div
                    class="hidden h-4 mx-auto w-full md:w-1/2 font-mono text-white text-xs font-bold bg-stripes-green rounded-lg relative">
                  <p class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">+221%</p>
                  <div class="bg-green-600 h-full rounded-lg" style="width: 221%; max-width: 100%"></div>
                </div>
              </td>
              <td class="hidden md:inline p-4 font-medium text-white whitespace-nowrap uppercase">
                <p>Bande passante</p>
              </td>
              <td class="p-4 space-y-4">
                <p>{{ gpu2Thing.bandwidth }} Go/s</p>
                <div class="h-4 relative"></div>
              </td>
            </tr>

            <tr
                class="border-y border-gray-700 hover:bg-slate-900"
            >
              <td class="p-4 space-y-4">
                <p>{{ gpu1Thing.memoryInterface }} bit(s)</p>
                <div class="h-4 relative"></div>
              </td>
              <td class="hidden md:inline p-4 font-medium text-white whitespace-nowrap uppercase">
                <p>Interface mémoire</p>
              </td>
              <td class="p-4 space-y-4">
                <p>{{ gpu2Thing.memoryInterface }} bit(s)</p>
                <div class="h-4 relative"></div>
              </td>
            </tr>

            <tr
                class="border-y border-gray-700 hover:bg-slate-900"
            >
              <td class="p-4 space-y-4">
                <p>{{ gpu1Thing.power }} W</p>
                <div
                    class="hidden h-4 mx-auto w-full md:w-1/2 font-mono text-white text-xs font-bold bg-stripes-green rounded-lg relative">
                  <p class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">-37%</p>
                  <div class="bg-green-600 h-full rounded-lg" style="width: 37%; max-width: 100%"></div>
                </div>
              </td>
              <td class="hidden md:inline p-4 font-medium text-white whitespace-nowrap uppercase">
                <p>Consommation</p>
              </td>
              <td class="p-4 space-y-4">
                <p>{{ gpu2Thing.power }} W</p>
                <div class="h-4 relative"></div>
              </td>
            </tr>

            <tr
                class="border-y border-gray-700 hover:bg-slate-900"
            >
              <td class="p-4 space-y-4">
                <p>{{ gpu1Thing.price }} €</p>
                <div
                    class="hidden h-4 mx-auto w-full md:w-1/2 font-mono text-white text-xs font-bold bg-stripes-green rounded-lg relative">
                  <p class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">-69%</p>
                  <div class="bg-green-600 h-full rounded-lg" style="width: 69%; max-width: 100%"></div>
                </div>
              </td>
              <td class="hidden md:inline p-4 font-medium text-white whitespace-nowrap uppercase">
                <p>Prix</p>
              </td>
              <td class="p-4 space-y-4">
                <p>{{ gpu2Thing.price }} €</p>
                <div class="h-4 relative"></div>
              </td>
            </tr>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {fetchComponents} from "@/vue/services/components";
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

export default {
  name: "compare",
  components: {vSelect},
  data() {
    return {
      gpu1: this.$route.params.gpu1 ? this.$route.params.gpu1 : null,
      gpu2: this.$route.params.gpu2 ? this.$route.params.gpu2 : null,

      gpu1Thing: [],
      gpu2Thing: [],
      
      components: [],
      loading: true,
      componentsSelect: [],
    }
  },
  created() {
    if (this.gpu1 !== null && this.gpu2 === null) {
      this.gpuChange('gpu1');
    } else if (this.gpu1 !== null && this.gpu2 !== null) {
      this.gpuChange('gpu1');
      this.gpuChange('gpu2');
    } else {
      this.gpuChange('gpu2');
    }
    this.loadComponents();
  },
  methods: {
    async loadComponents() {
      this.loading = true;
      let response;
      try {
        response = await fetchComponents();
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.components = response.data["hydra:member"];

      for (let i = 0; i < this.components.length; i++) {
        this.componentsSelect.push({'label': this.components[i].name, 'slug': this.components[i].slug})
      }
    },

    async gpuChange(gpuType) {
      if (gpuType === "gpu1") {
        let response = await fetchComponents(null, null, null, this.gpu1)
        await this.$router.push({name: 'comparePageVSwithout2', params: {'gpu1': this.gpu1}})
        this.gpu1Thing = response.data["hydra:member"][0];
      } else if (gpuType === "gpu2" && this.gpu1 === null) {
        this.gpu1 = this.gpu2
        this.gpu2 = null
        let response = await fetchComponents(null, null, null, this.gpu1)
        await this.$router.push({name: 'comparePageVSwithout2', params: {'gpu1': this.gpu1}})
        this.gpu1Thing = response.data["hydra:member"][0];
      } else if (gpuType === "gpu2" && this.gpu1 !== null) {
        let response = await fetchComponents(null, null, null, this.gpu2)
        await this.$router.push({name: 'comparePageVS', params: {'gpu1': this.$route.params.gpu1, 'gpu2': this.gpu2}})
        this.gpu2Thing = response.data["hydra:member"][0];
      }
    }
  }
}
</script>

<style scoped>

</style>