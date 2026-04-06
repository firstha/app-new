<template>
<div>
    <h2>Register</h2>
    <input v-model="name" placeholder="Nama">
    <input v-model="email" placeholder="Email">
    <input v-model="password" type="password">
    <button @click="register">Daftar</button>
</div>
</template>

<script>
import api from '../services/api'
export default {
    data() {
        return {
            name: '',
            email: '',
            password: ''
        }
    },
    methods: {
        async register() {
            await api.post('/register', {
                name: this.name,
                email: this.email,
                password: this.password
            });

            this.$router.push('/');
        }
    }
}
</script>