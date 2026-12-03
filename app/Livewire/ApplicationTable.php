<?php

namespace App\Livewire;

use App\Models\Application;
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

final class ApplicationTable extends PowerGridComponent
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
        return Application::query()->with('applicationCategory')->whereNull('deleted_at');
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('categories_name', fn ($row) => $row->applicationCategory->name)
            ->add('oauth_clients_id', function ($row) {
                if (!$row->oauth_clients_id) return '-';
                return $row->oauth_clients_id;
            })
            ->add('name')
            ->add('slug')
            ->add('image')
            ->add('auth_url', function ($row) {
                if (!$row->auth_url) return '-';
                return $row->auth_url;
            })
            ->add('auth_method')
            ->add('auth_parameter')
            ->add('visibility')
            ->add('status')
			->add('iframe', function ($row) {
				if (!$row->iframe || $row->iframe == null) {
					# code...
					return '-';
				}else{
					return '<span class="inline-flex items-center justify-center w-6 h-6 me-2 text-sm font-semibold text-gray-800 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-gray-300">
					<svg class="w-2.5 h-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
					<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
					</svg>
					<span class="sr-only">Icon description</span>
					</span>';
				}
			})
            ->add('created_at');
    }

    public function columns(): array
    {
        return [
            Column::make('Category', 'categories_name'),

            Column::make('Oauth clients id', 'oauth_clients_id')
                ->sortable()
                ->searchable(),
                
            Column::make('Name', 'name')
                ->sortable()
                ->searchable(),
            Column::make('Slug', 'slug')
                ->sortable()
                ->searchable(),

            Column::make('Auth url', 'auth_url')
                ->sortable()
                ->searchable(),

            Column::make('Visibility', 'visibility')
                ->sortable()
                ->searchable(),

            Column::make('Status', 'status')
                ->sortable()
                ->searchable(),

			
			Column::make('Iframe', 'iframe')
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

    public function actions($row): array
    {
        return [
            Button::make('edit')
                ->bladeComponent('application.edit', ['modalId' => 'modal_edit_' . $row->id , 'rowId' => $row->id, 'title' => 'Edit Aplikasi']),
            Button::make('delete')
                ->bladeComponent('application.delete', ['modalId' => 'modal_delete_' . $row->id, 'rowId' => $row->id, 'title' => 'Hapus Aplikasi']),
        ];
    }

    public function header(): array
    {
        return [
            Button::make('add', 'Tambah')
                ->bladeComponent('application.tambah', ['modalId' => 'modal_1'])
        ];
    }

    public function actionRules($row): array
    {
       return [
            // Hide button edit for ID 1
            Rule::button('edit')
                ->when(fn() => auth()->user()->can('edit aplikasi') === false)
                ->hide(),
            Rule::button('delete')
                ->when(fn() => auth()->user()->can('hapus aplikasi') === false)
                ->hide(),
        ];
    }
}
