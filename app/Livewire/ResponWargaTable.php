<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Exportable;
use PowerComponents\LivewirePowerGrid\Footer;
use PowerComponents\LivewirePowerGrid\Header;
use PowerComponents\LivewirePowerGrid\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Traits\WithExport;
use Illuminate\Database\Query\Builder;

final class ResponWargaTable extends PowerGridComponent
{
    use WithExport;

    // JALUR DARURAT: Naikkan limit memori khusus untuk proses render komponen ini
    public function boot(): void
    {
        ini_set('memory_limit', '1024M');
    }

    public string $primaryKey = 'id_m_pertanyaan';
    public string $sortField = 'nomor';
    public string $selectedRow; // Untuk menyimpan ID baris yang dipilih
    public $detailData = null;  // Untuk menyimpan data detail
    public function setUp(): array
    {
        return [
            // Exportable::make('export')
            //     ->striped()
            //     ->type(Exportable::TYPE_XLS, Exportable::TYPE_CSV),
            Header::make()->showSearchInput(),
            Footer::make()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

    public function datasource()
    {
        // return DB::table('respon_warga_table');
        return DB::table('respon_warga_table')
        ->select([
            'nomor',
            'id_m_pertanyaan',
            'pertanyaan',
            'rata_rata_skor',
            'kesimpulan_skor'
        ])
        ->limit(100);
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('nomor')
            ->add('id_m_pertanyaan')
            ->add('pertanyaan')
            ->add('rata_rata_skor')
            ->add('kesimpulan_skor');
    }

    public function columns(): array
    {
        return [
            Column::make('No', 'nomor')->sortable(),
            Column::make('Pertanyaan', 'pertanyaan')->sortable()->searchable(),
            Column::make('Rata-Rata Skor', 'rata_rata_skor')->sortable(),
            Column::make('Kesimpulan', 'kesimpulan_skor')->sortable()->searchable(),
            Column::action('Aksi'),
        ];
    }

    public function filters(): array
    {
        return [];
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js('alert("Edit ID: ' . $rowId . '")');
    }

    public function actions($row): array
    {
        return [
            Button::make('detail')
                ->bladeComponent('monitoring-respon.detail', [
                    'title' => 'Detail Respon Warga',
                    'modalId' => 'modal_detail_' . $row->id_m_pertanyaan,
                    'rowId' => $row->id_m_pertanyaan,
                    'rowData' => $row,
                ]),
        ];
    }
    // #[\Livewire\Attributes\On('showDetail')]
    // public function showDetail($rowId): void
    // {
    //     $this->selectedRow = $rowId;
    //     // Ambil data detail dari database
    //     $this->detailData = DB::table('respon_warga_table')
    //         ->where('id_m_pertanyaan', $rowId)
    //         ->first();
    //     // Buka modal menggunakan JavaScript
    //     // $this->dispatchBrowserEvent('open-modal', ['modalId' => 'detailModal']);
    //     $this->dispatch('showDetail', ['rowId' => $rowId]);
    // }
}
