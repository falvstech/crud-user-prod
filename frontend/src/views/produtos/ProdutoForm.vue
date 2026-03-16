<template>
  <div>
    <v-btn variant="text" :to="`/usuarios/${usuarioId}/produtos`" class="mb-2">Voltar para Produtos</v-btn>
    <h1 class="text-h4 mb-4">{{ editando ? 'Editar Produto' : 'Novo Produto' }}</h1>

    <v-alert v-if="erroGeral" type="error" class="mb-4">{{ erroGeral }}</v-alert>

    <v-form @submit.prevent="salvar">
      <v-text-field
        v-model="formulario.nome"
        label="Nome"
        variant="outlined"
        :error-messages="erros.nome"
        class="mb-3"
      />
      <v-text-field
        v-model="formulario.preco"
        label="Preco"
        type="number"
        step="0.01"
        min="0.01"
        variant="outlined"
        :error-messages="erros.preco"
        class="mb-3"
      />
      <v-textarea
        v-model="formulario.descricao"
        label="Descricao"
        variant="outlined"
        :error-messages="erros.descricao"
        rows="3"
        class="mb-3"
      />

      <div class="d-flex gap-2">
        <v-btn type="submit" color="primary" :loading="carregando">Salvar</v-btn>
        <v-btn :to="`/usuarios/${usuarioId}/produtos`" variant="outlined">Cancelar</v-btn>
      </div>
    </v-form>
  </div>
</template>

<script>
import api from '../../services/api'

export default {
  data() {
    return {
      formulario: { nome: '', preco: '', descricao: '' },
      erros: {},
      erroGeral: '',
      carregando: false,
      editando: false,
    }
  },
  computed: {
    usuarioId() {
      return this.$route.params.usuarioId
    },
  },
  async mounted() {
    if (this.$route.params.id) {
      this.editando = true
      const { data } = await api.buscarProduto(this.usuarioId, this.$route.params.id)
      this.formulario = {
        nome: data.nome,
        preco: data.preco,
        descricao: data.descricao || '',
      }
    }
  },
  methods: {
    async salvar() {
      this.erros = {}
      this.erroGeral = ''
      this.carregando = true
      try {
        if (this.editando) {
          await api.atualizarProduto(this.usuarioId, this.$route.params.id, this.formulario)
        } else {
          await api.criarProduto(this.usuarioId, this.formulario)
        }
        this.$router.push(`/usuarios/${this.usuarioId}/produtos`)
      } catch (e) {
        if (e.response?.status === 422) {
          this.erros = e.response.data.errors || {}
        } else {
          this.erroGeral = 'Erro ao salvar produto.'
        }
      } finally {
        this.carregando = false
      }
    },
  },
}
</script>
