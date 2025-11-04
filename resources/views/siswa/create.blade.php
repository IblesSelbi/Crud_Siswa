<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Tambah Data Siswa') }}
    </h2>
  </x-slot>

  <div class="container fluid mt-3">
    <h2>Tambah Data Siswa</h2>

    <form action="{{ route('siswa.store') }}" method="POST" class="mb-3">
      @csrf

      <div class="mb-3">
        <label for="nama_siswa" class="form-label">Nama Siswa</label>
        <input type="text" name="nama_siswa" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="nis" class="form-label">NIS</label>
        <input type="number" name="nis" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" id="kelamin" class="form-control">
        <option value="L">L</option>
        <option value="P">P</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="kelas" class="form-label">Kelas</label>
        <input type="text" name="kelas" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</x-app-layout>