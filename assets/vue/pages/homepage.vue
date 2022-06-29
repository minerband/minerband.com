<template>
  <div class="space-y-24 py-24">
    <homepage-main/>
    <homepage-softwares/>
    <homepage-benchmark/>
    <homepage-actus
        articles=""
        loading=""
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

export default {
  name: "homepage",
  components: {
    Contact,
    homepageMain,
    homepageSoftwares,
    homepageBenchmark,
    homepageActus,
  },

}
</script>

<style scoped>

</style>
