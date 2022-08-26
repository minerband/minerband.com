<template>
  <div>
    <h2 class="font-grandis-bold text-2xl">Vous aimeriez lire ceci</h2>
    <div>
      <loading v-show="loading"/>

      <span
          v-show="!loading && articles.length === 0"
      >
        Aucun article trouvé
      </span>
      <article-card
          class="flex w-full"
          v-for="(article, index) in articles"
          v-show="!loading"
          :article-key="index"
          :key="index"
          :article="article"
      />
    </div>
  </div>
</template>

<script>
import Loading from "@/vue/components/loading";
import ArticleCard from "@/vue/components/articles/articleCard";
import {fetchArticles} from "@/vue/services/articles";
import {XMLParser} from "fast-xml-parser";

export default {
  name: "articleSidebar",
  components: {
    Loading,
    ArticleCard
  },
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