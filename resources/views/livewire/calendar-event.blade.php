{{-- resources/views/livewire/calendar-events.blade.php --}}
<div class="w-full max-w-6xl mx-auto bg-white rounded-lg shadow">
    {{-- Header --}}
    <div class="px-6 py-4 border-b">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">
                {{ $currentDate->locale('id')->monthName }} {{ $currentDate->year }}
            </h2>
            <div class="flex space-x-4">
                <button wire:click="previousMonth" class="p-2 hover:bg-gray-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
                <button wire:click="nextMonth" class="p-2 hover:bg-gray-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Calendar Grid --}}
    <div class="p-6">
        <div class="grid grid-cols-7 gap-px">
            {{-- Nama Hari --}}
            @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $dayName)
                <div class="text-center font-semibold p-2 bg-gray-50">
                    {{ $dayName }}
                </div>
            @endforeach

            {{-- Grid untuk events yang memanjang --}}
            <div class="col-span-7 grid grid-cols-7 relative">
                @foreach ($this->getMultiDayEvents() as $event)
                    <div class="bg-blue-100 p-2 rounded-lg text-xs absolute pointer-events-none"
                        style="
                            grid-column-end: span {{ $event['duration'] }};
                            left: calc(({{ $event['startColumn'] - 1 }} * 100%) / 7);
                            width: calc(({{ $event['duration'] }} * 100%) / 7);
                            top: {{ $event['topOffset'] }}px;
                            z-index: {{ $event['zIndex'] }};
                        ">
                        <div class="font-medium truncate">{{ $event['name'] }}</div>
                        <div class="text-gray-600 truncate">
                            {{ $event['start_date']->format('H:i') }} - {{ $event['end_date']->format('H:i') }}
                        </div>
                    </div>
                @endforeach
            </div>


            {{-- Empty cells before first day --}}
            @for ($i = 0; $i < $firstDayOfMonth; $i++)
                <div class="h-32 border border-gray-200"></div>
            @endfor

            {{-- Calendar days --}}
            @for ($day = 1; $day <= $daysInMonth; $day++)
                <div class="h-32 border border-gray-200 p-1">
                    <div class="font-semibold mb-1">{{ $day }}</div>
                </div>
            @endfor
        </div>
    </div>
</div>
