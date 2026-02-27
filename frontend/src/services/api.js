import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
})

export const produtoService = {
  listar: () => api.get('/api/produtos'),
  criar: (data) => api.post('/api/produtos', data),
}

export const compraService = {
  listar: () => api.get('/api/compras'),
  criar: (data) => api.post('/api/compras', data),
}

export const vendaService = {
  listar: () => api.get('/api/vendas'),
  criar: (data) => api.post('/api/vendas', data),
  cancelar: (id) => api.post('/api/vendas/' + id + '/cancelar'),
}

export default api
