<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          profile</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            <span
                class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">{{
                $route.params.username
              }}</span>
          </h1>
        </div>
      </div>

      <div class="w-full grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-4">
        <div class="col-span-1">
          <div class="rounded-xl bg-slate-900 p-4 space-y-4">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/ac/Default_pfp.jpg" alt=""
                 class="rounded-full w-full">
            <p class="text-center text-xl md:text-2xl font-bold leading-tight">Gumbraise</p>
            <p class="text-center text-md">Je suis développeur web mais aussi très passionné de cryptomonnaies. C'est
              d'ailleurs moi le créateur de ce merveilleux site !</p>
            <div class="w-full py-2">
              <div class="h-0.5 mx-auto w-full bg-blue-600"></div>
            </div>
            <div>
              <p><span class="font-bold">Membre depuis le: </span>3 avril 2017</p>
              <p><span class="font-bold">Dernière connexion le: </span>19 mai 2022</p>
              <p><span class="font-bold">Nombre de benchmarks: </span>56</p>
            </div>
          </div>
        </div>
        <div class="px-4 md:px-8 space-y-4 md:col-span-3">
          <div class="space-y-4">
            <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
              Derniers benchmarks de {{ $route.params.username }}
            </h2>
            <div class="h-0.5 mx-auto w-full bg-slate-700"></div>
          </div>
          <last-benchmarks
              :benchmarks="10"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import lastBenchmarks from "../template-part/lastBenchmarks";

export default {
  name: "profile",
  components: {
    lastBenchmarks,
  },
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