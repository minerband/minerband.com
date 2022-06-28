<template>
  <div class="space-y-24 py-24">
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
              class="break-all text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">{{
              article.title
            }}</span>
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
              >
                {{ content[0] }}
              </p>
              <figure>
                <img :src="`/images/articles/${article.imageName}`"
                     :alt="`L'image de ${article.title}`"
                     class="w-full rounded-xl h-96 object-cover">
              </figure>
              <p class="md:text-justify text-left text-xl"
              >
                {{ content[1] }}
              </p>
            </div>

            <div class="col-span-1 space-y-4">
              <h2 class="font-grandis-bold text-2xl">Vous aimeriez lire ceci</h2>
              <div>
                <router-link :to="{name: 'singleArticle', params: {slug: 'Ceci est un article'}}"
                             class="bg-cover bg-no-repeat bg-center flex w-full bg-gray-900 rounded-xl"
                             style="background-image: url('https://journalducoin-com.exactdn.com/app/uploads/2022/04/bitifinex-panne.jpg')">
                  <div class="bg-gradient-to-b from-transparent to-minerband-dark p-4">
                    <h3 class="bottom-0 mt-12 md:mt-24 text-center font-grandis-bold">Gagne 10€ en Bitcoin</h3>
                    <p class="text-center">Invite un ami à s'inscrire sur Minerband et vous deux allés recevoir
                      gratuitement
                      10€ en Bitcoin...</p>
                  </div>
                </router-link>
                <router-link :to="{name: 'singleArticle', params: {slug: 'Ceci est un article'}}"
                             class="bg-cover bg-no-repeat bg-center flex w-full bg-gray-900 rounded-xl"
                             style="background-image: url('https://journalducoin-com.exactdn.com/app/uploads/2022/04/bitifinex-panne.jpg')">
                  <div class="bg-gradient-to-b from-transparent to-minerband-dark p-4">
                    <h3 class="bottom-0 mt-12 md:mt-24 text-center font-grandis-bold">Gagne 10€ en Bitcoin</h3>
                    <p class="text-center">Invite un ami à s'inscrire sur Minerband et vous deux allés recevoir
                      gratuitement
                      10€ en Bitcoin...</p>
                  </div>
                </router-link>
                <router-link :to="{name: 'singleArticle', params: {slug: 'Ceci est un article'}}"
                             class="bg-cover bg-no-repeat bg-center flex w-full bg-gray-900 rounded-xl"
                             style="background-image: url('https://journalducoin-com.exactdn.com/app/uploads/2022/04/bitifinex-panne.jpg')">
                  <div class="bg-gradient-to-b from-transparent to-minerband-dark p-4">
                    <h3 class="bottom-0 mt-12 md:mt-24 text-center font-grandis-bold">Gagne 10€ en Bitcoin</h3>
                    <p class="text-center">Invite un ami à s'inscrire sur Minerband et vous deux allés recevoir
                      gratuitement
                      10€ en Bitcoin...</p>
                  </div>
                </router-link>
                <router-link :to="{name: 'singleArticle', params: {slug: 'Ceci est un article'}}"
                             class="bg-cover bg-no-repeat bg-center flex w-full bg-gray-900 rounded-xl"
                             style="background-image: url('https://journalducoin-com.exactdn.com/app/uploads/2022/04/bitifinex-panne.jpg')">
                  <div class="bg-gradient-to-b from-transparent to-minerband-dark p-4">
                    <h3 class="bottom-0 mt-12 md:mt-24 text-center font-grandis-bold">Gagne 10€ en Bitcoin</h3>
                    <p class="text-center">Invite un ami à s'inscrire sur Minerband et vous deux allés recevoir
                      gratuitement
                      10€ en Bitcoin...</p>
                  </div>
                </router-link>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {fetchSingleArticle} from "../../services/articles";

export default {
  name: "article",
  data() {
    return {
      article: {},
      loading: true,
      content: [],
    }
  },
  created() {
    this.loadArticle();
  },
  methods: {
    async loadArticle() {
      this.loading = true;
      let response;
      try {
        response = await fetchSingleArticle(this.$route.params.slug);
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.article = response.data;

      let content = this.article.content.split(".");
      (this.content).push((content.slice(0, 2)).join('. '));
      (this.content).push((content.slice(2)).join('. '));
    },
  },
}
</script>

<style scoped>

</style>