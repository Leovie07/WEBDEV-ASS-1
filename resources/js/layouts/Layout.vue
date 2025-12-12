<template>
    <div>
        <Navbar />

        <main class="container pt-4">
            <slot />
        </main>
    </div>
</template>

<script lang="ts" setup>
import Navbar from '../components/Navbar.vue'
</script>

<style>

</style>