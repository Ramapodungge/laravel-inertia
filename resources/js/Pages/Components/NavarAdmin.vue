<script setup>
import { Link } from '@inertiajs/vue3';
</script>
<template>
    <div class="navbar">
        <h3>Ini Logo</h3>
        <ul class="">
            <li><Link href="/">Home</Link></li>
            <li><Link href="/user">User</Link></li>
            <li><Link href="/user">About</Link></li>
        </ul>
    </div>
        <article>
            <slot />
        </article>
</template>

<style scoped>
.navbar {
    display: flex;
    justify-content:space-around;
    background-color:darkmagenta;
    color: white;
    padding: 3px
}

.navbar ul{
    display: flex;
    gap: 10px;
    list-style-type: none;
    align-items: center;
    margin-top:10px;

}

.navbar li a{
    text-decoration: none;
    color:white
}

</style>