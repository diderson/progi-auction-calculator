<template>
  <div class="mx-auto max-w-6xl px-4 py-4 text-zinc-50">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-2xl font-bold">Create quote</h1>
      <RouterLink to="/quotes" class="underline">Back</RouterLink>
    </div>

    <div class="border rounded-2xl p-5 space-y-4">
      <div>
        <label class="block text-sm font-medium mb-1">Base price</label>
        <input
          class="w-full border rounded p-2"
          v-model="basePriceInput"
          inputmode="decimal"
          placeholder="e.g. 1000"
        />
        <p class="text-xs text-gray-500 mt-1">
          Preview: {{ cad(basePriceInput) }}
        </p>
        <p class="text-xs text-gray-500 mt-1">Must be numeric and >= 0.</p>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Vehicle type</label>
        <select class="w-full border rounded p-2" v-model="vehicleType">
          <option value="">-- Select --</option>
          <option v-for="vt in vehicleTypes" :key="vt.code" :value="vt.code">
            {{ vt.label }}
          </option>
        </select>
      </div>

      <div class="flex gap-2">
        <button
          class="px-4 py-2 rounded bg-black text-white disabled:opacity-60"
          :disabled="loading"
          @click="submit"
        >
          {{ loading ? "Creating..." : "Create" }}
        </button>

        <button
          class="px-4 py-2 rounded border"
          :disabled="loading"
          @click="reset"
        >
          Reset
        </button>
      </div>

      <p v-if="error" class="text-red-600 text-sm">{{ error }}</p>
    </div>

    <!-- Created preview -->
    <div v-if="created" class="mt-6 border rounded-2xl p-5">
      <div class="flex items-center justify-between mb-3">
        <h2 class="font-semibold">Created quote #{{ created.id }}</h2>
        <RouterLink :to="`/quotes/${created.id}`" class="underline"
          >View details</RouterLink
        >
      </div>

      <div class="grid grid-cols-2 gap-2 text-sm">
        <div class="text-gray-600">Base price</div>
        <div class="text-right">{{ cad(created.basePrice) }}</div>
        <div class="text-gray-600">Type</div>
        <div class="text-right">{{ created.vehicleType?.label }}</div>

        <div class="text-gray-600">Base fee</div>
        <div class="text-right">{{ cad(created.fees?.base) }}</div>
        <div class="text-gray-600">Special</div>
        <div class="text-right">{{ cad(created.fees?.special) }}</div>
        <div class="text-gray-600">Association</div>
        <div class="text-right">{{ cad(created.fees?.association) }}</div>
        <div class="text-gray-600">Storage</div>
        <div class="text-right">{{ cad(created.fees?.storage) }}</div>

        <div class="font-semibold">Total</div>
        <div class="text-right font-semibold">{{ cad(created.total) }}</div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import { cad } from "../utils/money";
import { createQuote, getVehicleTypes } from "../api/auctionApi";

const vehicleTypes = ref([]);
const basePriceInput = ref("1000");
const vehicleType = ref("ordinary");

const loading = ref(false);
const error = ref("");
const created = ref(null);

function money(v) {
  return Number(v ?? 0).toFixed(2);
}

function reset() {
  basePriceInput.value = "1000";
  vehicleType.value = vehicleTypes.value?.[0]?.code ?? "";
  created.value = null;
  error.value = "";
}

onMounted(async () => {
  try {
    vehicleTypes.value = await getVehicleTypes();
    if (!vehicleType.value && vehicleTypes.value.length) {
      vehicleType.value = vehicleTypes.value[0].code;
    }
  } catch (e) {
    error.value = e.response?.data?.error || e.message;
  }
});

async function submit() {
  error.value = "";
  created.value = null;

  const basePrice = Number(basePriceInput.value);
  if (!Number.isFinite(basePrice)) {
    error.value = "basePrice must be numeric";
    return;
  }
  if (basePrice < 0) {
    error.value = "basePrice must be >= 0";
    return;
  }
  if (!vehicleType.value) {
    error.value = "vehicleType is required";
    return;
  }

  loading.value = true;
  try {
    // backend expects: { basePrice, vehicleType }
    created.value = await createQuote(basePrice, vehicleType.value);
  } catch (e) {
    error.value = e.response?.data?.error || e.message;
  } finally {
    loading.value = false;
  }
}
</script>
