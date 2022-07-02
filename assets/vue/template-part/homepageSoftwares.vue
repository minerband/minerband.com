<template>
  <section>
    <div class="container px-4 mx-auto m-8">
      <h2 class="sr-only">Nos applications</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-3">

        <div class="md:transform hover:-translate-y-2 duration-200">
          <router-link :to="{name: 'calculatorPage'}">
            <div class="bg-gray-900 rounded-xl p-4 grid grid-cols-3 gap-4">
              <img src="@/images/undraw_Calculator_0evy.svg" alt="Calculatrice" class="w-full">
              <div class="block col-span-2 space-y-2">
                <h3 class="text-white font-grandis uppercase text-center w-full md:text-left text-lg md:text-xl font-bold leading-tight break-words">
                  Convertisseur de hash</h3>
                <p class="leading-tight text-md md:text-lg text-gray-500">Vérifiez la rentabilité de votre matériel en
                  temps réel grâce à notre large base de données continuellement actualisée</p>
              </div>
            </div>
          </router-link>
        </div>

        <div class="md:transform md:-translate-y-3 hover:-translate-y-5 duration-200 order-first md:order-none">
          <router-link :to="{name: 'downloadPage'}">
            <div class="bg-gradient-to-br from-blue-400 to-indigo-600 p-4 rounded-xl grid grid-cols-3 gap-4">
              <img src="@/images/undraw_progressive_app_m-9-ms.svg" alt="Application"
                   class="w-full transform md:-translate-y-10">
              <div class="block col-span-2 space-y-2">
                <h3 class="text-minerband-dark font-grandis uppercase text-center w-full md:text-left text-lg md:text-xl font-bold leading-tight break-words">
                  Application</h3>
                <p class="leading-tight text-md md:text-lg text-gray-800">Téléchargez notre application pour faciliter
                  le
                  calcul de rentabilité de votre machine !</p>
              </div>
            </div>
          </router-link>
        </div>

        <div class="md:transform hover:-translate-y-2 duration-200">
          <router-link :to="{name: 'comparePage'}">
            <div class="bg-gray-900 rounded-xl p-4 grid grid-cols-3 gap-4">
              <img src="@/images/undraw_split_testing_l1uw.svg" alt="Comparaison" class="w-full">
              <div class="block col-span-2 space-y-2">
                <h3 class="text-white font-grandis uppercase text-center w-full md:text-left text-lg md:text-xl font-bold leading-tight break-words">
                  Comparateur de matériel</h3>
                <p class="leading-tight text-md md:text-lg text-gray-500">Comparez la rentabilité et la puissance de
                  votre
                  matériel par rapport à d'autres composants</p>
              </div>
            </div>
          </router-link>
        </div>

      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: "homepageSoftwares"
}
</script>

<style scoped>

</style>
