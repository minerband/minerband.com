<template>
    <div class="space-y-24 py-24">
      <div class="container px-4 mx-auto space-y-16 pt-12">
        <div class="space-y-8">
          <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          contact</span>

            <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
              Formulaire de <span
                class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">contact</span>
            </h1>
          </div>
          <p class="my-4 md:text-3xl text-xl leading-tight text-center">
            Nous tenons compte de tous les messages que vous nous envoyez !
          </p>
        </div>
        <div class="lg:w-1/2 md:w-2/3 mx-auto">
          <div class="flex flex-wrap -m-2">
            <div class="p-2 w-1/2">
              <div class="relative">
                <label for="name" class="leading-7 text-sm text-gray-600">Nom / Prénom</label>
                <input type="text" id="name" name="name"
                       class="w-full bg-white bg-opacity-10 rounded border border-gray-300 focus:border-white focus:bg-opacity-70 text-base outline-none text-gray-300 focus:text-gray-900 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
              </div>
            </div>
            <div class="p-2 w-1/2">
              <div class="relative">
                <label for="email" class="leading-7 text-sm text-gray-600">Email</label>
                <input type="email" id="email" name="email"
                       class="w-full bg-white bg-opacity-10 rounded border border-gray-300 focus:border-white focus:bg-opacity-70 text-base outline-none text-gray-300 focus:text-gray-900 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
              </div>
            </div>
            <div class="p-2 w-full">
              <div class="relative">
                <label for="message" class="leading-7 text-sm text-gray-600">Message</label>
                <textarea id="message" name="message"
                          class="w-full bg-white bg-opacity-10 rounded border border-gray-300 focus:border-white focus:bg-opacity-70 text-base outline-none text-gray-300 focus:text-gray-900 py-1 px-3 resize-y leading-6 h-36 transition-colors duration-200 ease-in-out"></textarea>
              </div>
            </div>
            <div class="p-2 w-full">
              <button
                  class="flex mx-auto hover:underline border-white border text-white hover:text-gray-800 hover:bg-white font-bold rounded-full py-3 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition duration-300">
                Envoyer le message
              </button>
            </div>
            <div class="w-full pt-4 mt-8 border-t border-gray-200 text-center space-y-6">
              <a href="mailto:support@minerband.com" class="go-up">support@minerband.com</a>
<!--              <div class="text-center justify-center flex">-->
<!--                <a class="text-gray-500">-->
<!--                  <svg fill="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"-->
<!--                       class="w-5 h-5"-->
<!--                       viewBox="0 0 24 24">-->
<!--                    <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path>-->
<!--                  </svg>-->
<!--                </a>-->
<!--              </div>-->
            </div>
          </div>
        </div>
      </div>
    </div>
</template>

<script>
export default {
  name: "contact",
}
</script>

<style scoped>

</style>