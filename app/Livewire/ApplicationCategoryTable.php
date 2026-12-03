<?php

namespace App\Livewire;

use App\Models\ApplicationCategory;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Exportable;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\Rule;
use PowerComponents\LivewirePowerGrid\Footer;
use PowerComponents\LivewirePowerGrid\Header;
use PowerComponents\LivewirePowerGrid\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Traits\WithExport;

final class ApplicationCategoryTable extends PowerGridComponent
{
    use WithExport;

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
        return ApplicationCategory::query()->whereNull('deleted_at');
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('name')
            ->add('bg_color');
    }

    public function columns(): array
    {
        return [
            Column::make('Name', 'name')
                ->sortable()
                ->searchable(),

            Column::make('Background Color', 'bg_color'),

            Column::action('Action')
        ];
    }

    public function filters(): array
    {
        return [
        ];
    }

    public function actions($row): array
    {
        return [
            Button::make('edit')
                ->bladeComponent('application-categories.edit', ['modalId' => 'modal_edit_' . $row->id , 'rowId' => $row->id, 'title' => 'Edit Kategori Aplikasi']),
            Button::make('delete')
                ->bladeComponent('application-categories.delete', ['modalId' => 'modal_delete_' . $row->id, 'rowId' => $row->id, 'title' => 'Hapus Kategori Aplikasi']),
        ];
    }

    public function header(): array
    {
        return [
            Button::make('add', 'Tambah')
                ->bladeComponent('application-categories.tambah', ['modalId' => 'modal_1'])
        ];
    }

    public function actionRules($row): array
    {
       return [
            // Hide button edit for ID 1
            Rule::button('edit')
                ->when(fn() => auth()->user()->can('edit kategori aplikasi') === false)
                ->hide(),
            Rule::button('delete')
                ->when(fn() => auth()->user()->can('hapus kategori aplikasi') === false)
                ->hide(),
        ];
    }
}
