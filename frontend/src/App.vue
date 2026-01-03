<template>
  <div class="min-h-screen bg-zinc-950 text-zinc-50">
    <!-- Global background (same vibe as Login) -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
      <div
        class="absolute -top-32 left-1/2 h-[520px] w-[520px] -translate-x-1/2 rounded-full bg-indigo-500/15 blur-3xl"
      ></div>
      <div
        class="absolute bottom-0 left-0 h-[420px] w-[420px] rounded-full bg-sky-500/10 blur-3xl"
      ></div>
      <div
        class="absolute inset-0 bg-[radial-gradient(circle_at_1px_1px,rgba(255,255,255,0.06)_1px,transparent_0)] [background-size:24px_24px] opacity-20"
      ></div>
    </div>

    <!-- Navbar only when not on login -->
    <Navbar v-if="showNavbar" class="relative z-10" />

    <!-- Page -->
    <main class="relative z-10">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import { computed } from "vue";
import { useRoute } from "vue-router";
import Navbar from "./components/Navbar.vue";

const route = useRoute();
const showNavbar = computed(() => route.name !== "login");
</script>
