<template>
  <div class="space-y-24 py-24">
    <homepage-main/>
    <homepage-softwares/>
    <homepage-benchmark/>
    <newsletter/>
    <homepage-actus
        :articles="articles"
        :loading="loading"
    />
    <contact/>
  </div>
</template>

<script>
import homepageMain from "../template-part/homepageMain";
import homepageSoftwares from "../template-part/homepageSoftwares";
import homepageActus from "../template-part/homepageActus";
import Contact from "../template-part/contactPart";
import homepageBenchmark from "../template-part/homepageBenchmark";
import {fetchArticles} from "@/vue/services/articles";
import newsletter from "@/vue/template-part/newsletter";

export default {
  name: "homepage",
  components: {
    Contact,
    homepageMain,
    homepageSoftwares,
    homepageBenchmark,
    newsletter,
    homepageActus,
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
      let response;
      try {
        response = await fetchArticles();
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.articles = response.data['hydra:member'];
    },
  },
}
</script>

<style scoped>

</style>
