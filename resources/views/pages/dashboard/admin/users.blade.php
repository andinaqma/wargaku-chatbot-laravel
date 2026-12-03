<x-app-layout page="Users">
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
        <div>
            <livewire:users-table />
        </div>
    </div>
    </div>

    @push('js')
        <script>
            const dataProvinsi = (userId) => {
                $.ajax({
                    type: "GET",
                    url: "{{ route('source.provinsi') }}",
                    success: function(res) {
                        if (res.status == 200) {
                            $("#provinsi-" + userId).empty();
                            $("#provinsi-" + userId).append(
                                `<option value="" disabled>Pilih Provinsi</option>`
                            );
                            $.each(res.data, function(key, value) {
                                $("#provinsi-" + userId).append(
                                    `<option value="${value['nm_provinsi']}" data-provinsiId="${value['m_provinsi_id']}">${value['nm_provinsi']}</option>`
                                );
                            });
                            $("#provinsi-" + userId).trigger("change"); // Pindah trigger ke luar loop
                        } else {
                            $("#provinsi-" + userId).empty();
                        }
                    }
                });
            }


            const loadRoles = (dataUser,userId) => {
                let userRoles = dataUser.role_id;
                let url = "{{ route('dashboard.admin.users.roles', ['id' => ':userRoles']) }}";
                url = url.replace(':userRoles', userRoles);
                if (userRoles) {
                    $.ajax({
                        url: url,
                        type: "GET",
                        success: function(res) {
                            let data = res.roles;
                            if (res.success == true) {
                                $("#roles-" + userId).empty();
                                $("#roles-" + userId).append(
                                    `<option value="" disabled>- Pilih -</option>`
                                );
                                $.each(data, function(key, value) {
                                    $("#roles-" + userId).append(
                                        `<option value="${value['id']}" ${value['id'] == userRoles ? 'selected' : ''}>${value['name']}</option>`
                                    );
                                });
                            } else {
                                $("#roles-" + userId).empty();
                            }
                        }
                    });
                }
            }
        </script>
    @endpush

</x-app-layout>
