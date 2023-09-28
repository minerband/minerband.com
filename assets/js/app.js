import {createRouter, createWebHistory} from "vue-router";
import error from "../vue/layouts/error";
import download from "../vue/pages/softwares/download";
import page from "../vue/pages/page";
import singlePuce from "../vue/pages/puces/singlePuce";
import singleComponent from "../vue/pages/components/singleComponent";
import constructors from "../vue/pages/constructors/constructors";
import singleConstructor from "../vue/pages/constructors/singleConstructor";
import puce from "../vue/pages/puces/puce";
import component from "../vue/pages/components/component";
import singleBenchmark from "../vue/pages/benchmarks/singleBenchmark";
import profile from "../vue/pages/profile";
import compare from "../vue/pages/softwares/compare";
import collaborators from "@/vue/pages/collaborators";

const routes = [
    {name: 'comparePage', path: '/compare', component: compare},
    {name: 'comparePageVSwithout2', path: '/compare/:gpu1-vs-', component: compare},
    {name: 'comparePageVS', path: '/compare/:gpu1-vs-:gpu2', component: compare},
    {name: 'profilePage', path: '/profile/:username', component: profile},
    {name: 'constructorPage', path: '/constructors', component: constructors},
    {name: 'singleConstructor', path: '/constructors/:slug', component: singleConstructor},
    {name: 'chipsetPage', path: '/chipsets', component: puce},
    {name: 'singleChipset', path: '/chipsets/:slug', component: singlePuce},
    {name: 'componentPage', path: '/components', component: component},
    {name: 'singleComponent', path: '/components/:slug', component: singleComponent},
    {path: '/benchmarks', redirect: {name: 'downloadPage'}},
    {name: 'singleBenchmark', path: '/benchmarks/:id', component: singleBenchmark},
    {name: 'downloadPage', path: '/download', component: download},
    {name: 'collaboratorsPage', path: '/collaborators', component: collaborators},
    {name: 'singlePage', path: '/:slug', component: page},
    {path: '/:pathMatch(.*)*', component: error},
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

export default router