<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Data Guru') }}
    </h2>
  </x-slot>

  <div class="container">
    <h2>Edit Guru</h2>
    <form action="{{ url('guru/ ' .$guru->id_guru) }}" method="post" enctype="multipart/form-data">
      @method('put')
      {{ csrf_field() }}

      <div class="mb-3">
        <label for="id_guru" class="form-label">Id Guru</label>
        <input type="number" name="id_guru" class="form-control" value="{{ $guru->id_guru }}" readonly>
      </div>

      <div class="mb-3">
        <label for="nama_guru" class="form-label">Nama Guru</label>
        <input type="text" name="nama_guru" class="form-control" value="{{ $guru->nama_guru }}" required>
      </div>

      <div class="mb-3">
        <label for="nip" class="form-label">NIP</label>
        <input type="number" name="nip" class="form-control" value="{{ $guru->nip }}" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="text" name="email" class="form-control" value="{{ $guru->email }}" required>
      </div>

      <div class="mb-3">
        <label for="no_hp" class="form-label">No HP</label>
        <input type="text" name="no_hp" class="form-control" value="{{ $guru->no_hp }}" required>
      </div>

      <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <input type="text" name="no_hp" class="form-control" value="{{ $guru->no_hp }}" required>
      </div>

      <button type="submit" class="btn btn-success">Update</button>
      <a href="{{ url('guru') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</x-app-layout>