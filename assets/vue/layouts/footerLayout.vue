<template>
  <div class="text-left h-1/6 px-4 py-4 md:px-12 md:py-12 w-full">
    <div class="footer-1 py-8 sm:py-4">

      <div class="container mx-auto">
        <span class="block mb-12 px-4 md:px-0">
          <img alt="" class="h-12" src="@/images/minerband_white_wordmark.svg"/>
        </span>
        <div class="sm:flex sm:flex-wrap sm:-mx-4 md:py-4 space-y-8 xl:space-y-0">
          <div class="px-4 sm:w-1/2 md:w-1/4 xl:w-1/6">
            <h4 class="text-lg font-gilroy-bold tracking-wider text-gray-500 mb-4 sm:mb-6">minerband</h4>
            <ul class="list-none footer-links border-b border-solid border-transparent font-light text-gray-300">
<!--              <li class="mb-2">-->
<!--                <router-link to="/">A propos</router-link>-->
<!--              </li>-->
              <li class="mb-2">
                <a href="/files/minerband-branding-2022.pdf" target="_blank" download>Branding</a>
              </li>
<!--              <li class="mb-2">-->
<!--                <router-link to="/">Pricing</router-link>-->
<!--              </li>-->
<!--              <li class="mb-2">-->
<!--                <router-link to="/">Fonctionnalités</router-link>-->
<!--              </li>-->
              <li class="mb-2">
                <a :href="path.login">Connexion</a>/<a :href="path.register">Inscription</a>
              </li>
              <li class="mb-2">
                <a href="https://status.minerband.com/" target="_blank">Status des serveurs</a>
              </li>
              <li class="mb-2">
                <router-link :to="{name: 'singlePage', params: {slug: 'cgu'}}">CGU</router-link>
              </li>
            </ul>
          </div>
          <div class="px-4 sm:w-1/2 md:w-1/4 xl:w-1/6">
            <h4 class="text-lg font-gilroy-bold tracking-wider text-gray-500 mb-4 sm:mb-6">Fonctionnalités</h4>
            <ul class="list-none footer-links border-b border-solid border-transparent font-light text-gray-300">
              <li class="mb-2">
                <router-link :to="{name:'calculatorPage'}">Convertisseur de hash</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name:'comparePage'}">Comparaison de matériel</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name:'blogPage'}">Actualités</router-link>
              </li>
            </ul>
          </div>
          <div class="px-4 sm:w-1/2 md:w-1/4 xl:w-1/6">
            <h4 class="text-lg font-gilroy-bold tracking-wider text-gray-500 mb-4 sm:mb-6">Développeurs</h4>
            <ul class="list-none footer-links border-b border-solid border-transparent font-light text-gray-300">
              <li class="mb-2">
                <a href="/api">APIs</a>
              </li>
<!--              <li class="mb-2">-->
<!--                <router-link to="/">Programme bug hunter</router-link>-->
<!--              </li>-->
<!--              <li class="mb-2">-->
<!--                <router-link to="/">Développement commercial</router-link>-->
<!--              </li>-->
            </ul>
          </div>
          <div class="px-4 sm:w-1/2 md:w-1/4 xl:w-1/6">
            <h4 class="text-lg font-gilroy-bold tracking-wider text-gray-500 mb-4 sm:mb-6">Collections</h4>
            <ul class="list-none footer-links border-b border-solid border-transparent font-light text-gray-300">
              <li class="mb-2">
                <router-link :to="{name:'brandsPage'}">Marques</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name:'constructorPage'}">Constructeurs</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name:'chipPage'}">Puces</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name:'componentPage'}">Composants</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name:'poolPage'}">Pools</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name:'coinPage'}">Coins</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name:'algorithmPage'}">Algorithmes</router-link>
              </li>
            </ul>
          </div>
          <div class="px-4 sm:w-1/2 md:w-1/4 xl:w-1/6">
            <h4 class="text-lg font-gilroy-bold tracking-wider text-gray-500 mb-4 sm:mb-6">Contenu</h4>
            <ul class="list-none footer-links border-b border-solid border-transparent font-light text-gray-300">
              <li class="mb-2">
                <router-link :to="{name:'blogPage'}">Blog</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name: 'contactPage'}">Aide</router-link>
              </li>
<!--              <li class="mb-2">-->
<!--                <router-link to="/">Changelog</router-link>-->
<!--              </li>-->
              <li class="mb-2">
                <router-link :to="{name: 'singlePage', params: {slug: 'about'}}">Qui sommes-nous ?</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name:'contactPage'}">Contactez-nous</router-link>
              </li>
            </ul>
          </div>
          <div class="px-4 sm:w-1/2 md:w-1/4 xl:w-1/6">
            <h4 class="text-lg font-gilroy-bold tracking-wider text-gray-500 mb-4 sm:mb-6">Autres liens</h4>
            <ul class="list-none footer-links border-b border-solid border-transparent font-light text-gray-300">
              <li class="mb-2">
                <router-link :to="{name: 'singlePage', params: {slug: 'whats-minerband'}}">A quoi sert minerband ?</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name: 'blogPage'}">Débuter dans le trading</router-link>
              </li>
              <li class="mb-2">
                <router-link :to="{name: 'blogPage'}">Débuter dans le mining</router-link>
              </li>
            </ul>
          </div>
        </div>
        <hr class="mb-5 opacity-25"/>
        <div class="flex flex-col">
          <p class="font-light text-center text-gray-500">
            © {{ year() }} minerband. Tous les droits sont réservés.
          </p>
          <div class="flex flex-row  align-middle space-x-8 text-2xl text-gray-500 justify-center mt-4">
            <router-link :to="{name: 'contactPage'}">
              <svg class="h-8 w-8 relative -top-1" fill="currentColor" viewBox="0 0 20 20"
                   xmlns="http://www.w3.org/2000/svg">
                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
              </svg>
            </router-link>
            <a href="https://twitter.com/minerbandcom" target="_blank">
              <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"
                   xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
              </svg>
            </a>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "footerLayout",
  data() {
    return {
      path: window.paths
    }
  },
  methods: {
    year() {
      const year = new Date
      return year.getFullYear()
    }
  }
}
</script>

<style scoped>

</style>
