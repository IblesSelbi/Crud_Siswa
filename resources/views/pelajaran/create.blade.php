<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Tambah Data Pelajaran') }}
    </h2>
  </x-slot>

  <div class="container fluid mt-3">
    <h2>Tambah Data Pelajaran</h2>

    <form action="{{ route('pelajaran.store') }}" method="POST" class="mb-3">
      @csrf

      <div class="mb-3">
        <label for="nama_pelajaran" class="form-label">Nama Pelajaran</label>
        <input type="text" name="nama_pelajaran" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="kode_pelajaran" class="form-label">Kode Pelajaran</label>
        <input type="number" name="kode_pelajaran" class="form-control" required>
      </div>

      <div class="mb-3">
          <label for="id_guru" class="form-label">Id Guru</label>
          <select class="form-select form-select-lg" name="id_guru" id="id_guru">
            @foreach($guru as $row)
              <option value="{{ $row->id_guru }}">{{ $row->nama_guru }}</option>
            @endforeach
          </select>
        </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('pelajaran.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</x-app-layout>