// Dane marki w jednym miejscu. Ta kopia konfiguratora działa dla Gard House.
export const BRAND = {
  id: 'gardhouse' as const,
  name: 'Gard House',
  shortName: 'GARD HOUSE',
  tagline: 'Centrum handlowe dla domu i ogrodu',
  siteOrigin: 'https://konfigurator.gard-house.pl',
  storeUrl: 'https://konfigurator.gard-house.pl/konfigurator',
  mainSite: 'https://gard-house.pl',
  logoUrl: 'https://gard-house.pl/wp-content/uploads/2023/12/Logo-transparent.png',
  faviconUrl: 'https://gard-house.pl/wp-content/uploads/2023/12/Gard-House-favicon-1.png',
  themeColor: '#437c31',
  themeDark: '#2f5e22',
  accent: '#e3a008',
  filePrefix: 'gardhouse',
  storagePrefix: 'gardhouse',
  phones: [
    { label: 'Gorlice', tel: '+48512395660', display: '512 395 660' },
    { label: 'Nowy Sącz', tel: '+48791505404', display: '791 505 404' },
  ],
};

export type BrandId = 'gardhouse' | 'staleuro';
