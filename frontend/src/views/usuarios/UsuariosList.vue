<template>
  <div>
    <div class="d-flex justify-space-between align-center mb-4">
      <h1 class="text-h4">Usuarios</h1>
      <v-btn color="primary" to="/usuarios/novo">Novo Usuario</v-btn>
    </div>

    <v-text-field
      v-model="busca"
      label="Buscar por nome, email ou CPF"
      prepend-inner-icon="mdi-magnify"
      variant="outlined"
      clearable
      class="mb-4"
      @update:model-value="buscar"
    />

    <v-table>
      <thead>
        <tr>
          <th>Nome</th>
          <th>Email</th>
          <th>CPF</th>
          <th>Acoes</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="usuario in usuarios" :key="usuario.id">
          <td>{{ usuario.nome }}</td>
          <td>{{ usuario.email }}</td>
          <td>{{ usuario.cpf }}</td>
          <td>
            <v-btn size="small" icon="mdi-package-variant" color="info" variant="text"
              :to="`/usuarios/${usuario.id}/produtos`" title="Produtos" />
            <v-btn size="small" icon="mdi-pencil" color="warning" variant="text"
              :to="`/usuarios/${usuario.id}/editar`" />
            <v-btn size="small" icon="mdi-delete" color="error" variant="text"
              @click="confirmarExclusao(usuario)" />
          </td>
        </tr>
      </tbody>
    </v-table>

    <div class="d-flex justify-center mt-4">
      <v-pagination
        v-model="pagina"
        :length="totalPaginas"
        @update:model-value="carregar"
      />
    </div>

    <v-dialog v-model="dialogoExclusao" max-width="400">
      <v-card>
        <v-card-title>Confirmar exclusao</v-card-title>
        <v-card-text>
          Deseja excluir o usuario <strong>{{ usuarioSelecionado?.nome }}</strong>?
        </v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn @click="dialogoExclusao = false">Cancelar</v-btn>
          <v-btn color="error" @click="excluir">Excluir</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<script>
import api from '../../services/api'

export default {
  data() {
    return {
      usuarios: [],
      busca: '',
      pagina: 1,
      totalPaginas: 1,
      dialogoExclusao: false,
      usuarioSelecionado: null,
      temporizador: null,
    }
  },
  mounted() {
    this.carregar()
  },
  methods: {
    async carregar() {
      const { data } = await api.listarUsuarios({
        page: this.pagina,
        search: this.busca || undefined,
      })
      this.usuarios = data.data
      this.totalPaginas = data.last_page
    },
    buscar() {
      clearTimeout(this.temporizador)
      this.temporizador = setTimeout(() => {
        this.pagina = 1
        this.carregar()
      }, 300)
    },
    confirmarExclusao(usuario) {
      this.usuarioSelecionado = usuario
      this.dialogoExclusao = true
    },
    async excluir() {
      await api.excluirUsuario(this.usuarioSelecionado.id)
      this.dialogoExclusao = false
      this.carregar()
    },
  },
}
</script>
