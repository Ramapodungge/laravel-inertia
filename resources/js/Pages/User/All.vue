<script setup>
import { Head, router } from '@inertiajs/vue3';
defineProps({
    users: Object
})

function getAddRoute() {
    router.get('/user/add')
}


</script>
<template>

    <Head>
        <title>User List</title>
        <meta name="description" content="ini adalah projek inertia">

    </Head>
    <section class="container-fluid">
        <h1>User Data</h1>
        <div>
            <button @click="getAddRoute()" href="/user/add" class="btn btn-primary btn-sm mb-2">Tambah User</button>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Avatar</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Tgl Buat</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(user, index) in users" :key="index">
                        <td>{{ index + 1 }}</td>
                        <td><img :src="`/storage/app/public/${ user.avatar }`" :alt="`${ user.avatar }`" height="40" width="40"></td>
                        <!-- <td>{{ user.avatar }}</td> -->
                        <td>{{ user.name }}</td>
                        <td>{{ user.email }}</td>
                        <td>{{ user.created_at }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>