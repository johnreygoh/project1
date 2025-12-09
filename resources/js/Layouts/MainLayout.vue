<script setup>
import { Link } from "@inertiajs/vue3";
</script>

<template>
  <div class="min-h-screen bg-gray-100 font-sans">
    <nav class="bg-indigo-600 text-white p-4">
      <div class="max-w-4xl mx-auto flex justify-between items-center">
        <div class="font-bold text-xl">MyProject</div>
        <div class="space-x-4">
          <Link href="/home" class="hover:text-indigo-200">Home</Link> &nbsp;
          <Link href="/content" class="hover:text-indigo-200">Content</Link>
          &nbsp;
          <Link href="/services" class="hover:text-indigo-200">Services</Link>
          &nbsp;
          <Link href="/contactus" class="hover:text-indigo-200"
            >Contact Us</Link
          >
          &nbsp;
          <Link href="/about" class="hover:text-indigo-200">About</Link>
        </div>
      </div>
    </nav>
    <main class="max-w-4xl mx-auto mt-6 p-6 bg-white shadow rounded">
      <slot />
    </main>
  </div>
</template>