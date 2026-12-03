<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Exportable;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Footer;
use PowerComponents\LivewirePowerGrid\Header;
use PowerComponents\LivewirePowerGrid\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Traits\WithExport;

final class CekUserTable extends PowerGridComponent
{
    use WithExport;

    public function setUp(): array
    {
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
        // return User::query()->whereNull('deleted_at');
        return user::leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.name as Roles')
            ->whereNull('users.deleted_at');
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            // ->add('name')
            // ->add('nik')
            // ->add('email')
            // ->add('Roles');
            ->add('name', fn($row) => $row->name)
            ->add('nik')
            ->add('email')
            ->add('role_name', fn($row) => $row->Roles);

    }

    public function columns(): array
    {
        return [
            Column::make('Name', 'name')
                ->sortable()
                ->searchable(),

            Column::make('NIK', 'nik')
                ->sortable()
                ->searchable(),

            Column::make('Email', 'email')
                ->sortable()
                ->searchable(),

            Column::make('Roles', 'Roles')
                ->sortable()
                ->searchable(false),

            Column::action('Action')
        ];
    }

    public function filters(): array
    {
        return [];
    }

    public function actions(User $row): array
    {
        $actions = [
            Button::make('detail')
                ->bladeComponent('users.detail', ['modalId' => 'modal_detail_' . $row->id, 'rowId' => $row->id, 'title' => 'Detail Users']),
            Button::make('reset-password')
                ->bladeComponent('users.reset-password', ['modalId' => 'modal_reset_password_' . $row->id, 'rowId' => $row->id, 'title' => 'Reset Password']),
            Button::make('edit')
                ->bladeComponent('users.edit', ['modalId' => 'modal_edit_' . $row->id, 'rowId' => $row->id, 'title' => 'Edit Users']),
            Button::make('delete')
                ->bladeComponent('users.delete', ['modalId' => 'modal_delete_' . $row->id, 'rowId' => $row->id, 'title' => 'Hapus Users']),
        ];

        // ! jika email belum diverifikasi, tambahkan tombol verify
        if (is_null($row->email_verified_at)) {
            $actions[] = Button::make('verify')
                ->bladeComponent('users.verify', ['modalId' => 'modal_verify_' . $row->id, 'rowId' => $row->id, 'title' => 'Verifikasi Users']);
        }

        return $actions;
    }
}
