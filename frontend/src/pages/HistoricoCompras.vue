<template>
  <div>
    <div class="mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Histórico de Compras</h2>
      <p class="text-sm text-gray-500 mt-1">Todas as entradas de estoque registradas</p>
    </div>

    <div v-if="carregando" class="card text-center py-12 text-gray-400">Carregando...</div>
    <div v-else-if="compras.length === 0" class="card text-center py-12 text-gray-400">
      <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
      <p>Nenhuma compra registrada</p>
    </div>

    <div v-else class="space-y-4">
      <div v-for="compra in compras" :key="compra.id" class="card">
        <div class="flex items-start justify-between mb-4">
          <div>
            <div class="flex items-center gap-3">
              <span class="text-sm font-mono text-gray-400">#{{ compra.id }}</span>
              <h3 class="font-semibold text-gray-900">{{ compra.fornecedor }}</h3>
            </div>
            <p class="text-xs text-gray-400 mt-1">{{ formatData(compra.created_at) }}</p>
          </div>
          <span class="font-bold text-blue-600 text-lg">{{ formatMoeda(compra.total) }}</span>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b border-gray-100">
                <th class="text-left py-2 px-2 text-gray-500 font-medium">Produto</th>
                <th class="text-right py-2 px-2 text-gray-500 font-medium">Quantidade</th>
                <th class="text-right py-2 px-2 text-gray-500 font-medium">Preço Unit.</th>
                <th class="text-right py-2 px-2 text-gray-500 font-medium">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in compra.itens" :key="item.id" class="border-b border-gray-50">
                <td class="py-2 px-2 text-gray-800">{{ item.produto?.nome }}</td>
                <td class="py-2 px-2 text-right text-gray-600">{{ item.quantidade }}</td>
                <td class="py-2 px-2 text-right text-gray-600">{{ formatMoeda(item.preco_unitario) }}</td>
                <td class="py-2 px-2 text-right font-medium text-gray-800">{{ formatMoeda(item.subtotal) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { compraService } from '../services/api.js'

const compras = ref([])
const carregando = ref(true)

const formatMoeda = (v) => Number(v).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })
const formatData = (d) => new Date(d).toLocaleString('pt-BR')

onMounted(async () => {
  try {
    const res = await compraService.listar()
    compras.value = res.data
  } finally {
    carregando.value = false
  }
})
</script>
