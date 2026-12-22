<div class="cms-fields">
    <label>
        Nama
        <input name="name" value="{{ $account?->name }}" required maxlength="100">
    </label>
    <label>
        Email
        <input type="email" name="email" value="{{ $account?->email }}" required maxlength="255" autocomplete="off">
    </label>
    <label>
        Status
        <select name="is_active">
            <option value="1" @selected($account?->is_active ?? true)>Aktif</option>
            <option value="0" @disabled($account?->is(auth()->user())) @selected($account && ! $account->is_active)>Nonaktif</option>
        </select>
    </label>
    <label>
        Kata sandi {{ $account ? 'baru (opsional)' : '' }}
        <input name="password" type="password" minlength="12" autocomplete="new-password" @required(! $account)>
        <small>Minimal 12 karakter, mengandung huruf dan angka.</small>
    </label>
    <label>
        Ulangi kata sandi
        <input name="password_confirmation" type="password" minlength="12" autocomplete="new-password" @required(! $account)>
    </label>
</div>
