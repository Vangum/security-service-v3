import { createApp } from 'vue';
import { createVuetify } from 'vuetify';
import App from './App.vue';
import router from './router';
import pinia from './stores/pinia';
import {ru} from "vuetify/locale";

const THEME_KEY = 'security:theme';

const PRIMARY = '#1867C0';

const vuetify = createVuetify({
  theme: {
    defaultTheme: (window.localStorage.getItem(THEME_KEY) as 'light' | 'dark') ?? 'light',
    themes: {
      light: {
        colors: {
          primary: PRIMARY,
        },
      },
      dark: {
        colors: {
          primary: PRIMARY,
          surface: '#1E1E1E',
          background: '#121212',
        },
      },
    },
  },
  icons: {
    defaultSet: 'mdi',
  },
    locale: {
        locale: 'ru',
        messages: { ru },
    },
});

const app = createApp(App);

app.use(router);
app.use(pinia);
app.use(vuetify);

app.mount('#app');
