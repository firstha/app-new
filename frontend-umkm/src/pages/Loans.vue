<template>
<div>
    <h2>Pinjaman</h2>

    <input v-model="amount" placeholder="Jumlah">
    <input v-model="tenor" placeholder="Tenor (bulan)">
    <input v-model="purpose" placeholder="Tujuan">

    <button @click="createLoan">Ajukan</button>

    <hr>

    <div v-for="loan in loans" :key="loan.id">
        <p>{{ loan.amount }} - {{ loan.status }} - {{ loan.payment_status }}</p>

        <button 
            v-if="loan.status === 'approved' && loan.payment_status !== 'paid'"
            @click="payLoan(loan.id)">
            Bayar
        </button>
    </div>
</div>
</template>

<script>
import api from '../services/api'

export default {
    data() {
        return {
            loans: [],
            amount: '',
            tenor: '',
            purpose: ''
        }
    },
    mounted() {
        this.getLoans();
    },
    methods: {
        async getLoans() {
            const res = await api.get('/my-loans');
            this.loans = res.data;
        },
        async createLoan() {
            await api.post('/loans', {
                amount: this.amount,
                tenor: this.tenor,
                purpose: this.purpose
            });
            this.getLoans();
        },
        async payLoan(id) {
            const res = await api.post(`/pay/${id}`);
            
            window.snap.pay(res.data.snap_token);
        }
    }
}
</script>