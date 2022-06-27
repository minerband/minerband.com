<template>
  <router-link
      :to="{name: 'singleArticle', params: {slug: article.id}}"
      class="bg-cover bg-no-repeat bg-center flex w-full bg-gray-900 rounded-xl"
      style="background-image: url('https://journalducoin-com.exactdn.com/app/uploads/2022/04/bitifinex-panne.jpg')">
    <div class="bg-gradient-to-b from-transparent to-minerband-dark p-4 w-full">
      <h3 class="bottom-0 mt-24 md:mt-48 text-center font-grandis-bold">{{ article.title }}</h3>
      <p class="text-center">{{ article.shortContent }}</p>
    </div>
  </router-link>
</template>

<script>
export default {
  name: "articleCard",
  props: {
    article: {
      type: Object,
      required: true,
    },
  },
}
</script>

<style scoped>

</style>