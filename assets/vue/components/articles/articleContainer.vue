<template>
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
        :key="index"
        :article-key="index"
        :article="article"
    />
  </div>
</template>

<script>
import ArticleCard from "./articleCard";
import Loading from "../loading";

export default {
  name: "articleContainer",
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