<template>
  <div class="space-y-24 py-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="space-y-8">
        <div class="relative w-full">
          <span
              class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          profile</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
            <span
                class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">{{
                user.username
              }}</span>
          </h1>
        </div>
      </div>

      <div class="w-full grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-4">
        <div class="col-span-1">
          <div class="rounded-xl bg-slate-900 p-4 space-y-4">
            <img :src="user.avatarUrl" :alt="`L'avatar de ${user.username}`"
                 class="rounded-full w-full">
            <p class="text-center text-xl md:text-2xl font-bold leading-tight">{{ user.username }}</p>
            <p class="text-center text-md">{{ user.biography }}</p>
            <div class="w-full py-2">
              <div class="h-0.5 mx-auto w-full bg-blue-600"></div>
            </div>
            <div>
              <p><span class="font-bold">Membre depuis le: </span>{{ user.createdAtAgo }}</p>
              <p><span class="font-bold">Dernière connexion le: </span>{{ user.lastConnexionAtAgo }}</p>
              <p><span class="font-bold">Nombre de benchmarks: </span>{{ user.benchmarksNumber }}</p>
            </div>
          </div>
        </div>

        <benchmark-container
          :title="`Derniers benchmarks de ${user.username}`"
          :username="user.username"
          :row-number="10"
          />

      </div>
    </div>
  </div>
</template>

<script>
import {fetchSingleUser} from "@/vue/services/users";
import BenchmarkContainer from "@/vue/components/benchmarks/benchmarkContainer";
import {fetchBenchmarks} from "@/vue/services/benchmarks";

export default {
  name: "profile",
  components: {
    BenchmarkContainer,
  },
  data() {
    return {
      user: {},
      benchmarks: {},
      loading: true,
    }
  },
  created() {
    this.loadSingleUser();
  },
  methods: {
    async loadSingleUser() {
      this.loading = true;
      let response;
      try {
        response = await fetchSingleUser(this.$route.params.username);
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      this.user = response.data;
    },

    async loadBenchmarks() {
      let response;
      try {
        response = await fetchBenchmarks(this.username);
      } catch (e) {
        return;
      }
      this.benchmarks = response.data["hydra:member"];
    },
  },
}
</script>

<style scoped>

</style>