@props(['features' => null])
@php
    $items = [
        'air_conditioning' => 'Air Conditioning',
        'power_windows' => 'Power Windows',
        'power_door_locks' => 'Power Door Locks',
        'abs' => 'ABS',
        'cruise_control' => 'Cruise Control',
        'bluetooth_connectivity' => 'Bluetooth Connectivity',
        'remote_start' => 'Remote Start',
        'gps_navigation' => 'GPS Navigation System',
        'heater_seat' => 'Heated Seats',
        'climate_control' => 'Climate Control',
        'rear_parking_sensors' => 'Rear Parking Sensors',
        'leather_seats' => 'Leather Seats',
    ];
@endphp
<div>
    <label class="text-sm mb-2 block font-medium">Car Features</label>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-2">
        @foreach ($items as $key => $label)
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="features[{{ $key }}]" value="1"
                    class="h-4 w-4 shrink-0 text-main-600 focus:ring-main-300 border-gray-300 rounded"
                    @checked(old("features.$key", $features?->{$key}))
                >
                {{ $label }}
            </label>
        @endforeach
    </div>
</div>