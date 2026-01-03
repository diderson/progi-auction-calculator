import api from './http'

export async function getVehicleTypes() {
  const { data } = await api.get('/api/vehicle-types')
  return data
}

export async function listQuotes() {
  const { data } = await api.get('/api/quotes')
  return data
}

export async function getQuote(id) {
  const { data } = await api.get(`/api/quotes/${id}`)
  return data
}

export async function createQuote(basePrice, vehicleType) {
  const { data } = await api.post('/api/quotes', { basePrice, vehicleType })
  return data
}
