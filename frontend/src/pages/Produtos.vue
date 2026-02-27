<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Produtos</h2>
        <p class="text-sm text-gray-500 mt-1">Gerencie o catálogo de produtos</p>
      </div>
    </div>

    <div v-if="alerta.mensagem" :class="['flex items-center gap-3 p-4 rounded-lg mb-6 text-sm font-medium', alerta.tipo === 'sucesso' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200']">
      <svg v-if="alerta.tipo === 'sucesso'" class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
      <svg v-else class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      {{ alerta.mensagem }}
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
      <div class="card">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Cadastrar Produto</h3>
        <form @submit.prevent="cadastrar" class="space-y-4">
          <div>
            <label class="label">Nome do produto *</label>
            <input v-model="form.nome" type="text" class="input" placeholder="Mínimo 3 caracteres" required />
            <p v-if="erros.nome" class="text-xs text-red-500 mt-1">{{ erros.nome[0] }}</p>
          </div>
          <div>
            <label class="label">Preço de venda (R$) *</label>
            <input v-model="form.preco_venda" type="number" step="0.01" min="0.01" class="input" placeholder="0,00" required />
            <p v-if="erros.preco_venda" class="text-xs text-red-500 mt-1">{{ erros.preco_venda[0] }}</p>
          </div>
          <button type="submit" class="btn-primary w-full" :disabled="loading">
            <span v-if="loading">Salvando...</span>
            <span v-else>Cadastrar Produto</span>
          </button>
        </form>
      </div>

      <div class="xl:col-span-2 card">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-900">Lista de Produtos</h3>
          <span class="text-sm text-gray-500">{{ produtos.length }} produto(s)</span>
        </div>

        <div v-if="carregando" class="text-center py-8 text-gray-400">Carregando...</div>
        <div v-else-if="produtos.length === 0" class="text-center py-8 text-gray-400">
          <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
          <p>Nenhum produto cadastrado</p>
        </div>
        <div v-else class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b border-gray-100">
                <th class="text-left py-3 px-2 text-gray-500 font-medium">Nome</th>
                <th class="text-right py-3 px-2 text-gray-500 font-medium">Custo Médio</th>
                <th class="text-right py-3 px-2 text-gray-500 font-medium">Preço Venda</th>
                <th class="text-right py-3 px-2 text-gray-500 font-medium">Estoque</th>
                <th class="text-right py-3 px-2 text-gray-500 font-medium">Margem</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="p in produtos" :key="p.id" class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                <td class="py-3 px-2 font-medium text-gray-900">{{ p.nome }}</td>
                <td class="py-3 px-2 text-right text-gray-600">{{ formatMoeda(p.custo_medio) }}</td>
                <td class="py-3 px-2 text-right text-gray-600">{{ formatMoeda(p.preco_venda) }}</td>
                <td class="py-3 px-2 text-right">
                  <span :class="p.estoque > 0 ? 'badge-success' : 'badge-danger'">{{ p.estoque }}</span>
                </td>
                <td class="py-3 px-2 text-right">
                  <span :class="calcMargem(p) > 0 ? 'text-green-600' : 'text-gray-400'" class="font-medium">
                    {{ calcMargem(p) }}%
                  </span>
                </td>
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
import { produtoService } from '../services/api.js'

const produtos = ref([])
const loading = ref(false)
const carregando = ref(true)
const erros = ref({})
const alerta = ref({ mensagem: '', tipo: '' })
const form = ref({ nome: '', preco_venda: '' })

const formatMoeda = (v) => Number(v).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })

const calcMargem = (p) => {
  if (!p.custo_medio || p.custo_medio == 0) return 0
  return (((p.preco_venda - p.custo_medio) / p.custo_medio) * 100).toFixed(1)
}

const mostrarAlerta = (mensagem, tipo) => {
  alerta.value = { mensagem, tipo }
  setTimeout(() => { alerta.value = { mensagem: '', tipo: '' } }, 4000)
}

const carregar = async () => {
  try {
    const res = await produtoService.listar()
    produtos.value = res.data
  } catch {
    mostrarAlerta('Erro ao carregar produtos.', 'erro')
  } finally {
    carregando.value = false
  }
}

const cadastrar = async () => {
  erros.value = {}
  loading.value = true
  try {
    await produtoService.criar(form.value)
    form.value = { nome: '', preco_venda: '' }
    mostrarAlerta('Produto cadastrado com sucesso!', 'sucesso')
    await carregar()
  } catch (e) {
    if (e.response?.data?.errors) {
      erros.value = e.response.data.errors
    } else {
      mostrarAlerta('Erro ao cadastrar produto.', 'erro')
    }
  } finally {
    loading.value = false
  }
}

onMounted(carregar)
</script>
