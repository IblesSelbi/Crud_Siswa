<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Tambah Data Guru') }}
    </h2>
  </x-slot>

  <div class="container fluid mt-3">
    <h2>Tambah Data Guru</h2>

    <form action="{{ route('guru.store') }}" method="POST" class="mb-3">
      @csrf
      <!-- <div class="mb-3">
        <label for="id_guru" class="form-label">Id Guru</label>
        <input type="number" name="id_guru" class="form-control" required>
      </div> -->

      <div class="mb-3">
        <label for="nama_guru" class="form-label">Nama Guru</label>
        <input type="text" name="nama_guru" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="nip" class="form-label">NIP</label>
        <input type="number" name="nip" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="text" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="no_hp" class="form-label">No HP</label>
        <input type="number" name="no_hp" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <input type="text" name="alamat" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('guru.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</x-app-layout>