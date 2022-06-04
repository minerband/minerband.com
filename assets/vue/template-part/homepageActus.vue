<template>
  <section>
    <div class="container px-4 mx-auto space-y-16">
      <div class="relative w-full">
       <span
           class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          actualités</span>

        <h2 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
          Les dernières <span
            class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">actualités</span>
          crypto !
        </h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-3">
        <router-link :to="{name: 'singleArticle', params: {slug: 'Ceci est un article'}}" class="bg-cover bg-no-repeat bg-center flex w-full bg-gray-900 rounded-xl"
             style="background-image: url('https://journalducoin-com.exactdn.com/app/uploads/2022/04/bitifinex-panne.jpg')">
          <div class="bg-gradient-to-b from-transparent to-minerband-dark p-4">
            <h3 class="bottom-0 mt-24 md:mt-48 text-center font-grandis-bold">Gagne 10€ en Bitcoin</h3>
            <p class="text-center">Invite un ami à s'inscrire sur Minerband et vous deux allés recevoir gratuitement
              10€ en Bitcoin...</p>
          </div>
        </router-link>
        <router-link :to="{name: 'singleArticle', params: {slug: 'Ceci est un article'}}" class="bg-cover bg-no-repeat bg-center flex w-full bg-gray-900 rounded-xl"
             style="background-image: url('https://journalducoin-com.exactdn.com/app/uploads/2022/01/KUcoin-6.jpg')">
          <div class="bg-gradient-to-b from-transparent to-minerband-dark p-4">
            <h3 class="bottom-0 mt-24 md:mt-48 text-center font-grandis-bold">PayPal lance sa propre crypto !</h3>
            <p class="text-center">PayPal permettra désormais à ses utilisateurs au Royaume-Uni d'acheter, de vendre et
              de conserver des cryptos à partir de la semaine prochaine...</p>
          </div>
        </router-link>
        <router-link :to="{name: 'singleArticle', params: {slug: 'Ceci est un article'}}" class="bg-cover bg-no-repeat bg-center flex w-full bg-gray-900 rounded-xl"
             style="background-image: url('https://journalducoin-com.exactdn.com/app/uploads/2022/04/Regulation-camera-europe-1.jpg')">
          <div class="bg-gradient-to-b from-transparent to-minerband-dark p-4">
            <h3 class="bottom-0 mt-24 md:mt-48 text-center font-grandis-bold">Bitcoin et Ethereum poursuivent leur récupération depuis le crash du marché de mai</h3>
            <p class="text-center">Les principales crypto-monnaies ont terminé la semaine en force, alors que les fondamentaux
              solides pour Bitcoin et Ethereum reviennent...</p>
          </div>
        </router-link>
      </div>
    </div>
    <div class="justify-center flex">
      <router-link :to="{name: 'blogPage'}"
                   class="bg-indigo-600 text-white mx-auto lg:mx-0 hover:underline font-bold rounded-full my-6 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">
        Parcourir tous les articles
      </router-link>
    </div>
  </section>
</template>

<script>
export default {
  name: "homepageActus"
}
</script>

<style scoped>

</style>
