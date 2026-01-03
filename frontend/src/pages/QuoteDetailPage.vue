<template>
  <div class="mx-auto max-w-6xl px-4 py-4 text-zinc-50">
    <div class="flex items-center justify-between mb-4">
      <RouterLink to="/quotes" class="underline">← Back</RouterLink>
      <div class="text-sm text-gray-500" v-if="quote?.createdAt">
        {{ quote.createdAt }}
      </div>
    </div>

    <div v-if="loading">Loading...</div>
    <p v-else-if="error" class="text-red-600">{{ error }}</p>

    <div v-else-if="quote" class="space-y-6">
      <div class="border rounded-2xl p-5">
        <h1 class="text-2xl font-bold mb-3">Quote #{{ quote.id }}</h1>

        <div class="grid grid-cols-2 gap-2 text-sm">
          <div class="text-gray-600">Base price</div>
          <div class="text-right">{{ cad(quote.basePrice) }}</div>
          <div class="text-gray-600">Type</div>
          <div class="text-right">{{ quote.vehicleType?.label }}</div>

          <div class="text-gray-600">Base fee</div>
          <div class="text-right">{{ cad(quote.fees?.base) }}</div>
          <div class="text-gray-600">Special</div>
          <div class="text-right">{{ cad(quote.fees?.special) }}</div>
          <div class="text-gray-600">Association</div>
          <div class="text-right">{{ cad(quote.fees?.association) }}</div>
          <div class="text-gray-600">Storage</div>
          <div class="text-right">{{ cad(quote.fees?.storage) }}</div>

          <div class="font-semibold">Total</div>
          <div class="text-right font-semibold">{{ cad(quote.total) }}</div>
        </div>
      </div>

      <div class="border rounded-2xl p-5">
        <h2 class="font-semibold mb-3">Fee lines</h2>

        <div class="overflow-x-auto">
          <table class="w-full text-sm border">
            <thead class="bg-gray-50">
              <tr>
                <th class="p-2 border text-left">Code</th>
                <th class="p-2 border text-left">Label</th>
                <th class="p-2 border text-right">Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="l in quote.feeLines"
                :key="lineKey(l)"
                class="border-t"
              >
                <td class="p-2 border">{{ l.code }}</td>
                <td class="p-2 border">{{ l.label }}</td>
                <td class="p-2 border text-right">{{ cad(l.amount) }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <p v-if="!quote.feeLines?.length" class="text-gray-500 text-sm">
          No fee lines.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import { getQuote } from "../api/auctionApi";
import { cad } from "../utils/money";

const route = useRoute();
const quote = ref(null);
const loading = ref(true);
const error = ref("");

function money(v) {
  return Number(v ?? 0).toFixed(2);
}

function lineKey(l) {
  // si code est unique ok; sinon fallback
  return `${l.code}-${l.amount}`;
}

onMounted(async () => {
  loading.value = true;
  error.value = "";
  try {
    quote.value = await getQuote(route.params.id);
  } catch (e) {
    error.value = e.response?.data?.error || e.message;
  } finally {
    loading.value = false;
  }
});
</script>
