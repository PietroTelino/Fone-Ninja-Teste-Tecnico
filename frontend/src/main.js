import { createApp } from 'vue'
import { createRouter, createWebHistory } from 'vue-router'
import './style.css'
import App from './App.vue'
import Produtos from './pages/Produtos.vue'
import Compras from './pages/Compras.vue'
import Vendas from './pages/Vendas.vue'
import HistoricoCompras from './pages/HistoricoCompras.vue'
import HistoricoVendas from './pages/HistoricoVendas.vue'

const routes = [
  { path: '/', component: Produtos, name: 'produtos' },
  { path: '/compras', component: Compras, name: 'compras' },
  { path: '/vendas', component: Vendas, name: 'vendas' },
  { path: '/historico-compras', component: HistoricoCompras, name: 'historico-compras' },
  { path: '/historico-vendas', component: HistoricoVendas, name: 'historico-vendas' },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

createApp(App).use(router).mount('#app')
