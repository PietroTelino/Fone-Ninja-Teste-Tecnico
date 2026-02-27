<template>
  <div class="min-h-screen bg-gray-50">
    <aside class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200 shadow-sm z-10">
      <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
        <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
          </svg>
        </div>
        <div>
          <h1 class="font-bold text-gray-900 text-sm">ERP Estoque</h1>
          <p class="text-xs text-gray-500">Sistema de Gestão</p>
        </div>
      </div>

      <nav class="px-3 py-4 space-y-1">
        <p class="px-3 py-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Cadastros</p>
        <router-link to="/" class="nav-item" :class="{ 'nav-active': $route.name === 'produtos' }">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
          </svg>
          Produtos
        </router-link>

        <p class="px-3 py-1 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-4">Movimentações</p>
        <router-link to="/compras" class="nav-item" :class="{ 'nav-active': $route.name === 'compras' }">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
          Nova Compra
        </router-link>
        <router-link to="/vendas" class="nav-item" :class="{ 'nav-active': $route.name === 'vendas' }">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
          </svg>
          Nova Venda
        </router-link>

        <p class="px-3 py-1 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-4">Histórico</p>
        <router-link to="/historico-compras" class="nav-item" :class="{ 'nav-active': $route.name === 'historico-compras' }">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
          Hist. Compras
        </router-link>
        <router-link to="/historico-vendas" class="nav-item" :class="{ 'nav-active': $route.name === 'historico-vendas' }">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
          Hist. Vendas
        </router-link>
      </nav>
    </aside>

    <main class="ml-64 p-8 min-h-screen">
      <router-view />
    </main>
  </div>
</template>

<style>
.nav-item {
  @apply flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors duration-150;
}
.nav-active {
  @apply bg-blue-50 text-blue-700 hover:bg-blue-50 hover:text-blue-700;
}
</style>
