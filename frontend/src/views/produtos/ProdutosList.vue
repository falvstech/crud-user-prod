<template>
  <div>
    <div class="d-flex justify-space-between align-center mb-4">
      <div>
        <v-btn variant="text" to="/usuarios" class="mb-2">Voltar para Usuarios</v-btn>
        <h1 class="text-h4">Produtos de {{ nomeUsuario }}</h1>
      </div>
      <v-btn color="primary" :to="`/usuarios/${usuarioId}/produtos/novo`">Novo Produto</v-btn>
    </div>

    <v-table>
      <thead>
        <tr>
          <th>Nome</th>
          <th>Preco</th>
          <th>Descricao</th>
          <th>Acoes</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="produto in produtos" :key="produto.id">
          <td>{{ produto.nome }}</td>
          <td>R$ {{ Number(produto.preco).toFixed(2).replace('.', ',') }}</td>
          <td>{{ produto.descricao || '-' }}</td>
          <td>
            <v-btn size="small" icon="mdi-pencil" color="warning" variant="text"
              :to="`/usuarios/${usuarioId}/produtos/${produto.id}/editar`" />
            <v-btn size="small" icon="mdi-delete" color="error" variant="text"
              @click="confirmarExclusao(produto)" />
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
          Deseja excluir o produto <strong>{{ produtoSelecionado?.nome }}</strong>?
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
      produtos: [],
      nomeUsuario: '',
      pagina: 1,
      totalPaginas: 1,
      dialogoExclusao: false,
      produtoSelecionado: null,
    }
  },
  computed: {
    usuarioId() {
      return this.$route.params.usuarioId
    },
  },
  async mounted() {
    const { data: usuario } = await api.buscarUsuario(this.usuarioId)
    this.nomeUsuario = usuario.nome
    this.carregar()
  },
  methods: {
    async carregar() {
      const { data } = await api.listarProdutos(this.usuarioId, { page: this.pagina })
      this.produtos = data.data
      this.totalPaginas = data.last_page
    },
    confirmarExclusao(produto) {
      this.produtoSelecionado = produto
      this.dialogoExclusao = true
    },
    async excluir() {
      await api.excluirProduto(this.usuarioId, this.produtoSelecionado.id)
      this.dialogoExclusao = false
      this.carregar()
    },
  },
}
</script>
