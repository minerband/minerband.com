<template>
  <section class="container mx-auto px-4 py-8 text-center space-y-8 bg-cover bg-no-repeat bg-center bg-opacity-10"
           style="background-image: url('/assets/images/background-newsletter.svg')">
    <p class="my-4 md:text-3xl text-xl leading-tight text-center">
      Entrez votre email pour commencer gratuitement l'aventure avec minerband
    </p>
    <div class="bg-white rounded-lg p-1 block md:flex w-full lg:w-1/3 mx-auto gap-2">
      <input type="email" class="focus:outline-none bg-transparent text-minerband-dark rounded-r-lg p-3 w-full md:w-3/5"
             placeholder="Votre adresse mail">
      <button class="rounded-md bg-gradient-to-br from-blue-500 to-indigo-700 py-3 px-4 text-white w-full md:w-2/5">
        Démarrer avec nous
      </button>
    </div>
  </section>
</template>

<script>
export default {
  name: "newsletter"
}
</script>

<style scoped>

</style>