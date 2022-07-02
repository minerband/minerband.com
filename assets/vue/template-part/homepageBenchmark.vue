<template>
  <section>
    <div class="container px-4 mx-auto space-y-16">
      <div class="relative w-full">
       <span
           class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          benchmarks</span>

        <h2 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
          Les derniers <span
            class="text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">benchmarks</span>
        </h2>
      </div>

      <benchmark-container
          :row-number="5"
      />
    </div>
  </section>
</template>

<script>
// import lastBenchmarks from "../components/benchmarks/lastBenchmarks";

import BenchmarkContainer from "@/vue/components/benchmarks/benchmarkContainer";

export default {
  name: "homepageBenchmark",
  components: {
    BenchmarkContainer
    // lastBenchmarks,
  }
}
</script>

<style scoped>

</style>