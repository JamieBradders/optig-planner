import { useBrowserValue } from '@/hooks/use-browser-value';

/** Cities that some browsers still give their older name. Not every server knows those names, so they are never sent. */
const RENAMED: Record<string, string> = {
    'Africa/Asmera': 'Africa/Asmara',
    'America/Buenos_Aires': 'America/Argentina/Buenos_Aires',
    'America/Catamarca': 'America/Argentina/Catamarca',
    'America/Coral_Harbour': 'America/Atikokan',
    'America/Cordoba': 'America/Argentina/Cordoba',
    'America/Godthab': 'America/Nuuk',
    'America/Indianapolis': 'America/Indiana/Indianapolis',
    'America/Jujuy': 'America/Argentina/Jujuy',
    'America/Louisville': 'America/Kentucky/Louisville',
    'America/Mendoza': 'America/Argentina/Mendoza',
    'Asia/Calcutta': 'Asia/Kolkata',
    'Asia/Katmandu': 'Asia/Kathmandu',
    'Asia/Rangoon': 'Asia/Yangon',
    'Asia/Saigon': 'Asia/Ho_Chi_Minh',
    'Atlantic/Faeroe': 'Atlantic/Faroe',
    'Etc/UTC': 'UTC',
    'Europe/Kiev': 'Europe/Kyiv',
    'Pacific/Enderbury': 'Pacific/Kanton',
    'Pacific/Ponape': 'Pacific/Pohnpei',
    'Pacific/Truk': 'Pacific/Chuuk',
};

type City = { timeZone: string; city: string };

/** The time zone this device is set to. */
function browserTimeZone(): string {
    const timeZone = Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC';

    return RENAMED[timeZone] ?? timeZone;
}

/**
 * The time zone this device is set to. A page drawn by the server starts with UTC and changes as soon as the browser takes over, so
 * that the server's own time zone is never mistaken for the family's.
 */
export function useBrowserTimeZone(): string {
    return useBrowserValue(browserTimeZone, 'UTC');
}

/** Time zones by part of the world, each with its city in order, such as "New York" for America/New_York. */
export function timeZonesByRegion(
    timeZones: string[],
): { region: string; cities: City[] }[] {
    const regions = new Map<string, City[]>();

    for (const timeZone of timeZones) {
        const parts = timeZone.replaceAll('_', ' ').split('/');
        const region = parts.length > 1 ? parts[0] : 'Other';
        const cities = regions.get(region) ?? [];

        cities.push({ timeZone, city: parts[parts.length - 1] });
        regions.set(region, cities);
    }

    return Array.from(regions, ([region, cities]) => ({
        region,
        cities: cities.sort((a, b) => a.city.localeCompare(b.city)),
    }));
}
