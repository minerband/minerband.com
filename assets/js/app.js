import '../bootstrap';

import {createRouter, createWebHistory} from "vue-router";
import homepage from "../vue/pages/homepage";
import calculator from "../vue/pages/softwares/calculator";
import error from "../vue/layouts/error";
import contact from "../vue/pages/contact";
import download from "../vue/pages/softwares/download";
import blog from "../vue/pages/blog/blog";
import article from "../vue/pages/blog/article";
import page from "../vue/pages/page";
import brands from "../vue/pages/brands/brands";
import singleBrand from "../vue/pages/brands/singleBrand";
import singlePuce from "../vue/pages/puces/singlePuce";
import singleComponent from "../vue/pages/components/singleComponent";
import constructors from "../vue/pages/constructors/constructors";
import singleConstructor from "../vue/pages/constructors/singleConstructor";
import puce from "../vue/pages/puces/puce";
import component from "../vue/pages/components/component";
import singleBenchmark from "../vue/pages/benchmarks/singleBenchmark";
import pool from "../vue/pages/pools/pool";
import singlePool from "../vue/pages/pools/singlePool";
import singleCoin from "../vue/pages/coins/singleCoin";
import coin from "../vue/pages/coins/coin";
import profile from "../vue/pages/profile";
import compare from "../vue/pages/softwares/compare";
import algorithm from "../vue/pages/algorithms/algorithm";
import singleAlgorithm from "../vue/pages/algorithms/singleAlgorithm";
import collaborators from "@/vue/pages/collaborators";

const routes = [
    {name: 'homePage', path: '/', component: homepage},
    {name: 'calculatorPage', path: '/calculator', component: calculator},
    {name: 'comparePage', path: '/compare', component: compare},
    {name: 'comparePageVSwithout2', path: '/compare/:gpu1-vs-', component: compare},
    {name: 'comparePageVS', path: '/compare/:gpu1-vs-:gpu2', component: compare},
    {name: 'profilePage', path: '/profile/:username', component: profile},
    {name: 'contactPage', path: '/contact', component: contact},
    {name: 'brandsPage', path: '/brands', component: brands},
    {name: 'singleBrand', path: '/brands/:slug', component: singleBrand},
    {name: 'constructorPage', path: '/constructors', component: constructors},
    {name: 'singleConstructor', path: '/constructors/:slug', component: singleConstructor},
    {name: 'chipPage', path: '/chips', component: puce},
    {name: 'singleChip', path: '/chips/:slug', component: singlePuce},
    {name: 'componentPage', path: '/components', component: component},
    {name: 'singleComponent', path: '/components/:slug', component: singleComponent},
    {path: '/benchmarks', redirect: {name: 'downloadPage'}},
    {name: 'singleBenchmark', path: '/benchmarks/:id', component: singleBenchmark},
    {name: 'poolPage', path: '/pools', component: pool},
    {name: 'singlePool', path: '/pools/:slug', component: singlePool},
    {name: 'coinPage', path: '/coins', component: coin},
    {name: 'singleCoin', path: '/coins/:slug', component: singleCoin},
    {name: 'algorithmPage', path: '/algorithms', component: algorithm},
    {name: 'singleAlgorithm', path: '/algorithms/:slug', component: singleAlgorithm},
    {name: 'downloadPage', path: '/download', component: download},
    {name: 'blogPage', path: '/blog', component: blog},
    {name: 'singleArticle', path: '/blog/:slug', component: article},
    {name: 'collaboratorsPage', path: '/collaborators', component: collaborators},
    {name: 'singlePage', path: '/:slug', component: page},
    {path: '/:pathMatch(.*)*', component: error},
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

export default router