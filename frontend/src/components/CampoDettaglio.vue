<template>
    <div>
      <h2>Dettaglio campo</h2>
      <p>Hai selezionato il campo con ID: {{ id }}</p>
  
      <label for="data">Scegli una data:</label>
      <input type="date" v-model="dataSelezionata" @change="caricaOrariDisponibili" />
  
      <div v-if="orari.length > 0">
        <h3>Orari disponibili per {{ dataSelezionata }}</h3>
        <ul>
          <li v-for="orario in orari" :key="orario">
            <button @click="prenota(orario)">
              {{ orario }}
            </button>
          </li>
        </ul>
      </div>
  
      <p v-if="messaggio">{{ messaggio }}</p>
    </div>
  </template>
  
  <script>
  export default {
    props: ['id'],
    data() {
      return {
        dataSelezionata: '',
        orari: [],
        messaggio: ''
      }
    },
    methods: {
      caricaOrariDisponibili() {
        // Per ora orari statici: dalle 9 alle 12
        this.orari = ['09:00', '10:00', '11:00', '12:00' , '13:00', '14:00', '15:00', '16:00' , '17:00', '18:00', '19:00', '20:00']
        this.messaggio = ''
      },
      prenota(orario) {
        this.messaggio = `Prenotazione per il campo ${this.id} alle ${orario} del ${this.dataSelezionata}`
      }
    }
  }
  </script>
  