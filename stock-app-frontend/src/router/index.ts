import { createRouter, createWebHistory } from 'vue-router'
import Dashboard from '../views/Dashboard.vue'
import Products from '../views/Products.vue'
import Sales from '../views/Sales.vue'
import StockHistory from '../views/StockHistory.vue'

const routes = [
  { path: '/', component: Dashboard },
  { path: '/products', component: Products },
  { path: '/sales', component: Sales },
  { path: '/stock-history', component: StockHistory }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
