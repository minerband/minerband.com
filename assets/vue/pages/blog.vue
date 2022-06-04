<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="relative w-full">
       <span
           class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          blog</span>

        <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
          Notre <span
            class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">blog</span>
          !
        </h1>
      </div>

      <div class="grid grid-cols-1 xl:grid-cols-3 md:grid-cols-2 gap-8 md:gap-3">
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
            <h3 class="bottom-0 mt-24 md:mt-48 text-center font-grandis-bold">Bitcoin et Ethereum poursuivent leur
              récupération depuis le crash du marché de mai</h3>
            <p class="text-center">Les principales crypto-monnaies ont terminé la semaine en force, alors que les
              fondamentaux
              solides pour Bitcoin et Ethereum reviennent...</p>
          </div>
        </router-link>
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
            <h3 class="bottom-0 mt-24 md:mt-48 text-center font-grandis-bold">Bitcoin et Ethereum poursuivent leur
              récupération depuis le crash du marché de mai</h3>
            <p class="text-center">Les principales crypto-monnaies ont terminé la semaine en force, alors que les
              fondamentaux
              solides pour Bitcoin et Ethereum reviennent...</p>
          </div>
        </router-link>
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
            <h3 class="bottom-0 mt-24 md:mt-48 text-center font-grandis-bold">Bitcoin et Ethereum poursuivent leur
              récupération depuis le crash du marché de mai</h3>
            <p class="text-center">Les principales crypto-monnaies ont terminé la semaine en force, alors que les
              fondamentaux
              solides pour Bitcoin et Ethereum reviennent...</p>
          </div>
        </router-link>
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
            <h3 class="bottom-0 mt-24 md:mt-48 text-center font-grandis-bold">Bitcoin et Ethereum poursuivent leur
              récupération depuis le crash du marché de mai</h3>
            <p class="text-center">Les principales crypto-monnaies ont terminé la semaine en force, alors que les
              fondamentaux
              solides pour Bitcoin et Ethereum reviennent...</p>
          </div>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>

export default {
  name: "blog",
}
</script>

<style scoped>

</style>