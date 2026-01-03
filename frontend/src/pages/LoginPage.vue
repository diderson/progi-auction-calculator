<template>
  <div class="min-h-screen bg-zinc-950 text-zinc-50">
    <!-- Background -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
      <div
        class="absolute -top-32 left-1/2 h-[520px] w-[520px] -translate-x-1/2 rounded-full bg-indigo-500/20 blur-3xl"
      ></div>
      <div
        class="absolute bottom-0 left-0 h-[420px] w-[420px] rounded-full bg-sky-500/10 blur-3xl"
      ></div>
      <div
        class="absolute inset-0 bg-[radial-gradient(circle_at_1px_1px,rgba(255,255,255,0.06)_1px,transparent_0)] [background-size:24px_24px] opacity-25"
      ></div>
    </div>

    <!-- Top bar -->
    <header
      class="relative z-10 border-b border-white/10 bg-zinc-950/60 backdrop-blur"
    >
      <div
        class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4"
      >
        <div class="flex items-center gap-3">
          <div
            class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 ring-1 ring-white/10"
          >
            <span class="text-sm font-semibold">A</span>
          </div>
          <div class="leading-tight">
            <div class="text-base font-semibold tracking-tight">
              Auction Calculator
            </div>
            <div class="text-xs text-zinc-400">Quotes & frais (CAD)</div>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <span
            class="hidden rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300 md:inline-flex"
          >
            Secure API • JWT
          </span>
          <span
            class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300"
          >
            {{ isLogged ? "Connected" : "Offline" }}
          </span>
        </div>
      </div>
    </header>

    <!-- Content -->
    <main
      class="relative z-10 mx-auto grid max-w-6xl grid-cols-1 gap-8 px-4 py-10 md:grid-cols-2 md:py-16"
    >
      <!-- Left: value prop -->
      <section class="flex flex-col justify-center">
        <h1 class="text-3xl font-semibold tracking-tight md:text-4xl">
          Outil de calcul d’enchères
          <span class="text-indigo-300">Rapide</span>.
        </h1>
        <p class="mt-4 max-w-xl text-zinc-300">
          Connectez-vous pour accéder aux types de véhicules, créer des devis et
          consulter le détail des frais.
          <br />Conçu pour refléter fidèlement la structure de votre backend
          <br />(base / spécial / association / entreposage).
        </p>

        <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2">
          <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
            <div class="text-sm font-semibold">Fast</div>
            <div class="mt-1 text-xs text-zinc-300">
              Créez des devis en une seule requête et affichez les résultats
              instantanément.
            </div>
          </div>
          <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
            <div class="text-sm font-semibold">Accurate</div>
            <div class="mt-1 text-xs text-zinc-300">
              Consistent fee codes and totals across API + UI.
            </div>
          </div>
        </div>
      </section>

      <!-- Right: form card -->
      <section class="flex items-center justify-center">
        <div class="w-full max-w-md">
          <div
            class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-[0_0_0_1px_rgba(255,255,255,0.06)] backdrop-blur"
          >
            <div class="flex items-start justify-between gap-4">
              <div>
                <h2 class="text-xl font-semibold tracking-tight">Connexion</h2>
                <p class="mt-1 text-sm text-zinc-300">
                  Utilisez les identifiants de votre compte API
                </p>
              </div>

              <span
                class="rounded-full border border-indigo-400/20 bg-indigo-500/10 px-3 py-1 text-xs text-indigo-200"
              >
                CAD
              </span>
            </div>

            <div
              v-if="error"
              class="mt-4 rounded-2xl border border-red-500/20 bg-red-500/10 p-3 text-sm text-red-100"
            >
              {{ error }}
            </div>

            <form class="mt-6 space-y-4" @submit.prevent="onSubmit">
              <div>
                <label class="mb-2 block text-xs font-medium text-zinc-300"
                  >Email</label
                >
                <input
                  v-model.trim="email"
                  type="email"
                  autocomplete="email"
                  class="w-full rounded-2xl border border-white/10 bg-zinc-950/40 px-4 py-3 text-sm text-zinc-50 outline-none placeholder:text-zinc-500 focus:border-indigo-400/40 focus:ring-4 focus:ring-indigo-500/15"
                  placeholder="demo@example.com"
                />
              </div>

              <div>
                <label class="mb-2 block text-xs font-medium text-zinc-300"
                  >Password</label
                >
                <div class="relative">
                  <input
                    v-model="password"
                    :type="showPassword ? 'text' : 'password'"
                    autocomplete="current-password"
                    class="w-full rounded-2xl border border-white/10 bg-zinc-950/40 px-4 py-3 pr-12 text-sm text-zinc-50 outline-none placeholder:text-zinc-500 focus:border-indigo-400/40 focus:ring-4 focus:ring-indigo-500/15"
                    placeholder="••••••••"
                  />
                  <button
                    type="button"
                    class="absolute inset-y-0 right-2 my-auto rounded-xl px-3 text-xs text-zinc-300 hover:bg-white/5"
                    @click="showPassword = !showPassword"
                  >
                    {{ showPassword ? "Hide" : "Show" }}
                  </button>
                </div>
              </div>

              <button
                type="submit"
                :disabled="loading"
                class="group relative w-full rounded-2xl bg-indigo-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 transition hover:bg-indigo-400 disabled:cursor-not-allowed disabled:opacity-60"
              >
                <span v-if="!loading">Connexion</span>
                <span v-else>Connexion en cours…</span>
                <span
                  class="pointer-events-none absolute inset-0 rounded-2xl ring-1 ring-white/10"
                ></span>
              </button>

              <p class="text-center text-xs text-zinc-400">
                En poursuivant, vous acceptez d’utiliser l’application de
                manière responsable.
              </p>
            </form>
          </div>
        </div>
      </section>
    </main>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { login } from "../api/authApi";
import { setAuth } from "../auth/authStore";

const router = useRouter();
const email = ref("demo@example.com");
const password = ref("password");
const loading = ref(false);
const error = ref("");

async function onSubmit() {
  error.value = "";
  loading.value = true;
  try {
    const data = await login(email.value, password.value);
    setAuth({ token: data.token, email: email.value });
    router.push("/quotes");
  } catch (e) {
    error.value = e.response?.data?.error || e.message;
  } finally {
    loading.value = false;
  }
}
</script>
