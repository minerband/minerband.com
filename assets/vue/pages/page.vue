<template>
  <div>
    <error
        v-if="!loading && post.length === 0"
    />
    <loading
        v-if="loading"
    />
    <div
        v-if="!loading && post.length !== 0"
        class="space-y-24 py-24"
    >
      <div class="container px-4 mx-auto space-y-16 pt-12">
        <div class="relative w-full">
       <span
           class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          page</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
          <span
              class="break-all text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">{{ post.title }}</span>
          </h1>
        </div>

        <div class="antialiased text-summary text-slate-400">
          <div class="max-w-8xl mx-auto">
            <div class="col-span-2 w-full mx-auto space-y-4" id="content">
              <p class="md:text-justify text-left text-xl">{{ post.content }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {fetchSinglePage} from "@/vue/services/pages";
import error from "@/vue/layouts/error";
import loading from "@/vue/components/loading";

export default {
  name: "page",
  components: {
    error,
    loading,
  },
  data() {
    return {
      post: [],
      loading: true,
    }
  },
  created() {
    this.loadSinglePage();
  },
  methods: {
    async loadSinglePage() {
      this.loading = true;
      let response;
      try {
        response = await fetchSinglePage(this.$route.params.slug);
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      if (response.data["hydra:totalItems"] !== 0) {
        this.post = response.data["hydra:member"][0];
      }
    },
  },
}
</script>

<style scoped>

</style>