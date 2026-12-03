<div>
    <!-- resources/views/livewire/event-detail.blade.php -->
    <div x-data="{ open: @entangle('eventTitle').defer }" x-show="open" class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
                <h2 class="text-xl font-semibold mb-4">{{ $eventTitle }}</h2>
                <p>Start Date: {{ $eventStart }}</p>
                <button @click="open = false" class="mt-4 px-4 py-2 bg-gray-600 text-white rounded">Close</button>
            </div>
        </div>
    </div>

</div>
