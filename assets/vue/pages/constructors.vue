<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          constructeurs</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            Les <span
              class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">constructeurs</span>
          </h1>
        </div>
      </div>

      <div class="w-full grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mx-auto">
        <router-link :to="{name: 'singleConstructor', params: {slug: 'nvidia'}}"
                     class="border border-gray-300 rounded-xl p-4 md:p-8 space-y-4 hover:bg-white hover:bg-opacity-20 duration-100 cursor-pointer">
          <img src="@/images/Nvidia_(logo).svg.png" alt="" class="rounded-xl">
          <h2 class="text-white capitalize text-center w-full text-xl md:text-2xl font-bold leading-tight">
            Nvidia
          </h2>
        </router-link>
        <router-link :to="{name: 'singleConstructor', params: {slug: 'amd'}}"
                     class="border border-gray-300 rounded-xl p-4 md:p-8 space-y-4 hover:bg-white hover:bg-opacity-20 duration-100 cursor-pointer">
          <img src="@/images/AMD_Logo.svg.png" alt="" class="rounded-xl">
          <h2 class="text-white capitalize text-center w-full text-xl md:text-2xl font-bold leading-tight">
            AMD
          </h2>
        </router-link>
        <router-link :to="{name: 'singleConstructor', params: {slug: 'ati'}}"
                     class="border border-gray-300 rounded-xl p-4 md:p-8 space-y-4 hover:bg-white hover:bg-opacity-20 duration-100 cursor-pointer">
          <img src="@/images/1280px-ATI-Logo.svg.png" alt="" class="rounded-xl">
          <h2 class="text-white capitalize text-center w-full text-xl md:text-2xl font-bold leading-tight">
            ATI Technologies
          </h2>
        </router-link>
        <router-link :to="{name: 'singleConstructor', params: {slug: 'intel'}}"
                     class="border border-gray-300 rounded-xl p-4 md:p-8 space-y-4 hover:bg-white hover:bg-opacity-20 duration-100 cursor-pointer">
          <img src="@/images/Intel_logo_(2020,_dark_blue).svg.png" alt="" class="rounded-xl">
          <h2 class="text-white capitalize text-center w-full text-xl md:text-2xl font-bold leading-tight">
            Intel
          </h2>
        </router-link>
        <router-link :to="{name: 'singleConstructor', params: {slug: 'qualcomm'}}"
                     class="border border-gray-300 rounded-xl p-4 md:p-8 space-y-4 hover:bg-white hover:bg-opacity-20 duration-100 cursor-pointer">
          <img src="@/images/langfr-1920px-Qualcomm-Logo.svg.png" alt="" class="rounded-xl">
          <h2 class="text-white capitalize text-center w-full text-xl md:text-2xl font-bold leading-tight">
            Qualcomm
          </h2>
        </router-link>
      </div>

    </div>
  </div>
</template>

<script>
export default {
  name: "constructors"
}
</script>

<style scoped>

</style>