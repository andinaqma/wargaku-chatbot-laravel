<div class="d-flex gap-1">

    {{-- Detail --}}
    @if (is_null($row->email_verified_at))
        <x-users.verifikasi-email
            :modalId="'modal_verif_'.$row->id"
            :rowId="$row->id"
            :email="$row->email"
            title="Verifikasi Email"
        />
    @endif

    {{-- Reset Password --}}
    @if ($row->deleted_at)
        <x-users.aktivasi-user
            :modalId="'modal_aktivasi_'.$row->id"
            :rowId="$row->id"
            :name="$row->name"
            title="Aktivasi User"
        />
    @endif
    
</div>

<div class="d-flex gap-1">

    {{-- Detail --}}
    @if ($row->email_verified_at && $row->deleted_at)
        <span class="text-danger"><small>Email anda telah terverifikasi</span>
    @endif

    {{-- Reset Password --}}
    @if (is_null($row->email_verified_at) && is_null($row->deleted_at))
        <span class="text-danger"><small>Akun anda telah teraktivasi</span>
    @endif
    
    @if ($row->email_verified_at && is_null($row->deleted_at))
        <span class="text-danger"><small>Email anda telah terverifikasi <br> Akun anda telah teraktivasi</span>
    @endif
</div>

