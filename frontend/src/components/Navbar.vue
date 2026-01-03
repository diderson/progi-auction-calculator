<template>
  <header
    class="sticky top-0 z-50 border-b border-white/10 bg-zinc-950/60 backdrop-blur"
  >
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
      <!-- Brand -->
      <RouterLink to="/quotes" class="flex items-center gap-3">
        <div
          class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 text-zinc-50 ring-1 ring-white/10"
        >
          <span class="text-sm font-semibold">A</span>
        </div>
        <div class="leading-tight">
          <div class="text-base font-semibold tracking-tight text-zinc-50">
            Auction Calculator
          </div>
          <div class="text-xs text-zinc-400">Quotes & fees (CAD)</div>
        </div>
      </RouterLink>

      <!-- Desktop -->
      <div class="hidden items-center gap-3 md:flex">
        <!-- Status pills -->
        <span
          class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300"
        >
          Secure API • JWT
        </span>

        <span
          class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300"
        >
          {{ loggedIn ? "Connected" : "Offline" }}
        </span>

        <div v-if="loggedIn" class="ml-2 flex items-center gap-2">
          <NavLink to="/quotes">Quotes</NavLink>
          <NavLink to="/quotes/new">New quote 2</NavLink>

          <button
            type="button"
            class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm text-zinc-200 hover:bg-white/10"
            @click="refresh"
          >
            Refresh
          </button>

          <span
            class="ml-1 rounded-full border border-indigo-400/20 bg-indigo-500/10 px-3 py-1 text-xs text-indigo-200"
            title="Authenticated user"
          >
            {{ email || "user" }}
          </span>

          <button
            type="button"
            class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm text-zinc-200 hover:bg-white/10 disabled:opacity-60"
            @click="logout"
          >
            Déconnexion
          </button>
        </div>

        <RouterLink
          v-else
          to="/login"
          class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-zinc-200"
        >
          Connexion
        </RouterLink>
      </div>

      <!-- Mobile toggle -->
      <div class="md:hidden">
        <button
          class="rounded-xl border border-white/10 bg-white/5 p-2 text-zinc-200 hover:bg-white/10"
          @click="open = !open"
          aria-label="Toggle menu"
        >
          <span v-if="!open">☰</span>
          <span v-else>✕</span>
        </button>
      </div>
    </div>

    <!-- Mobile menu -->
    <div v-if="open" class="border-t border-white/10 bg-zinc-950/80 md:hidden">
      <div class="mx-auto max-w-6xl px-4 py-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span
              class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300"
            >
              Secure API • JWT
            </span>
            <span
              class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300"
            >
              {{ loggedIn ? "Connected" : "Offline" }}
            </span>
          </div>

          <span
            v-if="loggedIn"
            class="rounded-full border border-indigo-400/20 bg-indigo-500/10 px-3 py-1 text-xs text-indigo-200"
          >
            {{ email || "user" }}
          </span>
        </div>

        <div v-if="loggedIn" class="mt-4 space-y-2">
          <MobileLink to="/quotes" @click="open = false">Quotes</MobileLink>
          <MobileLink to="/quotes/new" @click="open = false"
            >New quote</MobileLink
          >

          <button
            class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm text-zinc-200 hover:bg-white/10"
            @click="refreshMobile"
          >
            Refresh
          </button>

          <button
            class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm text-zinc-200 hover:bg-white/10 disabled:opacity-60"
            @click="logout"
          >
            Déconnexion
          </button>
        </div>

        <div v-else class="mt-4">
          <RouterLink
            to="/login"
            class="block w-full rounded-xl bg-white px-4 py-2 text-center text-sm font-semibold text-zinc-950 hover:bg-zinc-200"
            @click="open = false"
          >
            Connexion
          </RouterLink>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { computed, ref } from "vue";
import { useRouter } from "vue-router";
import { emit } from "../bus";
import { clearAuth, getEmail, isLoggedIn } from "../auth/authStore";

const router = useRouter();
const open = ref(false);

const loggedIn = computed(() => isLoggedIn());
const email = computed(() => getEmail());

function refresh() {
  emit("refresh");
}

function refreshMobile() {
  open.value = false;
  emit("refresh");
}

function logout() {
  clearAuth();
  open.value = false;
  router.push("/login");
}
</script>

<script>
export default {
  components: {
    NavLink: {
      props: { to: { type: String, required: true } },
      computed: {
        isActive() {
          return this.$route.path === this.to;
        },
      },
      template: `
        <RouterLink
          :to="to"
          class="rounded-xl px-4 py-2 text-sm border border-white/10 bg-white/5 text-zinc-200 hover:bg-white/10"
          :class="isActive ? 'bg-indigo-500/15 border-indigo-400/30 text-indigo-100' : ''"
        >
          <slot />
        </RouterLink>
      `,
    },
    MobileLink: {
      props: { to: { type: String, required: true } },
      template: `
        <RouterLink
          :to="to"
          class="block rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm text-zinc-200 hover:bg-white/10"
        >
          <slot />
        </RouterLink>
      `,
    },
  },
};
</script>
