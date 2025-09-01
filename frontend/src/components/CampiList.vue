<template>
  <div>
    <h2>Campi disponibili</h2>
    <ul>
      <li v-for="campo in campi" :key="campo.id">
        <router-link :to="`/campo/${campo.id}`">
          {{ campo.nome }}
        </router-link>
      </li>
    </ul>
    <p v-if="errore" style="color: red;">Errore nel caricamento dei campi.</p>
  </div>
</template>

  
  <script>
  import axios from 'axios'
  
  export default {
    name: 'CampiList',
    data() {
      return {
        campi: [],
        loading: true,
        error: null
      }
    },
    mounted() {
      axios.get('/api/campi')
        .then(response => {
          this.campi = response.data.campi
        })
        .catch(err => {
          this.error = 'Errore nel caricamento dei campi.'
          console.error(err)
        })
        .finally(() => {
          this.loading = false
        })
    }
  }
  </script>
  
  <style scoped>
  .campi-container {
    margin-top: 2rem;
    text-align: center;
  }
  
  .errore {
    color: red;
    font-weight: bold;
  }
  
  .campo {
    margin: 0.5rem 0;
    font-size: 1.2rem;
  }
  </style>
  