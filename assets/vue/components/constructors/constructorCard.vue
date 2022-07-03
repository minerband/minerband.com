<template>
  <router-link :to="{name: 'singleConstructor', params: {slug: constructor.slug}}"
               class="border border-gray-300 rounded-xl p-4 md:p-8 space-y-4 hover:bg-white hover:bg-opacity-20 duration-100 cursor-pointer">
    <img :src="`/images/default/${constructor.imageName ? constructor.imageName : 'unknown.svg'}`"
         :alt="`L'image de ${constructor.name}`"
         class="rounded-xl w-full">
    <h2 class="text-white capitalize text-center w-full text-xl md:text-2xl font-bold leading-tight">
      {{ constructor.name }}
    </h2>
  </router-link>
</template>

<script>
export default {
  name: "constructorCard",
  props: {
    constructor: {
      type: Object,
      required: true,
    },
  },
}
</script>

<style scoped>

</style>