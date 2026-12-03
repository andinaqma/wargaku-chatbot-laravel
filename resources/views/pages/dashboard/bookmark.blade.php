@extends('pages.dashboard.layout-public.app')

@section('style')
    <style>
        /* Scrollbar tipis & transparan buat box deskripsi -- sama kayak di
               halaman utama (Layanan Wargaku), biar konsisten */
        .desc-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(0, 0, 0, 0.18) transparent;
        }

        .desc-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .desc-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .desc-scroll::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.18);
            border-radius: 9999px;
        }

        .desc-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.32);
        }

        /* Card layanan: scale up pas di-hover -- sama kayak di halaman utama */
        .hover-scale {
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .hover-scale:hover {
            transform: scale(1.045);
            box-shadow: 0 10px 25px -8px rgba(0, 0, 0, .18);
        }

        /* Tombol unbookmark di pojok kanan atas card */
        .btn-unbookmark {
            position: absolute;
            top: 1.6rem;
            right: 2rem;
            background: transparent;
            border: 0;
            cursor: pointer;
            z-index: 10;
        }

        .btn-unbookmark i {
            color: #4B5563;
            font-size: 1.4rem;
            transition: color .2s ease, transform .2s ease;
        }

        .btn-unbookmark:hover i {
            color: #DC2626;
            transform: scale(1.1);
        }

        /* Animasi saat card dihapus dari daftar */
        .event_outer.removing {
            opacity: 0;
            transform: scale(0.9);
            transition: opacity .25s ease, transform .25s ease;
        }
    </style>
@endsection

@section('content-public')
    <section class="bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <h2 class="mb-8 text-center text-2xl font-bold text-black-2 sm:text-3xl">Bookmark</h2>
            <p id="empty-bookmark-msg" class="text-center text-sm text-body"
                style="{{ count($bookmarks) === 0 ? '' : 'display:none;' }}"> Belum ada layanan yang di-bookmark.</p>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3" id="card-app"
                style="{{ count($bookmarks) === 0 ? 'display:none;' : '' }}">
                @foreach ($bookmarks as $item)
                    @php
                        $app = $item['application'][0];
                        $category = $app['applicationCategory'];
                    @endphp
                    <div class="event_outer" data-app-id="{{ $app['id'] }}">
                        {!! $app['auth_url'] !!}
                        <div class="hover-scale relative flex h-full items-start gap-4 rounded-3xl p-4"
                            style="background-color: {{ $category->bg_color }}1A; border: 1.5px solid {{ $category->bg_color }}66;">
                            <span
                                class="absolute -top-3 right-4 rounded-full px-3 py-1 text-[11px] font-bold text-white shadow-sm"
                                style="background-color: {{ $category->bg_color }}">{{ $category->name }}</span>
                            <button type="button" class="btn-unbookmark" data-id="{{ $app['id'] }}"
                                title="Hapus dari bookmark">
                                <i class="fa-solid fa-bookmark"></i>
                            </button>
                            <div class="flex h-32 w-32 shrink-0 items-center justify-center rounded-xl bg-white">
                                <img src="{{ url($app['image']) }}" alt=""
                                    style="max-height:96px; max-width:96px; object-fit:contain;">
                            </div>
                            <div style="min-width:0; flex:1; padding-right:2.75rem;">
                                <h4 class="mb-2 text-base font-bold text-black-2">{{ $app['name'] }}</h4>
                                <p class="desc-scroll mb-0 text-xs text-body"
                                    style="max-height:80px; overflow-y:auto; padding-right:4px;">
                                    {{ $app['description'] }}</p>
                            </div>
                        </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@section('script')
<script>
    $(document).ready(function () {
        $('#card-app').on('click', '.btn-unbookmark', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const $btn = $(this);
            const $card = $btn.closest('.event_outer');
            const applicationId = $btn.data('id');

            if (!confirm('Hapus layanan ini dari bookmark?')) {
                return;
            }

            $btn.prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: '{{ route('unsetBookmark') }}',
                data: {
                    application_id: applicationId,
                    _token: $('meta[name="csrf-token"]').attr('content'),
                },
                success: function (response) {
                    if (response.success) {
                        $card.addClass('removing');
                        setTimeout(function () {
                            $card.remove();
                            if ($('#card-app .event_outer').length === 0) {
                                $('#card-app').hide();
                                $('#empty-bookmark-msg').show();
                            }
                        }, 250);
                    } else {
                        alert(response.message || 'Gagal menghapus bookmark.');
                        $btn.prop('disabled', false);
                    }
                },
                error: function () {
                    alert('Terjadi kesalahan saat menghapus bookmark.');
                    $btn.prop('disabled', false);
                },
            });
        });
    });
</script>
@endsection