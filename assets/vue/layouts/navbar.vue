<template>
  <Disclosure as="nav" class="sticky top-0 z-30 w-full transition duration-200" id="nav">
    <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
      <div class="relative flex items-center justify-between h-24">
        <div class="absolute inset-y-0 left-0 flex items-center md:hidden">
          <DisclosureButton type="button"
                            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white"
                            aria-controls="mobile-menu" aria-expanded="false">
            <span class="sr-only">Open main menu</span>
            <MenuIcon v-if="!open" class="block h-6 w-6" aria-hidden="true"/>
            <XIcon v-else class="block h-6 w-6" aria-hidden="true"/>
          </DisclosureButton>
        </div>
        <div class="flex-1 flex items-center justify-center md:items-stretch md:justify-start">
          <div class="flex-shrink-0 flex items-center">
            <router-link :to="{name: 'homePage'}">
              <img class="block lg:hidden h-8 w-auto"
                   src="@/images/minerband_white_wordmark.svg" alt="Workflow">
              <img class="hidden lg:block h-8 w-auto"
                   src="@/images/minerband_white_wordmark.svg"
                   alt="Workflow">
            </router-link>
          </div>
          <div class="hidden md:block md:ml-6">
            <div class="flex space-x-4 text-sm">
              <router-link v-for="item in navigation"
                           :key="item.name"
                           :to="{name: item.href}"
                           custom
                           v-slot="{ href, route, navigate, isActive, isExactActive }"
              >
                <a :href="href"
                   :class="[isActive ? 'text-white border-b-2 border-blue-400 font-gilroy-bold' : 'text-gray-300 transition duration-200 hover:border-b-2 hover:text-white', 'px-3 py-2 font-medium']"
                   :aria-current="isActive ? 'page' : undefined">
                  {{ item.name }}
                </a>
              </router-link>
            </div>
          </div>
        </div>
        <div
            class="absolute inset-y-0 right-0 flex items-center pr-2 sm:static sm:inset-auto sm:ml-6 sm:pr-0 space-x-4 hidden md:flex"
            v-if="path.logout === null"
        >
          <a :href="path.login" class="rounded-md py-2 px-4 text-white">
            Connexion
          </a>
          <a :href="path.register"
             class="rounded-md bg-gradient-to-br from-blue-500 to-indigo-700 py-2 px-4 text-white">
            Démarrer avec nous
          </a>
        </div>
        <div
            class="absolute inset-y-0 right-0 flex items-center pr-2 sm:static sm:inset-auto sm:ml-6 sm:pr-0 space-x-4 hidden md:flex"
            v-if="path.logout !== null"
        >
          <a :href="path.logout" class="rounded-md py-2 px-4 text-white">
            Déconnexion
          </a>
          <router-link
              :to="{name: 'profilePage', params: {username: path.profile}}"
              class="rounded-md bg-gradient-to-br from-blue-500 to-indigo-700 py-2 px-4 text-white"
          >
            Mon profil
          </router-link>
        </div>
      </div>
    </div>

    <DisclosurePanel class="md:hidden" id="mobile-menu">
      <div class="px-2 py-4 space-y-4 bg-minerband-dark bg-opacity-90 backdrop-filter backdrop-blur-sm rounded-b-md">
        <div class="space-y-1">
          <router-link v-for="item in navigation"
                       :key="item.name"
                       :to="{name: item.href}"
                       custom
                       v-slot="{ href, route, navigate, isActive, isExactActive }">
            <a :href="href"
               :class="[isActive ? 'text-white' : 'text-gray-300 transition duration-200 hover:text-white', 'w-auto block px-3 py-2 font-medium']"
               :aria-current="isActive ? 'page' : undefined">
              {{ item.name }}
            </a>
          </router-link>
        </div>
        <div class="w-full py-2">
          <div class="h-0.5 opacity-25 mx-auto w-64 my-0 py-0 bg-minerband-cyan"></div>
        </div>
        <div class="flex items-center relative space-x-4 justify-center"
             v-if="path.logout === null"
        >
          <a :href="path.login" class="rounded-md py-2 px-4 text-white">
            Connexion
          </a>
          <a :href="path.register"
             class="rounded-md bg-gradient-to-br from-blue-500 to-indigo-700 py-2 px-4 text-white">
            Démarrer avec nous
          </a>
        </div>
        <div class="flex items-center relative space-x-4 justify-center"
             v-if="path.logout !== null"
        >
          <a :href="path.logout" class="rounded-md py-2 px-4 text-white">
            Déconnexion
          </a>
          <router-link :to="{name: 'profilePage', params: {username: path.profile}}"
                       class="rounded-md bg-gradient-to-br from-blue-500 to-indigo-700 py-2 px-4 text-white"
          >
            Mon profil
          </router-link>
        </div>
      </div>
    </DisclosurePanel>
  </Disclosure>
</template>

<script>
import {Disclosure, DisclosureButton, DisclosurePanel, Menu, MenuButton, MenuItem, MenuItems} from '@headlessui/vue'
import {BellIcon, MenuIcon, XIcon} from '@heroicons/vue/outline'

const navigation = [
  {name: 'Convertisseur de hash', href: 'calculatorPage', current: true},
  {name: 'Comparateur de matériel', href: 'comparePage', current: false},
  {name: 'Blog', href: 'blogPage', current: false},
  {name: 'Contactez-nous', href: 'contactPage', current: false},
]

export default {
  name: 'navbar',
  components: {
    Disclosure,
    DisclosureButton,
    DisclosurePanel,
    Menu,
    MenuButton,
    MenuItem,
    MenuItems,
    BellIcon,
    MenuIcon,
    XIcon,
  },
  data() {
    return {
      path: window.paths
    }
  },
  setup() {
    return {
      navigation,
    }
  },
  mounted() {
    let myNav = document.getElementById('nav');
    window.onscroll = function () {
      "use strict";
      if (document.body.scrollTop >= 20 || document.documentElement.scrollTop >= 20) {
        myNav.classList.add('bg-minerband-dark');
      } else {
        myNav.classList.remove('bg-minerband-dark')
      }
    };
  }
}
</script>
