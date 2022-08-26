<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="relative w-full">
       <span
           class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          blog</span>

        <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
          Notre <span
            class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">blog</span>
          !
        </h1>
      </div>

      <article-container
          class="grid grid-cols-1 xl:grid-cols-3 md:grid-cols-2 gap-8 md:gap-3"
          :loading="loading"
          :articles="articles"
      />
    </div>
  </div>
</template>

<script>
import {fetchArticles} from "../../services/articles";
import ArticleContainer from "../../components/articles/articleContainer";

const {XMLParser} = require("fast-xml-parser");

export default {
  name: "blog",
  components: {ArticleContainer},
  data() {
    return {
      articles: [],
      loading: true,
    }
  },
  created() {
    this.loadArticles();
  },
  methods: {
    async loadArticles() {
      this.loading = true;
      let response, articlesOutput;
      try {
        response = await fetchArticles();

        const parser = new XMLParser();
        articlesOutput = parser.parse(response.data);

        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.articles = articlesOutput.rss.channel.item;
    },
  },
}
</script>

<style scoped>

</style>