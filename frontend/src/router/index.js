import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/Login.vue'),
  },
  {
    path: '/dashboard',
    name: 'Dashboard',
    component: () => import('../views/Dashboard.vue'),
    meta: { requerAuth: true },
  },
  {
    path: '/usuarios',
    name: 'Usuarios',
    component: () => import('../views/usuarios/UsuariosList.vue'),
    meta: { requerAuth: true },
  },
  {
    path: '/usuarios/novo',
    name: 'NovoUsuario',
    component: () => import('../views/usuarios/UsuarioForm.vue'),
    meta: { requerAuth: true },
  },
  {
    path: '/usuarios/:id/editar',
    name: 'EditarUsuario',
    component: () => import('../views/usuarios/UsuarioForm.vue'),
    meta: { requerAuth: true },
  },
  {
    path: '/usuarios/:usuarioId/produtos',
    name: 'Produtos',
    component: () => import('../views/produtos/ProdutosList.vue'),
    meta: { requerAuth: true },
  },
  {
    path: '/usuarios/:usuarioId/produtos/novo',
    name: 'NovoProduto',
    component: () => import('../views/produtos/ProdutoForm.vue'),
    meta: { requerAuth: true },
  },
  {
    path: '/usuarios/:usuarioId/produtos/:id/editar',
    name: 'EditarProduto',
    component: () => import('../views/produtos/ProdutoForm.vue'),
    meta: { requerAuth: true },
  },
  {
    path: '/',
    redirect: '/dashboard',
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')
  if (to.meta.requerAuth && !token) {
    next('/login')
  } else if (to.path === '/login' && token) {
    next('/dashboard')
  } else {
    next()
  }
})

export default router
