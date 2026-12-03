@extends('admin.layout')
@section('title', 'Akun')
@section('content')
  <div class="head">
    <div>
      <h1>Akun admin</h1>
      <p>Ganti email login atau password Anda.</p>
    </div>
  </div>
  <form method="POST" action="{{ route('admin.account.update') }}" class="card" style="max-width:520px">
    @csrf @method('PUT')
    <div class="field">
      <label for="email">Email login</label>
      <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="@error('email') is-invalid @enderror" required>
      @error('email')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="field">
      <label for="password">Password baru</label>
      <input id="password" type="password" name="password" autocomplete="new-password" class="@error('password') is-invalid @enderror">
      <div class="hint">Kosongkan jika tidak ingin mengganti. Minimal 8 karakter.</div>
      @error('password')<div class="error">{{ $message }}</div>@enderror
    </div>
    <div class="field">
      <label for="password_confirmation">Ulangi password baru</label>
      <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
    </div>
    <div class="field">
      <label for="current_password">Password saat ini*</label>
      <input id="current_password" type="password" name="current_password" autocomplete="current-password" class="@error('current_password') is-invalid @enderror" required>
      <div class="hint">Wajib diisi untuk menyimpan perubahan.</div>
      @error('current_password')<div class="error">{{ $message }}</div>@enderror
    </div>
    <button class="btn btn-dark" type="submit">Simpan</button>
  </form>
@endsection
