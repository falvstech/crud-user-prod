<template>
  <v-row justify="center" class="mt-16">
    <v-col cols="12" sm="8" md="4">
      <v-card>
        <v-card-title class="text-h5 text-center pa-6">Painel Administrativo</v-card-title>
        <v-card-text>
          <v-alert v-if="erro" type="error" class="mb-4">{{ erro }}</v-alert>
          <v-form @submit.prevent="entrar">
            <v-text-field
              v-model="formulario.email"
              label="Email"
              type="email"
              variant="outlined"
              class="mb-3"
            />
            <v-text-field
              v-model="formulario.senha"
              label="Senha"
              type="password"
              variant="outlined"
              class="mb-3"
            />
            <v-btn type="submit" color="primary" block size="large" :loading="carregando">
              Entrar
            </v-btn>
          </v-form>
        </v-card-text>
      </v-card>
    </v-col>
  </v-row>
</template>

<script>
import api from '../services/api'

export default {
  data() {
    return {
      formulario: { email: '', senha: '' },
      erro: '',
      carregando: false,
    }
  },
  methods: {
    async entrar() {
      this.erro = ''
      this.carregando = true
      try {
        const { data } = await api.login(this.formulario)
        localStorage.setItem('token', data.token)
        this.$router.push('/dashboard')
      } catch (e) {
        this.erro = e.response?.data?.message || 'Erro ao fazer login.'
      } finally {
        this.carregando = false
      }
    },
  },
}
</script>
