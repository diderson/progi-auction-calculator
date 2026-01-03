<template>
  <div class="mx-auto max-w-6xl px-4 py-4 text-zinc-50">
    <!-- Header -->
    <div
      class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between"
    >
      <div>
        <h1 class="text-2xl font-semibold tracking-tight">Quotes</h1>
        <p class="mt-1 text-sm text-zinc-300">
          Liste des devis — affichage en CAD
        </p>
      </div>

      <div class="flex items-center gap-2">
        <button
          class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm text-zinc-200 hover:bg-white/10 disabled:opacity-60"
          :disabled="loading"
          @click="load"
          title="Reload"
        >
          {{ loading ? "Refreshing…" : "Refresh" }}
        </button>

        <RouterLink
          class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-sm text-zinc-200 hover:bg-white/10 disabled:opacity-60"
          to="/quotes/new"
        >
          + New quote
        </RouterLink>
      </div>
    </div>

    <!-- Notices -->
    <div
      v-if="error"
      class="mt-6 rounded-2xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-100"
    >
      {{ error }}
    </div>

    <!-- Table Card -->
    <div
      class="mt-6 overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-[0_0_0_1px_rgba(255,255,255,0.06)] backdrop-blur"
    >
      <div
        class="flex items-center justify-between border-b border-white/10 px-5 py-4"
      >
        <div>
          <div class="text-sm font-semibold">Latest quotes</div>
          <div class="mt-1 text-xs text-zinc-400">
            Click a row to open details
          </div>
        </div>

        <div class="flex items-center gap-2">
          <span
            class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-zinc-300"
          >
            {{ quotes.length }} item(s)
          </span>
          <span
            class="rounded-full border border-indigo-400/20 bg-indigo-500/10 px-3 py-1 text-xs text-indigo-200"
          >
            CAD
          </span>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="p-6">
        <div class="space-y-3">
          <div class="h-4 w-2/3 rounded bg-white/10"></div>
          <div class="h-4 w-1/2 rounded bg-white/10"></div>
          <div class="h-4 w-3/4 rounded bg-white/10"></div>
          <div class="h-4 w-2/5 rounded bg-white/10"></div>
        </div>
      </div>

      <!-- Content -->
      <div v-else class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-zinc-900 text-zinc-100">
            <tr>
              <th
                rowspan="2"
                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide border-b border-white/10"
              >
                Prix du véhicule ($)
              </th>

              <th
                rowspan="2"
                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide border-b border-white/10"
              >
                Type de véhicule
              </th>

              <th
                colspan="4"
                class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide border-b-2 border-indigo-500/60"
              >
                Frais ($)
              </th>

              <th
                rowspan="2"
                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide border-b border-white/10"
              >
                Total ($)
              </th>
            </tr>

            <tr class="bg-zinc-800">
              <th
                class="px-4 py-2 text-right text-xs font-medium border-b border-white/10"
              >
                De base
              </th>
              <th
                class="px-4 py-2 text-right text-xs font-medium border-b border-white/10"
              >
                Spéciaux
              </th>
              <th
                class="px-4 py-2 text-right text-xs font-medium border-b border-white/10"
              >
                Association
              </th>
              <th
                class="px-4 py-2 text-right text-xs font-medium border-b border-white/10"
              >
                Entreposage
              </th>
            </tr>
          </thead>

          <tbody class="divide-y divide-white/10">
            <tr
              v-for="q in quotes"
              :key="q.id"
              class="cursor-pointer hover:bg-white/5"
              @click="go(q.id)"
            >
              <td class="px-4 py-3 text-right">{{ cad(q.basePrice) }}</td>
              <td class="px-4 py-3">{{ q.vehicleType?.label }}</td>
              <td class="px-4 py-3 text-right">{{ cad(q.fees?.base) }}</td>
              <td class="px-4 py-3 text-right">{{ cad(q.fees?.special) }}</td>
              <td class="px-4 py-3 text-right">
                {{ cad(q.fees?.association) }}
              </td>
              <td class="px-4 py-3 text-right">{{ cad(q.fees?.storage) }}</td>
              <td class="px-4 py-3 text-right font-semibold">
                {{ cad(q.total) }}
              </td>
            </tr>

            <tr v-if="!quotes.length">
              <td
                class="px-5 py-10 text-center text-sm text-zinc-400"
                colspan="9"
              >
                No quotes yet. Create one to get started.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="border-t border-white/10 px-5 py-4 text-xs text-zinc-400">
        <span v-if="lastLoadedAt">Last refresh: {{ lastLoadedAt }}</span>
        <span v-else>—</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, onUnmounted, ref } from "vue";
import { useRouter } from "vue-router";
import { listQuotes } from "../api/auctionApi";
import { cad } from "../utils/money";
import { on as busOn } from "../bus";

const router = useRouter();

const quotes = ref([]);
const loading = ref(true);
const error = ref("");
const lastLoadedAt = ref("");

function go(id) {
  router.push(`/quotes/${id}`);
}

function formatDate(iso) {
  if (!iso) return "";
  try {
    const d = new Date(iso);
    return new Intl.DateTimeFormat("fr-CA", {
      year: "numeric",
      month: "2-digit",
      day: "2-digit",
      hour: "2-digit",
      minute: "2-digit",
    }).format(d);
  } catch {
    return iso;
  }
}

async function load() {
  loading.value = true;
  error.value = "";
  try {
    quotes.value = await listQuotes();
    lastLoadedAt.value = new Intl.DateTimeFormat("fr-CA", {
      year: "numeric",
      month: "2-digit",
      day: "2-digit",
      hour: "2-digit",
      minute: "2-digit",
      second: "2-digit",
    }).format(new Date());
  } catch (e) {
    error.value =
      e?.response?.data?.error || e?.message || "Failed to load quotes";
  } finally {
    loading.value = false;
  }
}

let unsubscribe;
onMounted(() => {
  load();
  unsubscribe = busOn("refresh", load);
});

onUnmounted(() => {
  if (unsubscribe) unsubscribe();
});
</script>
