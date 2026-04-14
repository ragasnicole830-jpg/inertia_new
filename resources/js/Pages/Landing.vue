<template>
  <div class="min-h-screen bg-gray-100">
    <div class="text-center py-20">
      <h1 class="text-5xl font-bold text-green-600">Personal Finance Tracker</h1>
      <p class="text-xl mt-4 text-gray-600">Track Your Expenses, Save More!</p>
      
      <div class="mt-8 space-x-4">
        <Link 
          :href="route('register')" 
          class="bg-green-600 text-white px-6 py-3 rounded-lg text-lg hover:bg-green-700"
        >
          Sign Up Now!
        </Link>
        <Link 
          :href="route('login')" 
          class="bg-gray-600 text-white px-6 py-3 rounded-lg text-lg hover:bg-gray-700"
        >
          Log In
        </Link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>