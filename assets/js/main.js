import {createApp} from "vue";
import router from "./app";
import App from "../vue/App"
import * as Sentry from "@sentry/vue";
import { BrowserTracing } from "@sentry/tracing";

const app = createApp(App)
app.use(router)
app.mount('#app')

Sentry.init({
    app,
    trackComponents: true,
    hooks: ["mount", "update", "destroy"],
    dsn: process.env.SENTRY_DSN,
    integrations: [
        new BrowserTracing({
            routingInstrumentation: Sentry.vueRouterInstrumentation(router),
            tracingOrigins: ["localhost", "minerband.com", /^\//],
        }),
    ],
    tracesSampleRate: 1.0,
});