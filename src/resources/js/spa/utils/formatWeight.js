/**
 * Kilo (kg) değerini ekranda gösterir: veritabanındaki 3 ondalık basamaktan
 * gereksiz sondaki sıfırları atar (örn. 9.5 — 9.500 değil).
 */
export function formatWeightKg(value) {
    if (value === null || value === undefined || value === '') return '';
    const n = Number(value);
    if (Number.isNaN(n)) return String(value);
    return n.toFixed(3).replace(/\.?0+$/, '') || '0';
}
