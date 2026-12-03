<x-app-layout page="Tes">
    @if ($errors->any())
        <x-alert type="error" :messages="$errors->all()" bgColor="red" title="Gagal!" />
    @elseif(session()->has('success'))
        <x-alert type="success" :messages="session('success')" bgColor="green" title="Berhasil!" />
    @endif

    <div class="mb-6 flex flex-row gap-3 items-center justify-between">
        <h2 class="text-xl font-bold text-graytitle dark:text-white">USERS</h2>

        <nav>
            <ol class="flex items-center gap-2">
                <li>
                    <a class="font-medium" href="{{ route('dashboard.index') }}">Dashboard /</a>
                </li>
                <li class="font-medium text-primary">Users</li>
            </ol>
        </nav>
    </div>
    <div class="w-full py-4 dark:bg-black px-8 mb-3 bg-white shadow-xl rounded-lg h-fit">
        <div class="mb-4 flex items-center gap-2">
            <input type="text" id="custom-search" placeholder="Cari NIK/ Email" class="w-64 px-3 py-2 border rounded-md text-sm focus:ring focus:ring-primary">

            <button class="btn btn-primary px-3 border rounded-md btn-sm" type="button" id="btn-filter">
                Filter
            </button>

            <button class="btn btn-light px-3 border rounded-md btn-sm" type="button" id="btn-reset">
                Reset
            </button>
        </div>
        <table id="users-table" class="w-full table-auto">
            <thead>
                <tr>
                    <th>NIK</th>
                    <th>Name</th>
                    <th>Email</th>
                    {{-- <th>Roles</th> --}}
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be populated by DataTables -->
            </tbody>
        </table>
    </div>
    {{-- </div> --}}

    @push('js')
        <!-- DataTables CSS and JS -->
        <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script>
            $(document).ready(function() {
                const table  = $('#users-table').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: false,
                    ajax: {
                        url: '{{ route('dashboard.admin.cek-user.datatable') }}', // URL endpoint untuk mengambil data
                        type: 'GET',
                        data: function (d) {
                            d.email  = $('#custom-search').val();
                        }
                    },
                    columnDefs: [
                        {
                            targets: '_all',
                            className: 'text-center'
                        }
                    ],
                    columns: [
                        { data: 'nik', name: 'nik' },
                        { data: 'name', name: 'name' },
                        { data: 'email', name: 'email' },
                        // { data: 'roles', name: 'roles' },
                        { data: 'action', name: 'action', orderable: false, searchable: false }
                    ]
                });

                $('#btn-filter').on('click', function () {
                    table.draw();
                });
                $('#btn-reset').on('click', function () {
                    $('#custom-search').val('');
                    table.draw();
                });
            });
        </script>
    @endpush

</x-app-layout>
