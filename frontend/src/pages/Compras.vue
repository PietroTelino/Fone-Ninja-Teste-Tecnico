<template>
  <div>
    <div class="mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Nova Compra</h2>
      <p class="text-sm text-gray-500 mt-1">Registre entrada de estoque e atualize custo médio</p>
    </div>

    <div v-if="alerta.mensagem" :class="['flex items-center gap-3 p-4 rounded-lg mb-6 text-sm font-medium', alerta.tipo === 'sucesso' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200']">
      {{ alerta.mensagem }}
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
      <div class="xl:col-span-2 space-y-6">
        <div class="card">
          <h3 class="font-semibold text-gray-900 mb-4">Dados da Compra</h3>
          <div>
            <label class="label">Fornecedor *</label>
            <input v-model="form.fornecedor" type="text" class="input" placeholder="Nome do fornecedor" />
            <p v-if="erros.fornecedor" class="text-xs text-red-500 mt-1">{{ erros.fornecedor[0] }}</p>
          </div>
        </div>

        <div class="card">
          <h3 class="font-semibold text-gray-900 mb-4">Produtos da Compra</h3>

          <div v-if="form.produtos.length === 0" class="text-center py-6 text-gray-400 border-2 border-dashed border-gray-200 rounded-lg">
            Adicione produtos abaixo
          </div>

          <div v-for="(item, idx) in form.produtos" :key="idx" class="flex gap-3 items-end mb-3 p-3 bg-gray-50 rounded-lg">
            <div class="flex-1">
              <label class="label">Produto</label>
              <select v-model="item.id" class="input">
                <option value="">Selecione...</option>
                <option v-for="p in produtos" :key="p.id" :value="p.id">{{ p.nome }} (estoque: {{ p.estoque }})</option>
              </select>
            </div>
            <div class="w-28">
              <label class="label">Quantidade</label>
              <input v-model="item.quantidade" type="number" min="1" class="input" placeholder="0" />
            </div>
            <div class="w-36">
              <label class="label">Preço Unit. (R$)</label>
              <input v-model="item.preco_unitario" type="number" step="0.01" min="0.01" class="input" placeholder="0,00" />
            </div>
            <button @click="removerItem(idx)" class="btn-danger mb-0 px-3 py-2">✕</button>
          </div>

          <button @click="adicionarItem" class="btn-secondary w-full mt-2">+ Adicionar Produto</button>
        </div>
      </div>

      <div class="card h-fit sticky top-8">
        <h3 class="font-semibold text-gray-900 mb-4">Resumo</h3>
        <div class="space-y-3 text-sm">
          <div class="flex justify-between text-gray-600">
            <span>Itens:</span>
            <span class="font-medium">{{ form.produtos.length }}</span>
          </div>
          <div class="flex justify-between text-gray-600">
            <span>Total unidades:</span>
            <span class="font-medium">{{ totalUnidades }}</span>
          </div>
          <div class="border-t border-gray-100 pt-3 flex justify-between text-gray-900 font-bold text-base">
            <span>Total:</span>
            <span class="text-blue-600">{{ formatMoeda(totalCompra) }}</span>
          </div>
        </div>
        <button @click="registrar" class="btn-primary w-full mt-6" :disabled="loading || form.produtos.length === 0 || !form.fornecedor">
          <span v-if="loading">Registrando...</span>
          <span v-else>Registrar Compra</span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { produtoService, compraService } from '../services/api.js'

const produtos = ref([])
const loading = ref(false)
const erros = ref({})
const alerta = ref({ mensagem: '', tipo: '' })
const form = ref({ fornecedor: '', produtos: [] })

const formatMoeda = (v) => Number(v).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })

const totalCompra = computed(() =>
  form.value.produtos.reduce((acc, i) => acc + (i.quantidade * i.preco_unitario || 0), 0)
)
const totalUnidades = computed(() =>
  form.value.produtos.reduce((acc, i) => acc + (Number(i.quantidade) || 0), 0)
)

const adicionarItem = () => form.value.produtos.push({ id: '', quantidade: 1, preco_unitario: '' })
const removerItem = (idx) => form.value.produtos.splice(idx, 1)

const mostrarAlerta = (mensagem, tipo) => {
  alerta.value = { mensagem, tipo }
  setTimeout(() => { alerta.value = { mensagem: '', tipo: '' } }, 5000)
}

const registrar = async () => {
  erros.value = {}
  loading.value = true
  try {
    await compraService.criar(form.value)
    form.value = { fornecedor: '', produtos: [] }
    mostrarAlerta('Compra registrada com sucesso! Estoque e custo médio atualizados.', 'sucesso')
    await carregarProdutos()
  } catch (e) {
    if (e.response?.data?.errors) {
      erros.value = e.response.data.errors
      mostrarAlerta('Verifique os campos e tente novamente.', 'erro')
    } else {
      mostrarAlerta(e.response?.data?.message || 'Erro ao registrar compra.', 'erro')
    }
  } finally {
    loading.value = false
  }
}

const carregarProdutos = async () => {
  const res = await produtoService.listar()
  produtos.value = res.data
}

onMounted(carregarProdutos)
</script>
