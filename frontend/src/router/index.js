import { createRouter, createWebHistory } from 'vue-router'

import LoginPage from '../pages/LoginPage.vue'
import QuotesPage from '../pages/QuotesPage.vue'
import CreateQuotePage from '../pages/CreateQuotePage.vue'
import QuoteDetailPage from '../pages/QuoteDetailPage.vue'
import { isLoggedIn } from '../auth/authStore'


const router = createRouter({
  history: createWebHistory(),
  routes: [
    // { path: '/__refresh__', component: { template: '<div />' } },
    { path: '/', redirect: '/quotes' },
    { path: '/login', name: 'login', component: LoginPage },

    { path: '/quotes', component: QuotesPage, meta: { auth: true } },
    { path: '/quotes/new', component: CreateQuotePage, meta: { auth: true } },
    { path: '/quotes/:id', component: QuoteDetailPage, meta: { auth: true } },
  ],
})

router.beforeEach((to) => {
  if (to.meta.auth && !isLoggedIn()) return '/login'
})

export default router
