<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          benchmark</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            Benchmark: <span
              class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">{{
              $route.params.id
            }}</span>
          </h1>
        </div>
      </div>

      <div class="w-full grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-4">
        <div class="col-span-1 order-2 md:order-first">
          <div class="rounded-xl bg-slate-900 p-4 space-y-4">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/ac/Default_pfp.jpg" alt="" class="rounded-full">
            <p class="text-center text-xl md:text-2xl font-bold leading-tight">Gumbraise</p>
            <p class="text-center text-md">Je suis développeur web mais aussi très passionné de cryptomonnaies. C'est
              d'ailleurs moi le créateur de ce merveilleux site !</p>
            <div class="w-full py-2">
              <div class="h-0.5 mx-auto w-full bg-blue-600"></div>
            </div>
            <div>
              <p><span class="font-bold">Membre depuis le: </span>3 avril 2017</p>
              <p><span class="font-bold">Nombre de benchmarks: </span>56</p>
            </div>
          </div>
        </div>
        <div class="md:col-span-2 space-y-4">
          <div class="rounded-xl p-4 md:p-8 space-y-4 bg-slate-900">
            <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
              Résultats
            </h2>

            <div class="h-0.5 mx-auto w-full bg-slate-700"></div>

            <p class="text-center text-4xl py-4 font-bold">54MH/s</p>

            <div class="h-0.5 mx-auto w-full bg-slate-700"></div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
              <div class="rounded-xl shadow-2xl text-center space-y-2 p-4">
                <p>Coin miné</p>
                <p class="text-3xl font-bold">ETH</p>
              </div>
              <div class="rounded-xl shadow-2xl text-center space-y-2 p-4">
                <p>Algorithme utilisé</p>
                <p class="text-3xl font-bold">Ethash</p>
              </div>
              <div class="rounded-xl shadow-2xl text-center space-y-2 p-4">
                <p>Pool utilisée</p>
                <p class="text-3xl font-bold">Ezil</p>
              </div>
            </div>

            <div class="h-0.5 mx-auto w-full bg-slate-700"></div>

            <div class="relative space-y-4">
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
                      Hash obtenu
                    </th>
                    <th scope="col" class="px-6 py-3">
                      Puce
                    </th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">
                    <td class="px-6 py-4">
                      <img src="@/images/Nvidia-GTX-1660-Super.jpg" alt="" class="h-16 w-16">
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
                          :to="{name: 'singlePuce', params: {slug: 'gtx-1660s'}}"
                          class="hover:underline"
                      >
                        GTX 1660 SUPER
                      </router-link>
                    </th>
                  </tr>
                  <tr class="border-b bg-gray-800 border-gray-700 hover:bg-gray-600">
                    <td class="px-6 py-4">
                      <img src="@/images/Nvidia-GTX-1660-Super.jpg" alt="" class="h-16 w-16">
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singleComponent', params: {slug: 'nvidia-rtx-3070-fe'}}"
                          class="hover:underline"
                      >
                        <h3>Nvidia RTX 3070 FE</h3>
                      </router-link>
                    </th>
                    <td class="px-6 py-4">
                      31MH/s
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap">
                      <router-link
                          :to="{name: 'singlePuce', params: {slug: 'rtx-3070'}}"
                          class="hover:underline"
                      >
                        RTX 3070
                      </router-link>
                    </th>
                  </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="col-span-1 order-last">
          <div class="rounded-xl bg-slate-900 p-4">
            <div>
              <p>Partager ce benchmark via</p>

              <div class="flex justify-around my-4">
                <!--FACEBOOK ICON-->
                <a
                    :href="`https://www.facebook.com/sharer.php?quote=Venez%20voir%20la%20puissance%20du%20PC%20de%20${benchmark.user.pseudo}%20!&u=https://minerband.com${$route.fullPath}`"
                    target="_blank"
                    class="border hover:bg-[#1877f2] w-12 h-12 fill-[#1877f2] hover:fill-white border-blue-200 rounded-full flex items-center justify-center shadow-xl hover:shadow-blue-500/50 cursor-pointer"
                >
                  <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                  >
                    <path
                        d="M13.397 20.997v-8.196h2.765l.411-3.209h-3.176V7.548c0-.926.258-1.56 1.587-1.56h1.684V3.127A22.336 22.336 0 0 0 14.201 3c-2.444 0-4.122 1.492-4.122 4.231v2.355H7.332v3.209h2.753v8.202h3.312z"
                    ></path>
                  </svg>
                </a>
                <!--TWITTER ICON-->
                <a
                    :href="`https://www.twitter.com/intent/tweet?via=minerbandcom&text=Venez%20voir%20la%20puissance%20du%20PC%20de%20${benchmark.user.pseudo}%20!&url=https://minerband.com${$route.fullPath}`"
                    target="_blank"
                    class="border hover:bg-[#1d9bf0] w-12 h-12 fill-[#1d9bf0] hover:fill-white border-blue-200 rounded-full flex items-center justify-center shadow-xl hover:shadow-sky-500/50 cursor-pointer"
                >
                  <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                  >
                    <path
                        d="M19.633 7.997c.013.175.013.349.013.523 0 5.325-4.053 11.461-11.46 11.461-2.282 0-4.402-.661-6.186-1.809.324.037.636.05.973.05a8.07 8.07 0 0 0 5.001-1.721 4.036 4.036 0 0 1-3.767-2.793c.249.037.499.062.761.062.361 0 .724-.05 1.061-.137a4.027 4.027 0 0 1-3.23-3.953v-.05c.537.299 1.16.486 1.82.511a4.022 4.022 0 0 1-1.796-3.354c0-.748.199-1.434.548-2.032a11.457 11.457 0 0 0 8.306 4.215c-.062-.3-.1-.611-.1-.923a4.026 4.026 0 0 1 4.028-4.028c1.16 0 2.207.486 2.943 1.272a7.957 7.957 0 0 0 2.556-.973 4.02 4.02 0 0 1-1.771 2.22 8.073 8.073 0 0 0 2.319-.624 8.645 8.645 0 0 1-2.019 2.083z"
                    ></path>
                  </svg>
                </a>
              </div>

              <p class="text-sm">Ou copiez le lien</p>
              <!--BOX LINK-->
              <div class="border-2 border-gray-200 flex justify-between items-center mt-4 py-2">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    class="fill-gray-500 ml-2"
                >
                  <path
                      d="M8.465 11.293c1.133-1.133 3.109-1.133 4.242 0l.707.707 1.414-1.414-.707-.707c-.943-.944-2.199-1.465-3.535-1.465s-2.592.521-3.535 1.465L4.929 12a5.008 5.008 0 0 0 0 7.071 4.983 4.983 0 0 0 3.535 1.462A4.982 4.982 0 0 0 12 19.071l.707-.707-1.414-1.414-.707.707a3.007 3.007 0 0 1-4.243 0 3.005 3.005 0 0 1 0-4.243l2.122-2.121z"
                  ></path>
                  <path
                      d="m12 4.929-.707.707 1.414 1.414.707-.707a3.007 3.007 0 0 1 4.243 0 3.005 3.005 0 0 1 0 4.243l-2.122 2.121c-1.133 1.133-3.109 1.133-4.242 0L10.586 12l-1.414 1.414.707.707c.943.944 2.199 1.465 3.535 1.465s2.592-.521 3.535-1.465L19.071 12a5.008 5.008 0 0 0 0-7.071 5.006 5.006 0 0 0-7.071 0z"
                  ></path>
                </svg>

                <input class="w-full outline-none bg-transparent" type="text" placeholder="link"
                       :value="$route.fullPath">

                <button class="bg-indigo-500 text-white rounded text-sm py-2 px-5 mr-2 hover:bg-indigo-600">
                  Copier
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "singleBenchmark",
  data() {
    return {
      benchmark: {
        user: {
          pseudo: "Gumbraise",
        },
      },
    }
  }
}
</script>

<style scoped>

</style>