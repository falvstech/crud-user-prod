<template>
  <div>
    <h1 class="text-h4 mb-6">Dashboard</h1>

    <v-row class="mb-6">
      <v-col cols="12" sm="6" md="3">
        <v-card color="blue" variant="tonal">
          <v-card-text class="text-center">
            <div class="text-h3 font-weight-bold">{{ resumo.total_clientes }}</div>
            <div class="text-subtitle-1 mt-1">Total de Clientes</div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" sm="6" md="3">
        <v-card color="green" variant="tonal">
          <v-card-text class="text-center">
            <div class="text-h3 font-weight-bold">{{ resumo.total_produtos }}</div>
            <div class="text-subtitle-1 mt-1">Total de Produtos</div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" sm="6" md="3">
        <v-card color="orange" variant="tonal">
          <v-card-text class="text-center">
            <div class="text-h3 font-weight-bold">{{ formatarMoeda(resumo.ticket_medio) }}</div>
            <div class="text-subtitle-1 mt-1">Ticket Medio</div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" sm="6" md="3">
        <v-card color="purple" variant="tonal">
          <v-card-text class="text-center">
            <div class="text-h3 font-weight-bold">{{ formatarMoeda(resumo.faturamento_total) }}</div>
            <div class="text-subtitle-1 mt-1">Faturamento Total</div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <v-row>
      <v-col cols="12" md="6">
        <v-card>
          <v-card-title>Novos Clientes por Mes</v-card-title>
          <v-card-text>
            <v-table density="compact">
              <thead>
                <tr>
                  <th>Mes</th>
                  <th class="text-right">Clientes</th>
                  <th>Evolucao</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, i) in clientesPorMes" :key="item.mes">
                  <td>{{ formatarMes(item.mes) }}</td>
                  <td class="text-right">{{ item.total }}</td>
                  <td style="width: 50%">
                    <v-progress-linear
                      :model-value="(item.total / maxClientes) * 100"
                      color="blue"
                      height="20"
                      rounded
                    >
                      <template #default>{{ item.total }}</template>
                    </v-progress-linear>
                  </td>
                </tr>
              </tbody>
            </v-table>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6">
        <v-card>
          <v-card-title>Produtos por Faixa de Preco</v-card-title>
          <v-card-text>
            <v-table density="compact">
              <thead>
                <tr>
                  <th>Faixa</th>
                  <th class="text-right">Qtd</th>
                  <th class="text-right">Valor Total</th>
                  <th>Distribuicao</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in produtosPorFaixa" :key="item.faixa">
                  <td>{{ item.faixa }}</td>
                  <td class="text-right">{{ item.quantidade }}</td>
                  <td class="text-right">{{ formatarMoeda(item.valor_total) }}</td>
                  <td style="width: 30%">
                    <v-progress-linear
                      :model-value="(item.quantidade / totalProdutosFaixa) * 100"
                      color="orange"
                      height="20"
                      rounded
                    >
                      <template #default>{{ Math.round((item.quantidade / totalProdutosFaixa) * 100) }}%</template>
                    </v-progress-linear>
                  </td>
                </tr>
              </tbody>
            </v-table>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <v-row class="mt-2">
      <v-col cols="12" md="6">
        <v-card>
          <v-card-title>Top 10 Produtos Mais Vendidos</v-card-title>
          <v-card-text>
            <v-table density="compact">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Produto</th>
                  <th class="text-right">Vendas</th>
                  <th class="text-right">Preco Unit.</th>
                  <th class="text-right">Receita</th>
                  <th>Volume</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, i) in topProdutos" :key="item.nome">
                  <td>{{ i + 1 }}</td>
                  <td>{{ item.nome }}</td>
                  <td class="text-right">{{ item.vezes_vendido }}</td>
                  <td class="text-right">{{ formatarMoeda(item.preco) }}</td>
                  <td class="text-right">{{ formatarMoeda(item.receita_total) }}</td>
                  <td style="width: 25%">
                    <v-progress-linear
                      :model-value="(item.vezes_vendido / maxVendas) * 100"
                      color="green"
                      height="20"
                      rounded
                    >
                      <template #default>{{ item.vezes_vendido }}x</template>
                    </v-progress-linear>
                  </td>
                </tr>
              </tbody>
            </v-table>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" md="6">
        <v-card>
          <v-card-title>Top 10 Clientes por Faturamento</v-card-title>
          <v-card-text>
            <v-table density="compact">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Cliente</th>
                  <th class="text-right">Produtos</th>
                  <th class="text-right">Valor Total</th>
                  <th>Participacao</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, i) in topClientes" :key="item.nome">
                  <td>{{ i + 1 }}</td>
                  <td>{{ item.nome }}</td>
                  <td class="text-right">{{ item.total_produtos }}</td>
                  <td class="text-right">{{ formatarMoeda(item.valor_total) }}</td>
                  <td style="width: 30%">
                    <v-progress-linear
                      :model-value="(item.valor_total / maxFaturamento) * 100"
                      color="purple"
                      height="20"
                      rounded
                    >
                      <template #default>{{ formatarMoeda(item.valor_total) }}</template>
                    </v-progress-linear>
                  </td>
                </tr>
              </tbody>
            </v-table>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  data() {
    return {
      resumo: {},
      clientesPorMes: [],
      produtosPorFaixa: [],
      topClientes: [],
      topProdutos: [],
    }
  },
  computed: {
    maxClientes() {
      return Math.max(...this.clientesPorMes.map(i => i.total), 1)
    },
    totalProdutosFaixa() {
      return this.produtosPorFaixa.reduce((s, i) => s + Number(i.quantidade), 0) || 1
    },
    maxFaturamento() {
      return Math.max(...this.topClientes.map(i => Number(i.valor_total)), 1)
    },
    maxVendas() {
      return Math.max(...this.topProdutos.map(i => Number(i.vezes_vendido)), 1)
    },
  },
  async mounted() {
    const { data } = await api.dashboard()
    this.resumo = data.resumo
    this.clientesPorMes = data.clientes_por_mes
    this.produtosPorFaixa = data.produtos_por_faixa
    this.topClientes = data.top_clientes
    this.topProdutos = data.top_produtos
  },
  methods: {
    formatarMoeda(valor) {
      return Number(valor || 0).toLocaleString('pt-BR', {
        style: 'currency',
        currency: 'BRL',
      })
    },
    formatarMes(mes) {
      const [ano, m] = mes.split('-')
      const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez']
      return `${meses[parseInt(m) - 1]}/${ano}`
    },
  },
}
</script>
