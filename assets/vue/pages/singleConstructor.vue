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
                $route.params.slug
              }}</span>
          </h1>
        </div>
      </div>

      <div class="w-full grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-4">
        <div class="md:space-y-4">
          <div class="rounded-xl p-8 space-y-4 bg-slate-900">
            <img src="@/images/Nvidia_(logo).svg.png" alt="" class="rounded-xl">
            <div class="w-full py-2">
              <div class="h-0.5 mx-auto w-full bg-lime-600"></div>
            </div>
            <p>
              Nvidia Corporation est une entreprise américaine spécialisée dans la conception de processeurs graphiques,
              de cartes graphiques et de puces graphiques pour PC et consoles de jeux (Xbox, PlayStation 3, Nintendo
              Switch). Son siège est à Santa Clara en Californie.
            </p>
            <div>
              <p><span class="font-bold">Hash moyen: </span>50MH/s</p>
              <p><span class="font-bold">Nombre de benchmarks: </span>1.021.360</p>
              <p><span class="font-bold">Nombre de puces: </span>32</p>
              <p><span class="font-bold">Nombre de cartes graphiques: </span>530</p>
            </div>
          </div>
          <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900 hidden md:block">
            <div class="space-y-4">
              <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
                Derniers benchmarks avec une puce {{ $route.params.slug }}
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
          <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900">
            <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
              Puces graphiques de {{ $route.params.slug }}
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
                <input type="text" id="table-search-puce"
                       class="border text-sm focus:outline-none rounded-lg block w-full pl-10 p-2.5 bg-gray-700 border-gray-600 placeholder-gray-400 text-white"
                       :placeholder="`Rechercher parmi les puces de ${$route.params.slug}`">
              </div>
              <div class="overflow-x-auto relative rounded-lg">
                <table class="table-auto w-full text-sm text-left text-gray-400">
                  <thead class="text-xs uppercase bg-gray-700 text-gray-400">
                  <tr>
                    <th scope="col" class="px-6 py-3">
                      Puce
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Constructeur
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Hash moyen
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Date de sortie
                    </th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">

                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'rtx-3070'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleConstructor', params: {slug: 'nvidia'}}"
                          class="hover:underline"
                      >
                        Nvidia
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">

                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'rtx-3070'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleConstructor', params: {slug: 'nvidia'}}"
                          class="hover:underline"
                      >
                        Nvidia
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">

                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'rtx-3070'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleConstructor', params: {slug: 'nvidia'}}"
                          class="hover:underline"
                      >
                        Nvidia
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">

                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'rtx-3070'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleConstructor', params: {slug: 'nvidia'}}"
                          class="hover:underline"
                      >
                        Nvidia
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">

                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'rtx-3070'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleConstructor', params: {slug: 'nvidia'}}"
                          class="hover:underline"
                      >
                        Nvidia
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">

                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'rtx-3070'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleConstructor', params: {slug: 'nvidia'}}"
                          class="hover:underline"
                      >
                        Nvidia
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">

                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'rtx-3070'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleConstructor', params: {slug: 'nvidia'}}"
                          class="hover:underline"
                      >
                        Nvidia
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">

                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'rtx-3070'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleConstructor', params: {slug: 'nvidia'}}"
                          class="hover:underline"
                      >
                        Nvidia
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">

                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'rtx-3070'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleConstructor', params: {slug: 'nvidia'}}"
                          class="hover:underline"
                      >
                        Nvidia
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">

                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'rtx-3070'}}"
                          class="hover:underline"
                      >
                        <h3>RTX 3070</h3>
                      </router-link>
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleConstructor', params: {slug: 'nvidia'}}"
                          class="hover:underline"
                      >
                        Nvidia
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                  </tr>
                  </tbody>
                </table>
              </div>

              <nav aria-label="Page navigation example" class="flex justify-center">
                <ul class="inline-flex items-center -space-x-px">
                  <li>
                    <a href="#"
                       class="rounded-l-lg block py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">
                      <span class="sr-only">Previous</span>
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                              clip-rule="evenodd"></path>
                      </svg>
                    </a>
                  </li>
                  <li>
                    <a href="#"
                       class="z-10 py-2 px-3 leading-tight border hover:bg-blue-100 hover:text-blue-700 border-gray-700 bg-gray-700 text-white">1</a>
                  </li>
                  <li>
                    <a href="#"
                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">2</a>
                  </li>
                  <li>
                    <a href="#" aria-current="page"
                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">3</a>
                  </li>
                  <li>
                    <a href="#"
                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">4</a>
                  </li>
                  <li>
                    <a href="#"
                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">5</a>
                  </li>
                  <li>
                    <a href="#"
                       class="rounded-r-lg block py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">
                      <span class="sr-only">Next</span>
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                              clip-rule="evenodd"></path>
                      </svg>
                    </a>
                  </li>
                </ul>
              </nav>

            </div>
          </div>
          <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900">
            <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
              Cartes graphiques avec un puce {{ $route.params.slug }}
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
                       :placeholder="`Rechercher parmi les cartes graphiques avec une puce ${$route.params.slug}`">
              </div>
              <div class="overflow-x-auto relative rounded-lg">
                <table class="table-auto w-full text-sm text-left text-gray-400">
                  <thead class="text-xs uppercase bg-gray-700 text-gray-400">
                  <tr>
                    <th scope="col" class="px-6 py-3">
                      Image de référence
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Carte graphique
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Hash moyen
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Puce
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Date de sortie
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Prix
                    </th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">
                    <td class="px-6 py-4">
                      <img src="@/images/Nvidia-GTX-1660-Super.jpg" alt="" class="h-16 w-16 object-cover">
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleComponent', params: {slug: 'gigabyte-gtx-1660s-windforce-3go'}}"
                          class="hover:underline"
                      >
                        <h3>Gigabyte GTX 1660 SUPER Windforce 3Go</h3>
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'gtx-1660s'}}"
                          class="hover:underline"
                      >
                        GTX 1660 SUPER
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                    <td class="px-6 py-4">
                      250€
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">
                    <td class="px-6 py-4">
                      <img src="@/images/Nvidia-GTX-1660-Super.jpg" alt="" class="h-16 w-16 object-cover">
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleComponent', params: {slug: 'gigabyte-gtx-1660s-windforce-3go'}}"
                          class="hover:underline"
                      >
                        <h3>Gigabyte GTX 1660 SUPER Windforce 3Go</h3>
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'gtx-1660s'}}"
                          class="hover:underline"
                      >
                        GTX 1660 SUPER
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                    <td class="px-6 py-4">
                      250€
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">
                    <td class="px-6 py-4">
                      <img src="@/images/Nvidia-GTX-1660-Super.jpg" alt="" class="h-16 w-16 object-cover">
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleComponent', params: {slug: 'gigabyte-gtx-1660s-windforce-3go'}}"
                          class="hover:underline"
                      >
                        <h3>Gigabyte GTX 1660 SUPER Windforce 3Go</h3>
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'gtx-1660s'}}"
                          class="hover:underline"
                      >
                        GTX 1660 SUPER
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                    <td class="px-6 py-4">
                      250€
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">
                    <td class="px-6 py-4">
                      <img src="@/images/Nvidia-GTX-1660-Super.jpg" alt="" class="h-16 w-16 object-cover">
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleComponent', params: {slug: 'gigabyte-gtx-1660s-windforce-3go'}}"
                          class="hover:underline"
                      >
                        <h3>Gigabyte GTX 1660 SUPER Windforce 3Go</h3>
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'gtx-1660s'}}"
                          class="hover:underline"
                      >
                        GTX 1660 SUPER
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                    <td class="px-6 py-4">
                      250€
                    </td>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">
                    <td class="px-6 py-4">
                      <img src="@/images/Nvidia-GTX-1660-Super.jpg" alt="" class="h-16 w-16 object-cover">
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleComponent', params: {slug: 'gigabyte-gtx-1660s-windforce-3go'}}"
                          class="hover:underline"
                      >
                        <h3>Gigabyte GTX 1660 SUPER Windforce 3Go</h3>
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17MH/s
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleChip', params: {slug: 'gtx-1660s'}}"
                          class="hover:underline"
                      >
                        GTX 1660 SUPER
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      17 avril 2021
                    </td>
                    <td class="px-6 py-4">
                      250€
                    </td>
                  </tr>
                  </tbody>
                </table>
              </div>

              <nav aria-label="Page navigation example" class="flex justify-center">
                <ul class="inline-flex items-center -space-x-px">
                  <li>
                    <a href="#"
                       class="rounded-l-lg block py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">
                      <span class="sr-only">Previous</span>
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                              clip-rule="evenodd"></path>
                      </svg>
                    </a>
                  </li>
                  <li>
                    <a href="#"
                       class="z-10 py-2 px-3 leading-tight border hover:bg-blue-100 hover:text-blue-700 border-gray-700 bg-gray-700 text-white">1</a>
                  </li>
                  <li>
                    <a href="#"
                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">2</a>
                  </li>
                  <li>
                    <a href="#" aria-current="page"
                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">3</a>
                  </li>
                  <li>
                    <a href="#"
                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">4</a>
                  </li>
                  <li>
                    <a href="#"
                       class="py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">5</a>
                  </li>
                  <li>
                    <a href="#"
                       class="rounded-r-lg block py-2 px-3 leading-tight border bg-gray-800 border-gray-700 text-gray-400 hover:bg-gray-700 hover:text-white">
                      <span class="sr-only">Next</span>
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                              d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                              clip-rule="evenodd"></path>
                      </svg>
                    </a>
                  </li>
                </ul>
              </nav>

            </div>
          </div>
        </div>
        <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900 block md:hidden">
          <div class="space-y-4">
            <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
              Derniers benchmarks avec une puce RTX 3070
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
  name: "singleConstructor"
}
</script>

<style scoped>

</style>