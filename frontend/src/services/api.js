import axios from 'axios'

const http = axios.create({
  baseURL: '/api',
})

http.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

http.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

export default {
  login(dados) {
    return http.post('/login', dados)
  },
  logout() {
    return http.post('/logout')
  },

  dashboard() {
    return http.get('/dashboard')
  },

  listarUsuarios(params) {
    return http.get('/usuarios', { params })
  },
  buscarUsuario(id) {
    return http.get(`/usuarios/${id}`)
  },
  criarUsuario(dados) {
    return http.post('/usuarios', dados)
  },
  atualizarUsuario(id, dados) {
    return http.put(`/usuarios/${id}`, dados)
  },
  excluirUsuario(id) {
    return http.delete(`/usuarios/${id}`)
  },

  listarProdutos(usuarioId, params) {
    return http.get(`/usuarios/${usuarioId}/produtos`, { params })
  },
  buscarProduto(usuarioId, id) {
    return http.get(`/usuarios/${usuarioId}/produtos/${id}`)
  },
  criarProduto(usuarioId, dados) {
    return http.post(`/usuarios/${usuarioId}/produtos`, dados)
  },
  atualizarProduto(usuarioId, id, dados) {
    return http.put(`/usuarios/${usuarioId}/produtos/${id}`, dados)
  },
  excluirProduto(usuarioId, id) {
    return http.delete(`/usuarios/${usuarioId}/produtos/${id}`)
  },
}
