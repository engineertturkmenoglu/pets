import raw from './turkey_cities_districts.json';

/** JSON kaynağındaki il adı (Türkçe karakter farkları). */
const PROVINCE_LOOKUP = {
    Hakkâri: 'Hakkari',
};

/**
 * @param {string} province İl adı (`TR_PROVINCES` ile uyumlu)
 * @returns {string[]} Alfabetik sıralı ilçe adları
 */
export function getDistrictsForProvince(province) {
    if (!province) return [];
    const key = PROVINCE_LOOKUP[province] ?? province;
    const entry = Object.values(raw).find((x) => x.province === key);
    if (!entry?.districts?.length) return [];
    return [...entry.districts.map((d) => d.name)].sort((a, b) => a.localeCompare(b, 'tr'));
}
