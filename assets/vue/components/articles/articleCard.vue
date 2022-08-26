<template>
  <router-link
      :to="{name: 'singleArticle', params: {slug: articleKey}}"
      class="bg-cover bg-no-repeat bg-center bg-gray-900 rounded-xl"
      :style="`background-image: url('${articleInfo.img.src}')`">
    <div class="bg-gradient-to-b from-transparent to-minerband-dark p-4 w-full">
      <h3 class="bottom-0 mt-24 md:mt-48 text-center font-grandis-bold" v-html="article.title"></h3>
      <p class="text-center" v-html="articleInfo.p[0]"></p>
    </div>
  </router-link>
</template>

<script>
import {XMLParser} from "fast-xml-parser";

export default {
  name: "articleCard",
  data() {
    return {
      articleInfo: String,
    }
  },
  props: {
    article: {
      type: Object,
      required: true,
    },
    articleKey: {
      type: Number
    }
  },
  mounted() {
    this.getImage()
  },
  methods: {
    getImage() {
      const options = {
        ignoreAttributes: false,
        attributeNamePrefix : "",
      };
      const parser = new XMLParser(options);
      this.articleInfo = parser.parse(this.article.description);
    }
  }
}
</script>

<style scoped>

</style>