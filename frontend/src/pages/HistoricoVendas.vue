<template>
  <div>
    <div class="mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Histórico de Vendas</h2>
      <p class="text-sm text-gray-500 mt-1">Todas as saídas de estoque e lucros registrados</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
      <div class="card text-center">
        <p class="text-sm text-gray-500">Total de Vendas</p>
        <p class="text-2xl font-bold text-gray-900 mt-1">{{ vendas.length }}</p>
      </div>
      <div class="card text-center">
        <p class="text-sm text-gray-500">Receita Total</p>
        <p class="text-2xl font-bold text-blue-600 mt-1">{{ formatMoeda(receitaTotal) }}</p>
      </div>
      <div class="card text-center">
        <p class="text-sm text-gray-500">Lucro Total</p>
        <p class="text-2xl font-bold mt-1" :class="lucroTotal >= 0 ? 'text-green-600' : 'text-red-600'">{{ formatMoeda(lucroTotal) }}</p>
      </div>
    </div>

    <div v-if="carregando" class="card text-center py-12 text-gray-400">Carregando...</div>
    <div v-else-if="vendas.length === 0" class="card text-center py-12 text-gray-400">
      <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
      <p>Nenhuma venda registrada</p>
    </div>

    <div v-else class="space-y-4">
      <div v-for="venda in vendas" :key="venda.id" class="card">
        <div class="flex items-start justify-between mb-4">
          <div>
            <div class="flex items-center gap-3">
              <span class="text-sm font-mono text-gray-400">#{{ venda.id }}</span>
              <h3 class="font-semibold text-gray-900">{{ venda.cliente }}</h3>
              <span :class="venda.status === 'ativa' ? 'badge-success' : 'badge-danger'">
                {{ venda.status }}
              </span>
            </div>
            <p class="text-xs text-gray-400 mt-1">{{ formatData(venda.created_at) }}</p>
          </div>
          <div class="text-right">
            <p class="font-bold text-gray-900 text-lg">{{ formatMoeda(venda.total) }}</p>
            <p class="text-sm font-medium" :class="venda.lucro >= 0 ? 'text-green-600' : 'text-red-600'">
              Lucro: {{ formatMoeda(venda.lucro) }}
            </p>
          </div>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b border-gray-100">
                <th class="text-left py-2 px-2 text-gray-500 font-medium">Produto</th>
                <th class="text-right py-2 px-2 text-gray-500 font-medium">Qtd</th>
                <th class="text-right py-2 px-2 text-gray-500 font-medium">Custo Médio</th>
                <th class="text-right py-2 px-2 text-gray-500 font-medium">Preço Unit.</th>
                <th class="text-right py-2 px-2 text-gray-500 font-medium">Subtotal</th>
                <th class="text-right py-2 px-2 text-gray-500 font-medium">Lucro</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in venda.itens" :key="item.id" class="border-b border-gray-50">
                <td class="py-2 px-2 text-gray-800">{{ item.produto?.nome }}</td>
                <td class="py-2 px-2 text-right text-gray-600">{{ item.quantidade }}</td>
                <td class="py-2 px-2 text-right text-gray-400">{{ formatMoeda(item.custo_medio_snapshot) }}</td>
                <td class="py-2 px-2 text-right text-gray-600">{{ formatMoeda(item.preco_unitario) }}</td>
                <td class="py-2 px-2 text-right font-medium text-gray-800">{{ formatMoeda(item.subtotal) }}</td>
                <td class="py-2 px-2 text-right font-medium" :class="item.lucro >= 0 ? 'text-green-600' : 'text-red-600'">
                  {{ formatMoeda(item.lucro) }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div v-if="venda.status === 'ativa'" class="mt-3 flex justify-end">
          <button @click="cancelar(venda)" class="btn-danger text-xs px-3 py-1.5" :disabled="cancelando === venda.id">
            {{ cancelando === venda.id ? 'Cancelando...' : 'Cancelar Venda' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { vendaService } from '../services/api.js'

const vendas = ref([])
const carregando = ref(true)
const cancelando = ref(null)

const formatMoeda = (v) => Number(v).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })
const formatData = (d) => new Date(d).toLocaleString('pt-BR')

const receitaTotal = computed(() => vendas.value.filter(v => v.status === 'ativa').reduce((acc, v) => acc + Number(v.total), 0))
const lucroTotal = computed(() => vendas.value.filter(v => v.status === 'ativa').reduce((acc, v) => acc + Number(v.lucro), 0))

const cancelar = async (venda) => {
  if (!confirm('Deseja cancelar esta venda? O estoque será revertido.')) return
  cancelando.value = venda.id
  try {
    await vendaService.cancelar(venda.id)
    await carregar()
  } catch (e) {
    alert(e.response?.data?.message || 'Erro ao cancelar venda.')
  } finally {
    cancelando.value = null
  }
}

const carregar = async () => {
  const res = await vendaService.listar()
  vendas.value = res.data
}

onMounted(async () => {
  try { await carregar() } finally { carregando.value = false }
})
</script>
