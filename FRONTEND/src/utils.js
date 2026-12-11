export function rupiah(value) {
    const n = Math.floor(Number(value) || 0)
    return 'Rp. ' + String(n).replace(/\B(?=(\d{3}+(?!\d)))/g, '.')
}

export function formatDate(str) {
    if (!str) return '-'
    const d = new Date(String(str).substring(0, 10) + 'T00:00:00')
    return d.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric'})
}