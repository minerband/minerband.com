<template>
  <div class="w-full grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mx-auto">
    <loading v-show="loading"/>

    <span
        v-show="!loading && constructors.length === 0"
    >
        Aucun constructeur trouvé
      </span>
    <constructor-card
        class=""
        v-for="(constructor, index) in constructors"
        v-show="!loading"
        :key="index"
        :constructor="constructor"
    />
  </div>
</template>

<script>
import Loading from "../loading";
import ConstructorCard from "@/vue/components/constructors/constructorCard";

export default {
  name: "constructorContainer",
  components: {ConstructorCard, Loading},
  props: {
    loading: {
      type: Boolean,
      required: true,
    },
    constructors: {
      type: Array,
      required: true,
    },
  },
}
</script>

<style scoped>

</style>