<script setup>
import { Head, useForm } from '@inertiajs/vue3'
defineProps({ errors: Object })

const form = useForm({
    fullname: null,
    email: null,
    password: null,
    avatar: null,
})

</script>

<template>

    <Head>
        <title>Tambah User</title>
    </Head>
    <section class="container-fluid">
        <h2>Tambah User</h2>
        <div class="col-12 col-lg-6">
            <form @submit.prevent="form.post('/user')">
                <div class="mb-3">
                    <label for="full_name">Full name:</label>
                    <input id="full_name" v-model="form.fullname" class="form-control" />
                    <div v-if="errors.fullname" class="text-danger">{{ errors.fullname }}</div>
                </div>
                <div class="mb-3">
                    <label for="email">Email:</label>
                    <input id="email" v-model="form.email" class="form-control" />
                    <div v-if="errors.email" class="text-danger">{{ errors.email }}</div>
                </div>
                <div class="mb-3">
                    <label for="password">password:</label>
                    <input type="password" id="password" v-model="form.password" class="form-control" />
                    <div v-if="errors.password" class="text-danger">{{ errors.password }}</div>
                </div>
                <div class="mb-3">
                    <input type="file" @input="form.avatar = $event.target.files[0]" class="form-control" />
                    <progress v-if="form.progress" :value="form.progress.percentage" max="100">
                        {{ form.progress.percentage }}%
                    </progress>
                    <div v-if="errors.avatar" class="text-danger">{{ errors.avatar }}</div>
                </div>
                <button type="submit">Submit</button>
            </form>
        </div>
    </section>
</template>