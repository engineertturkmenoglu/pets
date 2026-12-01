/**
 * API'den gelen YYYY-MM-DD veya ISO datetime değerlerini güvenli parse eder.
 * Sadece tarih stringlerinde saat dilimi kaymasını önlemek için yerel tarih kullanılır.
 */
function parseToDate(value) {
    if (value == null || value === '') return null;
    if (value instanceof Date) {
        return Number.isNaN(value.getTime()) ? null : value;
    }
    const s = String(value).trim();
    const dateOnly = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s);
    if (dateOnly) {
        const y = +dateOnly[1];
        const m = +dateOnly[2] - 1;
        const day = +dateOnly[3];
        return new Date(y, m, day);
    }
    const d = new Date(s);
    return Number.isNaN(d.getTime()) ? null : d;
}

/** Sadece tarih (örn. 11 Nisan 2026) */
export function formatDate(value) {
    const d = parseToDate(value);
    if (!d) return value == null || value === '' ? '—' : String(value);
    return d.toLocaleDateString('tr-TR', { day: 'numeric', month: 'long', year: 'numeric' });
}

/** Tarih + saat */
export function formatDateTime(value) {
    const d = parseToDate(value);
    if (!d) return value == null || value === '' ? '—' : String(value);
    return d.toLocaleString('tr-TR', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

/** Kısa tarih (grafik ekseni vb.) */
export function formatDateShort(value) {
    const d = parseToDate(value);
    if (!d) return '';
    return d.toLocaleDateString('tr-TR', { day: 'numeric', month: 'short', year: 'numeric' });
}
