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
                $route.params.slug
              }}</span>
          </h1>
        </div>
      </div>

      <div class="w-full grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-4">
        <div class="md:space-y-4">
          <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900 hidden md:block">
            <div class="space-y-4">
              <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
                Derniers benchmarks de minage d'{{ $route.params.slug }}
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
          <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900">
            <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
              Coins à miner avec {{ $route.params.slug }}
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
                <input type="text" id="table-search-carte"
                       class="border text-sm focus:outline-none rounded-lg block w-full pl-10 p-2.5 bg-gray-700 border-gray-600 placeholder-gray-400 text-white"
                       :placeholder="`Rechercher parmi les coins`">
              </div>
              <div class="overflow-x-auto relative rounded-lg">
                <table class="table-auto w-full text-sm text-left text-gray-400">
                  <thead class="text-xs uppercase bg-gray-700 text-gray-400">
                  <tr>
                    <th scope="col" class="px-6 py-3">
                      Coin
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Algorithme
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
                      v-for="(index, n) in 25"
                      :key="n"
                      class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600"
                  >
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleCoin', params: {slug: 'ethereum'}}"
                          class="hover:underline"
                      >
                        <h3>Ethereum</h3>
                      </router-link>
                    </th>
                    <td class="px-6 py-4 text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleAlgorithm', params: {slug: 'ethash'}}"
                          class="hover:underline"
                      >
                        Ethash
                      </router-link>
                    </td>
                    <td class="px-6 py-4">
                      9
                    </td>
                    <td class="px-6 py-4">
                      56
                    </td>
                  </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900 block md:hidden">
          <div class="space-y-4">
            <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
              Derniers benchmarks de minage d'{{ $route.params.slug }}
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

    </div>
  </div>
</template>

<script>
export default {
  name: "singleCoin"
}
</script>

<style scoped>

</style>