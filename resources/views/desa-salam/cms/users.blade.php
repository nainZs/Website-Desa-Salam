@extends('desa-salam.cms.layout')
@section('content')
<section class="cms-panel"><h2>Akun admin</h2><p>Semua admin aktif memiliki akses yang sama, termasuk untuk mengelola akun lain. Gunakan satu akun per petugas. Kosongkan kolom kata sandi jika tidak ingin mengubahnya.</p></section>
@foreach($users as $account)<details class="cms-panel"><summary>{{ $account->name }} @if($account->is(auth()->user()))(Anda)@endif · {{ $account->is_active?'Aktif':'Nonaktif' }}</summary>
<form method="post" action="{{ route('admin.users.update',$account) }}">@csrf @method('PUT')@include('desa-salam.cms.user-fields',['account'=>$account])<button type="submit" class="button button-primary">Simpan akun</button></form></details>@endforeach
<section class="cms-panel"><h2>Tambah admin</h2><form method="post" action="{{ route('admin.users.store') }}">@csrf @include('desa-salam.cms.user-fields',['account'=>null])<button type="submit" class="button button-primary">Buat akun</button></form></section>
@endsection
