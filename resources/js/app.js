import './bootstrap';
import Vue from 'vue';
import { BootstrapVue, IconsPlugin } from 'bootstrap-vue'

import App from './voting/app';
const path = document.getElementById('script_intact').getAttribute('src');
const id = document.getElementById('app_intact').getAttribute('data-id');
const name = document.getElementById('app_intact').getAttribute('data-name');

// const app = new Vue({
//     el: '#app_intact',
//     render: h => h(App, {props: { trackerId })
//     //components: { App }
// });

new Vue({
  render: h => h(App, {
    props: {
      path,
      id,
      name
    }
  })
}).$mount('#app_intact');