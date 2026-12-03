@props(['fileUrl', 'fileName'])

<a
    href="{{ $fileUrl }}"
    download="{{ $fileName }}"
    {{-- class="inline-flex items-center text-black bg-green-600 hover:bg-green-700 px-3 py-2 rounded text-sm" --}}
    class="bg-success cursor-pointer text-white px-3 py-2 m-1 rounded text-sm"
><i class="fas fa-download"></i>
    {{-- <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
    </svg> --}}
</a>
