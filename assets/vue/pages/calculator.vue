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
          <div class="relative w-full flex space-x-4">
            <div class="w-full">
              <label for="table-search-carte" class="sr-only">Search hash</label>
              <input type="number"
                     id="table-search-carte"
                     class="border text-sm focus:outline-none rounded-lg block w-full p-3 bg-gray-700 border-gray-600 placeholder-gray-400 text-white"
                     min="0"
                     :placeholder="`Entrez votre hash obtenu ici`"
              >
            </div>
            <select name="hashType" id="hashType"
                    class="border text-sm focus:outline-none rounded-lg block p-3 bg-gray-700 border-gray-600 placeholder-gray-400 text-white">
              <option value="a" selected>H/s</option>
              <option value="b">kH/s</option>
              <option value="c">MH/s</option>
              <option value="d">GH/s</option>
              <option value="d">TH/s</option>
            </select>
          </div>
          <div class="relative w-full md:flex md:space-x-4 space-y-4 md:space-y-0">
            <div class="w-full">
              <label for="table-search-crypto" class="sr-only">Search crypto</label>
              <input type="text"
                     id="table-search-crypto"
                     class="border text-sm focus:outline-none rounded-lg block w-full p-3 bg-gray-700 border-gray-600 placeholder-gray-400 text-white"
                     :placeholder="`Rechercher un coin`"
              >
            </div>
            <div class="w-full">
              <label for="table-search-algo" class="sr-only">Search crypto</label>
              <input type="text"
                     id="table-search-algo"
                     class="border text-sm focus:outline-none rounded-lg block w-full p-3 bg-gray-700 border-gray-600 placeholder-gray-400 text-white"
                     :placeholder="`Rechercher un algorithme`"
              >
            </div>
          </div>
          <div class="overflow-x-auto relative rounded-lg">
            <table class="table-auto w-full text-sm text-left text-gray-400">
              <thead class="text-xs uppercase bg-gray-700 text-gray-400">
              <tr>
                <th scope="col" class="px-6 py-3">
                  Coin
                </th>
                <th scope="col" class="px-6 py-3">
                  Algorithm
                </th>
                <th scope="col" class="px-6 py-3">
                  par heure (en $)
                </th>
                <th scope="col" class="px-6 py-3">
                  par jour (en $)
                </th>
                <th scope="col" class="px-6 py-3">
                  par semaine (en $)
                </th>
              </tr>
              </thead>
              <tbody>
              <tr
                  class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600"
                  v-for="(index, n) in 10"
                  :key="n"
              >
                <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                  <router-link
                      :to="{name: 'singleCoin', params: {slug: 'eth'}}"
                      class="hover:underline"
                  >
                    <h3>Ethereum</h3>
                  </router-link>
                </th>
                <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                  <router-link
                      :to="{name: 'singleAlgorithm', params: {slug: 'ethash'}}"
                      class="hover:underline"
                  >
                    Ethash
                  </router-link>
                </th>
                <td class="px-6 py-4">
                  0.07411
                </td>
                <td class="px-6 py-4">
                  1.77856
                </td>
                <td class="px-6 py-4">
                  12.4499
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
export default {
  name: "calculator",
  data() {
    return {
      hash: 0,
    }
  },
}
</script>

<style scoped>

</style>
