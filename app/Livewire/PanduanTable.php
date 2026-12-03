<?php

namespace App\Livewire;

use App\Models\Panduan;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
// use PowerComponents\LivewirePowerGrid\Editable;
use PowerComponents\LivewirePowerGrid\Exportable;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Footer;
use PowerComponents\LivewirePowerGrid\Header;
use PowerComponents\LivewirePowerGrid\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Traits\WithExport;
use Illuminate\Support\Facades\Storage;

// use Rappasoft\LaravelLivewireTables\Views\Column;

final class PanduanTable extends PowerGridComponent
{
    use WithExport;
    public string $primaryKey = 'm_panduan.id_m_panduan';

    public string $sortField = 'm_panduan.id_m_panduan';

    public function setUp(): array
    {

        // $this->showCheckBox();

        return [
            Exportable::make('export')
                ->striped()
                ->type(Exportable::TYPE_XLS, Exportable::TYPE_CSV),
            Header::make()->showSearchInput(),
            Footer::make()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {
        return Panduan::query();
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id_m_panduan')
            ->add('nama_panduan')
            ->add('peruntukan_halaman')
            // ->addColumn('peruntukan_halaman', function ($model) {
            //     return 'BO / FO';
            // })
            ->add('lokasi_file');
            // ->add('created_at');
    }

    // public function editable(): array
    // {
    //     return [
    //         Editable::select('peruntukan_halaman')
    //             ->title('Peruntukan Halaman')
    //             ->options([
    //                 'BO' => 'BO',
    //                 'FO' => 'FO',
    //                 'BO / FO' => 'BO / FO',
    //             ])
    //             ->rules('required'), // Validasi opsional
    //     ];
    // }

    public function columns(): array
    {
        return [

            Column::make('No', 'id_m_panduan')
                ->bodyAttribute()
                ->index(),

            Column::make('Nama panduan', 'nama_panduan')
                ->sortable()
                ->searchable(),

            Column::make('Peruntukan halaman', 'peruntukan_halaman')
                ->sortable()
                ->searchable(),

            Column::make('Lokasi file', 'lokasi_file')
                ->sortable()
                ->searchable(),

            Column::action('Action')
        ];
    }

    public function filters(): array
    {
        return [
        ];
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js('alert('.$rowId.')');
    }

    public function header(): array
    {
        return [
            Button::make('add', 'Tambah')
                ->bladeComponent('panduan.tambah', ['modalId' => 'modal_1'])
        ];
    }

    public function actions(Panduan $row): array
    {

        return [
            // Button::make('edit')
            //     ->bladeComponent('panduan.edit', ['modalId' => 'modal_edit_' . $row->id , 'rowId' => $row->id, 'title' => 'Edit Panduan', 'panduan' => $row]),
            Button::make('download')
                ->bladeComponent('panduan.download', [
                    'fileUrl' => asset($row->lokasi_file),
                    'fileName' => $row->nama_panduan . '.pdf', // atau ekstensi asli jika bervariasi
                ]),
            Button::make('delete')
                ->bladeComponent('panduan.delete', ['modalId' => 'modal_delete_' . $row->id, 'rowId' => $row->id, 'title' => 'Hapus Panduan', 'panduan' => $row]),
        ];
    }

    /*
    public function actionRules($row): array
    {
       return [
            // Hide button edit for ID 1
            Rule::button('edit')
                ->when(fn($row) => $row->id === 1)
                ->hide(),
        ];
    }
    */
}
