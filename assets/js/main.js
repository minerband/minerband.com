import {createApp} from "vue";
import router from "./app";
import App from "../vue/App"

const app = createApp(App)
app.use(router)
app.mount('#app')
