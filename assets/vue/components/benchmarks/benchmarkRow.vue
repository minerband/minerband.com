<template>
  <tr
      v-for="(benchmark, index) in benchmarks"
      :key="index"
      class="border-b border-gray-700 hover:bg-slate-900"
  >
    <th scope="row" class="p-4 font-medium text-white whitespace-nowrap">
      <router-link
          :to="{name: 'singleBenchmark', params: {id: benchmark.uuid}}"
          class="hover:underline"
      >
        <p>{{ benchmark.uuid }}</p>
      </router-link>
    </th>
    <td class="p-4">
      <router-link
          :to="{name: 'singleBenchmark', params: {id: benchmark.uuid}}"
          class="hover:underline"
      >
        <p>{{ benchmark.hash }}H/s</p>
      </router-link>
    </td>
    <td class="p-4">
      <router-link
          :to="{name: 'singleBenchmark', params: {id: benchmark.uuid}}"
          class="hover:underline"
      >
        <p>{{ benchmark.createdAtAgo }}</p>
      </router-link>
    </td>
  </tr>
</template>

<script>
export default {
  name: "benchmarkRow",
  props: {
    benchmarks: {
      type: Object,
      required: true,
    },
    rowNumber: Number,
  }
}
</script>

<style scoped>

</style>