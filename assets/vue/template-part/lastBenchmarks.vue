<template>
  <div class="rounded-xl space-y-4">
    <div class="relative space-y-4">
      <div class="overflow-x-auto relative">
        <table class="table-auto w-full text-sm text-left text-gray-400">
          <thead class="text-xs uppercase text-gray-400 border-b border-gray-800">
          <tr>
            <th scope="col" class="p-3">
              Id
            </th>
            <th scope="col" class="p-3">
              Carte graphique
            </th>
            <th scope="col" class="p-3">
              Marque
            </th>
            <th scope="col" class="p-3">
              Puce
            </th>
            <th scope="col" class="p-3">
              Hash moyen
            </th>
          </tr>
          </thead>
          <tbody>
          <tr
              v-for="(index, n) in benchmarks"
              :key="index"
              class="border-b border-gray-700 hover:bg-slate-900"
          >
            <th scope="row" class="p-4 font-medium text-white whitespace-nowrap">
              <router-link
                  :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                  class="hover:underline"
              >
                <p>2k54Sld5</p>
              </router-link>
            </th>
            <td class="p-4">
              <router-link
                  :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                  class="hover:underline"
              >
                <h3>Gigabyte RTX 3070 Windforce 8Go</h3>
              </router-link>
            </td>
            <td class="p-4">
              <router-link
                  :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                  class="hover:underline"
              >
                <p>Gigabyte</p>
              </router-link>
            </td>
            <td class="p-4">
              <router-link
                  :to="{name: 'singleBenchmark', params: {id: '2k54Sld5'}}"
                  class="hover:underline"
              >
                <p>RTX 3070</p>
              </router-link>
            </td>
            <td class="p-4">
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
</template>

<script>
export default {
  name: "lastBenchmarks",
  props: {
    benchmarks: Number,
  }
}
</script>

<style scoped>

</style>