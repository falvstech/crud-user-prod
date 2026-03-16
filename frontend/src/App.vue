<template>
  <v-app>
    <v-app-bar color="primary" dark>
      <v-app-bar-title>Painel Administrativo</v-app-bar-title>
      <v-spacer />
      <v-btn v-if="estaAutenticado" variant="text" @click="sair">Sair</v-btn>
    </v-app-bar>

    <v-navigation-drawer v-if="estaAutenticado" permanent>
      <v-list nav>
        <v-list-item prepend-icon="mdi-view-dashboard" title="Dashboard" to="/dashboard" />
        <v-list-item prepend-icon="mdi-account-group" title="Clientes" to="/usuarios" />
      </v-list>
    </v-navigation-drawer>

    <v-main>
      <v-container>
        <router-view />
      </v-container>
    </v-main>
  </v-app>
</template>

<script>
import api from './services/api'

export default {
  data() {
    return {
      estaAutenticado: !!localStorage.getItem('token'),
    }
  },
  watch: {
    '$route'() {
      this.estaAutenticado = !!localStorage.getItem('token')
    },
  },
  methods: {
    async sair() {
      try {
        await api.logout()
      } catch (e) {}
      localStorage.removeItem('token')
      this.estaAutenticado = false
      this.$router.push('/login')
    },
  },
}
</script>
