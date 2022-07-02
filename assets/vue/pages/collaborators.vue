<template>
  <div class="space-y-24">
    <div class="container px-4 mx-auto space-y-16 pt-12">
      <div class="relative w-full">
        <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
          <span
              class="break-all text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">Collaborateurs</span>
        </h1>
      </div>

      <div class="max-w-8xl mx-auto flex justify-center">
        <div class="flex flex-wrap justify-center">
          <div
              v-for="(collaborator, index) in collaborators"
              :key="index"
          >
            <a :href="collaborator.github"
               target="_blank"
               class="flex flex-col w-48 items-center pb-16"
            >
              <img :src="`${collaborator.github}.png`"
                   :alt="`Photo de ${collaborator.name}`"
                   loading="lazy"
                   class="h-24 w-24 rounded-full">
              <span class="light:text-sky-darker dark:text-white font-semibold pt-4">{{ collaborator.name }}</span>
              <span class="text-gray-500 dark:text-gray-400">{{ collaborator.location }}</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
const collaborators = [
  {name: 'Kellis Le Louër', github: 'https://github.com/Gumbraise', location: 'Caen, Normandie'},
  {name: 'π-thagore', github: 'https://github.com/Phobetore', location: 'France'},
  {name: 'Maxence Levillain', github: 'https://github.com/Makou46', location: 'Percy, Normandie'},
  {name: 'Hugo Chatigny', github: 'https://github.com/cubikean/', location: 'Marigny, Normandie'},
];

export default {
  name: "collaborators",
  setup() {
    return {
      collaborators,
    }
  },
}
</script>

<style scoped>

</style>
