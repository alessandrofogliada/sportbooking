import { createRouter, createWebHistory } from 'vue-router'
import CampiList from '../components/CampiList.vue'
import CampoDettaglio from '../components/CampoDettaglio.vue'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: CampiList
  },
  {
    path: '/campo/:id',
    name: 'CampoDettaglio',
    component: CampoDettaglio,
    props: true
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
