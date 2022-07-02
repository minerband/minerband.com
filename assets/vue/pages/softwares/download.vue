<template>
    <div class="space-y-24 py-24">
      <div class="container px-4 mx-auto space-y-16 pt-12">
        <div class="space-y-8">
          <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          download</span>

            <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
              Les <span
                class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">applications</span>
              minerband
            </h1>
          </div>
        </div>

        <div class="w-full bg-indigo-600 rounded-3xl md:grid grid-cols-2 gap-4">
          <div class="space-y-8 p-8 md:p-16">
            <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          benchmark</span>

              <h2 class="text-white font-grandis capitalize w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
                minerband Benchmark
              </h2>
            </div>
            <p class="my-4 text-lg leading-tight">
              L'application minerband Benchmark permet de vous faciliter le calcul de rentabilité de votre machine en 2
              clics. L'application est disponible sous Windows 10 et 11, Mac et Linux Desktop et CLI ! Les fichiers de
              cette application sont open-source et sont disponibles sur la page
              <a href="https://github.com/minerband" target="_blank" class="font-gilroy-bold">GitHub de minerband</a>.
              Vous pouvez contribuer à l'amélioration de l'application et votre nom sera crédité sur notre site !
            </p>
          </div>
          <img src="@/images/cryptomining.svg" alt="" class="hidden md:block pr-8 md:pr-16 w-full">
        </div>

        <div class="w-full bg-blue-400 rounded-3xl md:grid grid-cols-2 gap-4">
          <div class="space-y-8 p-8 md:p-16">
            <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          mobile</span>

              <h2 class="text-white font-grandis capitalize w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
                minerband sur mobile
              </h2>
            </div>
            <p class="my-4 text-lg leading-tight">
              L'application minerband sur mobile vous permet d'accéder à vos benchmarks effectués, à accéder plus
              facilement à nos collections: Pools, Coins, Algorithmes. Grâce à l'application sur mobile, vous pourrez
              plus facilement lire nos derniers articles sur la crypto !
            </p>
            <div class="mx-auto md:mx-0 w-2/3 md:grid grid-cols-2">
              <a target="_blank"
                 href='https://play.google.com/store/apps/developer?id=Gumbraise&hl=ln&gl=US&pcampaignid=pcampaignidMKT-Other-global-all-co-prtnr-py-PartBadge-Mar2515-1'>
                <img
                    alt='Disponible sur Google Play'
                    src='https://play.google.com/intl/en_us/badges/static/images/badges/fr_badge_web_generic.png'/>
              </a>
            </div>
          </div>
          <img src="@/images/cryptomining.svg" alt="" class="hidden md:block pr-8 md:pr-16 w-full">
        </div>

      </div>
    </div>
</template>

<script>

export default {
  name: "download",
}
</script>

<style scoped>

</style>