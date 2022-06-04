<template>
  <div class="container px-3 mx-auto flex flex-wrap flex-col md:flex-row items-center h-screen">
    <div class="m-auto">
      <p class="text-5xl text-minerband-cyan font-grandis-bold">404</p>
      <h1 class="text-6xl">Page introuvable</h1>
      <p class="mt-4 text-gray-200 text-lg">Vérifiez l'URL et réessayez</p>
      <div class="block md:flex md:space-x-4">
        <span @click="$router.back()"
           class="cursor-pointer flex bg-white hover:bg-gray-200 text-minerband mx-auto lg:mx-0 hover:underline font-bold rounded-full my-4 md:my-6 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">
          Revenir en arrière
        </span>
        <router-link :to="{name: 'contactPage'}"
           class="cursor-pointer flex bg-gray-200 hover:bg-white text-minerband mx-auto lg:mx-0 hover:underline font-bold rounded-full my-4 md:my-6 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">
          Contacter le support
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>

export default {
  name: "error",
}
</script>

<style scoped>

</style>
