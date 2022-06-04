<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="relative w-full">
       <span
           class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          inscription</span>

        <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
          Commencez l'<span
            class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">Aventure</span>
          avec nous !
        </h1>
      </div>
      <div class="space-y-4">
        <div class="mx-auto max-w-md bg-gray-900 rounded-xl px-8 pt-2 pb-6 space-y-4">
          <h2 class="my-4 md:text-3xl text-xl leading-tight text-center">Inscription</h2>

          <div class="flex flex-wrap space-y-2">
            <div class="w-full">
              <div class="relative">
                <label for="username" class="leading-7 text-sm text-gray-600">Nom d'utilisateur</label>
                <input type="text" id="username" name="username"
                       class="w-full bg-white bg-opacity-10 rounded border border-gray-300 focus:border-white focus:bg-opacity-70 text-base outline-none text-gray-300 focus:text-gray-900 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
              </div>
            </div>
            <div class="w-full">
              <div class="relative">
                <label for="email" class="leading-7 text-sm text-gray-600">Email</label>
                <input type="email" id="email" name="email"
                       class="w-full bg-white bg-opacity-10 rounded border border-gray-300 focus:border-white focus:bg-opacity-70 text-base outline-none text-gray-300 focus:text-gray-900 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
              </div>
            </div>
            <div class="w-full">
              <div class="relative">
                <label for="password" class="leading-7 text-sm text-gray-600">Mot de passe</label>
                <input type="password" id="password" name="password"
                       class="w-full bg-white bg-opacity-10 rounded border border-gray-300 focus:border-white focus:bg-opacity-70 text-base outline-none text-gray-300 focus:text-gray-900 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
              </div>
            </div>
            <div class="w-full">
              <div class="relative">
                <label for="password_retype" class="leading-7 text-sm text-gray-600">Répétez le mot de passe</label>
                <input type="password" id="password_retype" name="password_retype"
                       class="w-full bg-white bg-opacity-10 rounded border border-gray-300 focus:border-white focus:bg-opacity-70 text-base outline-none text-gray-300 focus:text-gray-900 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
              </div>
            </div>
            <div class="w-full pt-4">
              <button
                  class="flex mx-auto hover:underline border-white border text-white hover:text-gray-800 hover:bg-white font-bold rounded-full py-3 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition duration-300">
                Continuer
              </button>
            </div>
          </div>
        </div>
        <p class="text-center">On se connait déjà ?
          <router-link :to="{name: 'loginPage'}" class="go-up">Connectez-vous</router-link>
        </p>
      </div>
    </div>
  </div>
</template>

<script>

export default {
  name: "signup",

}
</script>

<style scoped>

</style>