<template>
  <div class="space-y-24 py-24 article">
    <div
        class="container px-4 mx-auto space-y-16 pt-12"
        v-if="!loading"
    >
      <div class="relative w-full">
       <span
           class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          article</span>

        <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
          <span
              class="break-all text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold"
              v-html="article.title"></span>
        </h1>
      </div>

      <div class="antialiased text-summary text-slate-400">
        <div class="max-w-8xl mx-auto">
          <div class="grid lg:grid-cols-4 grid-cols-1 gap-4">
            <div class="hidden lg:block col-span-1 w-full mx-auto">
              <div class="sticky top-16">
                <header class="relative z-20">
                  <div id="sommaire"></div>
                </header>
              </div>
            </div>

            <div class="col-span-2 w-full mx-auto space-y-4" id="content">
              <p class="md:text-justify text-left text-xl"
                 v-html="articleDesc"
              >
              </p>
              <figure>
                <img :src="`${this.articleInfo.img.src}`"
                     :alt="`L'image de l'article`"
                     class="w-full rounded-xl h-96 object-cover">
              </figure>
              <p class="md:text-justify text-left text-xl"
                 v-html="content[1]"
              >
              </p>
            </div>

            <article-sidebar
                class="col-span-1 space-y-4"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {fetchArticles, fetchSingleArticle} from "../../services/articles";
import ArticleSidebar from "@/vue/components/articles/articleSidebar";
import {XMLParser} from "fast-xml-parser";

export default {
  name: "article",
  components: {ArticleSidebar},
  data() {
    return {
      article: {},
      loading: true,
      content: [],
      articleInfo: String,
      articleDesc: String,
    }
  },
  created() {
    this.loadArticle();
  },
  methods: {
    async loadArticle() {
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
      this.article = articlesOutput.rss.channel.item[this.$route.params.slug];

      const options = {
        ignoreAttributes: false,
        attributeNamePrefix: "",
      };
      const parser2 = new XMLParser(options);
      this.articleInfo = parser2.parse(this.article["content:encoded"]);

      this.articleDesc = parser2.parse(this.article.description).p[0];

      let content = this.article["content:encoded"].split(".");
      (this.content).push((content.slice(0, 2)).join('.'));
      (this.content).push((content.slice(2)).join('.'));
    },
  },
}
</script>

<style scoped>

</style>