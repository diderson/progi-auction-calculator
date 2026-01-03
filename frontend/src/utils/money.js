const fmt = new Intl.NumberFormat('fr-CA', {
  style: 'currency',
  currency: 'CAD',
})

export function cad(value) {
  const n = Number(value ?? 0)
  return fmt.format(Number.isFinite(n) ? n : 0)
}
