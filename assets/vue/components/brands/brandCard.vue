<template>
  <router-link :to="{name: 'singleBrand', params: {slug: brand.slug}}"
               class="border border-gray-300 rounded-xl p-4 md:p-8 space-y-4 hover:bg-white hover:bg-opacity-20 duration-100 cursor-pointer">
    <img :src="`/images/default/${brand.imageName ? brand.imageName : 'unknown.svg'}`"
         :alt="`L'image de ${brand.name}`"
         class="rounded-xl w-full">
    <h2 class="text-white capitalize text-center w-full text-xl md:text-2xl font-bold leading-tight">
      {{ brand.name }}
    </h2>
  </router-link>
</template>

<script>
export default {
  name: "brandCard",
  props: {
    brand: {
      type: Object,
      required: true,
    },
  },
}
</script>

<style scoped>

</style>