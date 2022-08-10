<template>
  <section class="container mx-auto px-4 text-center space-y-8 md:space-y-16">
    <div class="relative w-full">
       <span
           class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          contact</span>
      <h2 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
        Une <span
          class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">question</span> ?
      </h2>
    </div>
    <p class="my-4 md:text-3xl text-xl leading-tight text-center">
      Si vous souhaitez devenir partenaire de minerband ou contribuer à l'aventure, n'hésitez pas à nous contacter. Nous tenons compte de tous les messages que vous nous envoyez !
    </p>
    <router-link :to="{name: 'contactPage'}">
      <button
          class="mx-auto lg:mx-0 hover:underline bg-white text-gray-800 font-bold rounded-full my-6 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">
        Nous contacter
      </button>
    </router-link>
  </section>
</template>

<script>
export default {
  name: "contactPart"
}
</script>

<style scoped>

</style>