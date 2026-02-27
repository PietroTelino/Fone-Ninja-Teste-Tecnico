<template>
  <div>
    <div class="mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Nova Venda</h2>
      <p class="text-sm text-gray-500 mt-1">Registre saída de estoque e calcule lucro da venda</p>
    </div>

    <div v-if="alerta.mensagem" :class="['flex items-center gap-3 p-4 rounded-lg mb-6 text-sm font-medium', alerta.tipo === 'sucesso' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200']">
      {{ alerta.mensagem }}
    </div>

    <div v-if="resultado" class="card bg-green-50 border border-green-200 mb-6">
      <h3 class="font-semibold text-green-900 mb-3">✅ Venda registrada com sucesso!</h3>
      <div class="grid grid-cols-2 gap-4 text-sm">
        <div class="bg-white rounded-lg p-3 text-center">
          <p class="text-gray-500">Total da Venda</p>
          <p class="text-xl font-bold text-gray-900 mt-1">{{ formatMoeda(resultado.total) }}</p>
        </div>
        <div class="bg-white rounded-lg p-3 text-center">
          <p class="text-gray-500">Lucro</p>
          <p :class="['text-xl font-bold mt-1', resultado.lucro >= 0 ? 'text-green-600' : 'text-red-600']">
            {{ formatMoeda(resultado.lucro) }}
          </p>
        </div>
      </div>
      <button @click="resultado = null" class="btn-secondary mt-3 text-sm">Fechar</button>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
      <div class="xl:col-span-2 space-y-6">
        <div class="card">
          <h3 class="font-semibold text-gray-900 mb-4">Dados da Venda</h3>
          <div>
            <label class="label">Cliente *</label>
            <input v-model="form.cliente" type="text" class="input" placeholder="Nome do cliente" />
            <p v-if="erros.cliente" class="text-xs text-red-500 mt-1">{{ erros.cliente[0] }}</p>
          </div>
        </div>

        <div class="card">
          <h3 class="font-semibold text-gray-900 mb-4">Produtos da Venda</h3>

          <div v-if="form.produtos.length === 0" class="text-center py-6 text-gray-400 border-2 border-dashed border-gray-200 rounded-lg">
            Adicione produtos abaixo
          </div>

          <div v-for="(item, idx) in form.produtos" :key="idx" class="mb-3 p-3 bg-gray-50 rounded-lg">
            <div class="flex gap-3 items-end">
              <div class="flex-1">
                <label class="label">Produto</label>
                <select v-model="item.id" @change="atualizarPreco(item)" class="input">
                  <option value="">Selecione...</option>
                  <option v-for="p in produtos" :key="p.id" :value="p.id" :disabled="p.estoque === 0">
                    {{ p.nome }} {{ p.estoque === 0 ? '(sem estoque)' : '(estoque: ' + p.estoque + ')' }}
                  </option>
                </select>
              </div>
              <div class="w-28">
                <label class="label">Quantidade</label>
                <input v-model="item.quantidade" type="number" min="1" class="input" placeholder="0" />
              </div>
              <div class="w-36">
                <label class="label">Preço Unit. (R$)</label>
                <input v-model="item.preco_unitario" type="number" step="0.01" min="0.01" class="input" />
              </div>
              <button @click="removerItem(idx)" class="btn-danger px-3 py-2">✕</button>
            </div>

            <div v-if="item.id && item.quantidade && item.preco_unitario" class="mt-2 flex gap-4 text-xs text-gray-500">
              <span>Subtotal: <strong class="text-gray-700">{{ formatMoeda(item.quantidade * item.preco_unitario) }}</strong></span>
              <span>Lucro estimado: <strong :class="lucroItem(item) >= 0 ? 'text-green-600' : 'text-red-600'">{{ formatMoeda(lucroItem(item)) }}</strong></span>
            </div>
          </div>

          <button @click="adicionarItem" class="btn-secondary w-full mt-2">+ Adicionar Produto</button>
        </div>
      </div>

      <div class="card h-fit sticky top-8">
        <h3 class="font-semibold text-gray-900 mb-4">Resumo da Venda</h3>
        <div class="space-y-3 text-sm">
          <div class="flex justify-between text-gray-600">
            <span>Itens:</span>
            <span class="font-medium">{{ form.produtos.length }}</span>
          </div>
          <div class="flex justify-between text-gray-600">
            <span>Total unidades:</span>
            <span class="font-medium">{{ totalUnidades }}</span>
          </div>
          <div class="flex justify-between text-gray-600">
            <span>Custo total:</span>
            <span class="font-medium">{{ formatMoeda(custoTotal) }}</span>
          </div>
          <div class="border-t border-gray-100 pt-3 flex justify-between text-gray-900 font-bold text-base">
            <span>Total:</span>
            <span class="text-blue-600">{{ formatMoeda(totalVenda) }}</span>
          </div>
          <div class="flex justify-between font-semibold" :class="lucroTotal >= 0 ? 'text-green-600' : 'text-red-600'">
            <span>Lucro estimado:</span>
            <span>{{ formatMoeda(lucroTotal) }}</span>
          </div>
        </div>
        <button @click="registrar" class="btn-primary w-full mt-6" :disabled="loading || form.produtos.length === 0 || !form.cliente">
          <span v-if="loading">Registrando...</span>
          <span v-else>Registrar Venda</span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { produtoService, vendaService } from '../services/api.js'

const produtos = ref([])
const loading = ref(false)
const erros = ref({})
const alerta = ref({ mensagem: '', tipo: '' })
const resultado = ref(null)
const form = ref({ cliente: '', produtos: [] })

const formatMoeda = (v) => Number(v).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })

const getProduto = (id) => produtos.value.find(p => p.id == id)

const lucroItem = (item) => {
  const prod = getProduto(item.id)
  if (!prod) return 0
  return (item.preco_unitario - prod.custo_medio) * item.quantidade
}

const totalVenda = computed(() =>
  form.value.produtos.reduce((acc, i) => acc + (i.quantidade * i.preco_unitario || 0), 0)
)
const custoTotal = computed(() =>
  form.value.produtos.reduce((acc, i) => {
    const p = getProduto(i.id)
    return acc + (p ? p.custo_medio * i.quantidade : 0)
  }, 0)
)
const lucroTotal = computed(() => totalVenda.value - custoTotal.value)
const totalUnidades = computed(() =>
  form.value.produtos.reduce((acc, i) => acc + (Number(i.quantidade) || 0), 0)
)

const adicionarItem = () => form.value.produtos.push({ id: '', quantidade: 1, preco_unitario: '' })
const removerItem = (idx) => form.value.produtos.splice(idx, 1)

const atualizarPreco = (item) => {
  const prod = getProduto(item.id)
  if (prod) item.preco_unitario = prod.preco_venda
}

const mostrarAlerta = (mensagem, tipo) => {
  alerta.value = { mensagem, tipo }
  setTimeout(() => { alerta.value = { mensagem: '', tipo: '' } }, 6000)
}

const registrar = async () => {
  erros.value = {}
  loading.value = true
  resultado.value = null
  try {
    const res = await vendaService.criar(form.value)
    resultado.value = { total: res.data.total, lucro: res.data.lucro }
    form.value = { cliente: '', produtos: [] }
    await carregarProdutos()
  } catch (e) {
    if (e.response?.data?.errors) {
      erros.value = e.response.data.errors
      mostrarAlerta('Verifique os campos e tente novamente.', 'erro')
    } else {
      mostrarAlerta(e.response?.data?.message || 'Erro ao registrar venda.', 'erro')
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
