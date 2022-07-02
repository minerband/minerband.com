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
    dsn: "https://a0c906e868c549ef834e84ce119c78d0@o476466.ingest.sentry.io/6545066",
    integrations: [
        new BrowserTracing({
            routingInstrumentation: Sentry.vueRouterInstrumentation(router),
            tracingOrigins: ["localhost", "minerband.com", /^\//],
        }),
    ],
    tracesSampleRate: 1.0,
});