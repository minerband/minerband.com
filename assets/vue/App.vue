<template>
  <navbar/>
  <router-view v-slot="{ Component }">
    <Transition appear>
      <Component :is="Component"/>
    </Transition>
  </router-view>
  <footer-layout/>
</template>

<script>
import Navbar from "./layouts/navbar";
import FooterLayout from "./layouts/footerLayout";

export default {
  name: "App",
  components: {FooterLayout, Navbar},
}
</script>