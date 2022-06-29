<template>
  <section v-show="!loading && articles.length === 0">
    <div class="container px-4 mx-auto space-y-16">
      <div class="relative w-full">
       <span
           class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          actualités</span>

        <h2 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
          Les dernières <span
            class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">actualités</span>
          crypto !
        </h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-3">
        <loading v-show="loading"/>
        <article-card
            class="flex w-full"
            v-for="(article, index) in articles"
            v-show="!loading"
            :key="index"
            :article="article"
        />
      </div>
    </div>
    <div class="justify-center flex">
      <router-link :to="{name: 'blogPage'}"
                   class="bg-indigo-600 text-white mx-auto lg:mx-0 hover:underline font-bold rounded-full my-6 py-4 px-8 shadow-lg focus:outline-none focus:shadow-outline transform transition hover:scale-105 duration-300 ease-in-out">
        Parcourir tous les articles
      </router-link>
    </div>
  </section>
</template>

<script>
import Loading from "@/vue/components/loading";
import ArticleCard from "@/vue/components/articles/articleCard";

export default {
  name: "homepageActus",
  components: {
    Loading,
    ArticleCard
  },
  props: {
    loading: {
      type: Boolean,
      required: true,
    },
    articles: {
      type: Array,
      required: true,
    },
  },
}
</script>

<style scoped>

</style>
