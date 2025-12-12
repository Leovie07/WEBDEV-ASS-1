<template>
  <Layout>
    <div class="text-center">
      <h2>Welcome this is the Homepage</h2>
      <p>This is your home page. Customize this however you want!</p>
      <a href="/products" class="btn btn-color">Browse Products</a>
    </div>
  </Layout>
</template>

<script lang="ts" setup>
import Layout from '../layouts/Layout.vue'
</script>

<style>
.btn-color {
    background-color: rgb(175, 133, 77);
    color: white;
}
</style>