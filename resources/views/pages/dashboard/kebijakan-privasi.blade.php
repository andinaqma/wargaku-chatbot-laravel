@extends('pages.dashboard.layout-public.app')

@section('style')
    <style>
        .wargaku-page-banner {
            display: inline-block;
            background: linear-gradient(135deg, #a3181f, #96272c);
            padding: 14px 32px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .wargaku-page-banner h1 {
            margin: 0;
            color: #ffffff;
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .wargaku-content-card {
            border: 1px solid #e4e6ef;
            border-radius: 14px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }
    </style>
@endsection

@section('content-public')
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row my-5 justify-content-center">
            <div class="col-lg-10">

                {{-- Banner judul halaman --}}
                <div class="wargaku-page-banner mb-4">
                    <h1>Kebijakan Privasi</h1>
                </div>

                {{-- Kartu kebijakan privasi --}}
                @include('components.kebijakan-privasi-card')

            </div>
        </div>
    </div>
@endsection