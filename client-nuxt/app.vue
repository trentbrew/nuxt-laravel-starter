<script setup lang="ts">
  const config = useRuntimeConfig();

  const { data, pending, error } = await useFetch(
    `${config.public.apiBase}/hello`,
  );
</script>

<template>
  <div class="container">
    <h1>Nuxt + Laravel Integration</h1>

    <div v-if="pending" class="loading">Loading...</div>

    <div v-else-if="error" class="error">Error: {{ error.message }}</div>

    <div v-else-if="data" class="success">
      <h2>Successfully connected to Laravel API!</h2>
      <pre>{{ data }}</pre>
    </div>
  </div>
</template>

<style scoped>
  .container {
    max-width: 800px;
    margin: 2rem auto;
    padding: 2rem;
    font-family:
      system-ui,
      -apple-system,
      sans-serif;
  }

  h1 {
    color: #2c3e50;
    margin-bottom: 2rem;
  }

  .loading,
  .error,
  .success {
    padding: 1rem;
    border-radius: 8px;
    margin-top: 1rem;
  }

  .loading {
    background: #e3f2fd;
    color: #1976d2;
  }

  .error {
    background: #ffebee;
    color: #c62828;
  }

  .success {
    background: #e8f5e9;
    color: #2e7d32;
  }

  pre {
    background: #f5f5f5;
    padding: 1rem;
    border-radius: 4px;
    overflow-x: auto;
  }
</style>
