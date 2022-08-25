<template>
  <router-view v-slot="{ Component }">
    <Transition appear>
      <Component :is="Component"/>
    </Transition>
  </router-view>
</template>

<script>
export default {
  name: "App",
}
</script>