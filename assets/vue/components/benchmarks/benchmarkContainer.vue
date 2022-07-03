<template>
  <div class="px-4 md:px-8 space-y-4 md:col-span-3">
    <div class="space-y-4" v-if="title">
      <h2 class="text-white capitalize w-full text-xl md:text-2xl font-bold leading-tight">
        {{ title }}
      </h2>
      <div class="h-0.5 mx-auto w-full bg-slate-700"></div>
    </div>
    <div class="rounded-xl space-y-4">
      <div class="relative space-y-4">
        <div class="overflow-x-auto relative">
          <table class="table-auto w-full text-sm text-left text-gray-400">
            <thead class="text-xs uppercase text-gray-400 border-b border-gray-800">
            <tr>
              <th scope="col" class="p-3">
                Identifiant
              </th>
              <th scope="col" class="p-3">
                Hash moyen
              </th>
              <th scope="col" class="p-3">
                Date
              </th>
            </tr>
            </thead>
            <tbody>
            <benchmark-row
                :row-number="rowNumber ? rowNumber : 10"
                :benchmarks="benchmarks"
            />
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import BenchmarkRow from "@/vue/components/benchmarks/benchmarkRow";
import {fetchBenchmarks} from "@/vue/services/benchmarks";

export default {
  name: "benchmarkContainer",
  components: {BenchmarkRow},
  props: {
    title: {
      type: String,
      required: false,
    },
    rowNumber: {
      type: Number,
      required: false,
    },
    username: {
      type: String,
      default: null,
      required: false,
    },
  },
  data() {
    return {
      benchmarks: {},
    }
  },
  created() {
    this.loadBenchmarks();
  },
  methods: {
    async loadBenchmarks() {
      let response;
      try {
        response = await fetchBenchmarks(this.username);
      } catch (e) {
        return;
      }
      this.benchmarks = response.data["hydra:member"];
    },
  }
}
</script>

<style scoped>

</style>