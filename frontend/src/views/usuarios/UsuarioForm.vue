<template>
  <div>
    <h1 class="text-h4 mb-4">{{ editando ? 'Editar Usuario' : 'Novo Usuario' }}</h1>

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
        v-model="formulario.cpf"
        label="CPF"
        variant="outlined"
        placeholder="000.000.000-00"
        :error-messages="erros.cpf"
        class="mb-3"
      />
      <v-text-field
        v-model="formulario.email"
        label="Email"
        type="email"
        variant="outlined"
        :error-messages="erros.email"
        class="mb-3"
      />
      <v-text-field
        v-model="formulario.senha"
        label="Senha"
        type="password"
        variant="outlined"
        :error-messages="erros.senha"
        :hint="editando ? 'Deixe em branco para manter a senha atual' : ''"
        class="mb-3"
      />

      <div class="d-flex gap-2">
        <v-btn type="submit" color="primary" :loading="carregando">Salvar</v-btn>
        <v-btn to="/usuarios" variant="outlined">Cancelar</v-btn>
      </div>
    </v-form>
  </div>
</template>

<script>
import api from '../../services/api'

export default {
  data() {
    return {
      formulario: { nome: '', cpf: '', email: '', senha: '' },
      erros: {},
      erroGeral: '',
      carregando: false,
      editando: false,
    }
  },
  async mounted() {
    if (this.$route.params.id) {
      this.editando = true
      const { data } = await api.buscarUsuario(this.$route.params.id)
      this.formulario = {
        nome: data.nome,
        cpf: data.cpf,
        email: data.email,
        senha: '',
      }
    }
  },
  methods: {
    async salvar() {
      this.erros = {}
      this.erroGeral = ''
      this.carregando = true
      try {
        const dados = { ...this.formulario }
        if (this.editando && !dados.senha) {
          delete dados.senha
        }

        if (this.editando) {
          await api.atualizarUsuario(this.$route.params.id, dados)
        } else {
          await api.criarUsuario(dados)
        }
        this.$router.push('/usuarios')
      } catch (e) {
        if (e.response?.status === 422) {
          this.erros = e.response.data.errors || {}
        } else {
          this.erroGeral = 'Erro ao salvar usuario.'
        }
      } finally {
        this.carregando = false
      }
    },
  },
}
</script>
