/**
 * Türe göre hangi modüller anlamlı (köpek/kedi merkezli ekranları diğer türlerde gizler).
 * @typedef {'weight'|'activity'|'vaccinations'} SpeciesFeatureKey
 */

const MATRIX = {
    dog: { weight: true, activity: true, vaccinations: true },
    cat: { weight: true, activity: true, vaccinations: true },
    bird: { weight: true, activity: true, vaccinations: true },
    rodent: { weight: true, activity: false, vaccinations: true },
    reptile: { weight: true, activity: false, vaccinations: true },
    fish: { weight: false, activity: false, vaccinations: false },
};

/**
 * @param {string|null|undefined} species
 * @param {SpeciesFeatureKey} feature
 */
export function hasSpeciesFeature(species, feature) {
    const row = MATRIX[species] ?? MATRIX.dog;
    return !!row[feature];
}

/**
 * @param {string|null|undefined} species
 */
export function getSpeciesFeatures(species) {
    return { ...(MATRIX[species] ?? MATRIX.dog) };
}

/**
 * Kenar çubuğu / başlık metinleri
 * @param {string|null|undefined} species
 */
export function weightNavLabel(species) {
    if (species === 'bird' || species === 'rodent') return 'Ağırlık takibi';
    if (species === 'reptile') return 'Kilo / ölçü';
    return 'Kilo takibi';
}

/**
 * @param {string|null|undefined} species
 */
export function activityNavLabel(species) {
    return species === 'bird' ? 'Egzersiz / oyun' : 'Aktivite';
}
