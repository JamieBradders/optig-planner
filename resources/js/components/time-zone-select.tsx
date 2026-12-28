import type { ComponentProps } from 'react';
import { timeZonesByRegion } from '@/lib/time-zones';
import { cn } from '@/lib/utils';

/**
 * Every time zone, by its city. It is the device's own list, which is the quickest way through several hundred on a phone.
 */
export function TimeZoneSelect({
    timeZones,
    value,
    className,
    ...props
}: {
    timeZones: string[];
    value: string;
} & Omit<ComponentProps<'select'>, 'value' | 'children'>) {
    // A browser can know a time zone that the server doesn't list. Leaving it out would choose another one without saying so.
    const choices = timeZones.includes(value)
        ? timeZones
        : [...timeZones, value];

    return (
        <select
            {...props}
            value={value}
            className={cn(
                'block h-11 w-full min-w-0 rounded-md border border-input bg-background px-3 text-base transition-[border-color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-1 focus-visible:ring-ring aria-invalid:border-danger-text md:h-8.5 md:px-2.5 md:text-sm',
                className,
            )}
        >
            {timeZonesByRegion(choices).map(({ region, cities }) => (
                <optgroup key={region} label={region}>
                    {cities.map(({ timeZone, city }) => (
                        <option key={timeZone} value={timeZone}>
                            {city}
                        </option>
                    ))}
                </optgroup>
            ))}
        </select>
    );
}
