import { createRouter, createWebHashHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'

const routes = [
  { path: '/', component: HomeView },
  { path: '/cours', component: () => import('../views/CoursView.vue') },
  { path: '/cours/:id', component: () => import('../views/CoursDetailView.vue') },
  { path: '/exercices', component: () => import('../views/ExercicesView.vue') },
  { path: '/annales', component: () => import('../views/AnnalesView.vue') },
  { path: '/souwel', component: () => import('../views/SouwelView.vue') },
]

export default createRouter({ history: createWebHashHistory(), routes })
