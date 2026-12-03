<!-- filepath: d:\laragon\www\wargaku\resources\views\livewire\respon-warga-table.blade.php -->

<div>
    <!-- Modal -->
    <div id="detailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg shadow-lg p-6 w-1/2">
            <h2 class="text-xl font-bold mb-4">Detail Data</h2>
            {{-- @if ($detailData)
                <p><strong>ID:</strong> {{ $detailData->id_m_pertanyaan }}</p>
                <p><strong>Pertanyaan:</strong> {{ $detailData->pertanyaan }}</p>
                <p><strong>Rata-Rata Skor:</strong> {{ $detailData->rata_rata_skor }}</p>
                <p><strong>Kesimpulan:</strong> {{ $detailData->kesimpulan_skor }}</p>
            @else
                <p>Data tidak ditemukan.</p>
            @endif --}}

            <button
                class="mt-4 bg-red-500 text-white px-4 py-2 rounded"
                onclick="document.getElementById('detailModal').classList.add('hidden')"
            >
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    // Event untuk membuka modal
    window.addEventListener('open-modal', event => {
        const modal = document.getElementById(event.detail.modalId);
        if (modal) {
            modal.classList.remove('hidden');
        }
    });
</script>
