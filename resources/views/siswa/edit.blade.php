<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Data siswa') }}
    </h2>
  </x-slot>

  <div class="container mt-4">
    <h2 class="mb-3">Edit Siswa</h2>
    <form action="{{ url('siswa/' .$siswa->id_siswa) }}" method="post" enctype="multipart/form-data" class="mb-4">
      @method('put')
      {{ csrf_field() }}

      <div class="mb-3">
        <label for="nama_siswa" class="form-label">Nama Siswa</label>
        <input type="text" name="nama_siswa" class="form-control" value="{{ $siswa->nama_siswa }}" required>
      </div>

      <div class="mb-3">
        <label for="nis" class="form-label">NIS</label>
        <input type="number" name="nis" class="form-control" value="{{ $siswa->nis }}" required>
      </div>

      <div class="mb-3">
        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" id="kelamin" class="form-control" value="{{ $siswa->jenis_kelamin }}" required>>
        <option value="L">L</option>
        <option value="P">P</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="kelas" class="form-label">Kelas</label>
        <input type="text" name="kelas" class="form-control" value="{{ $siswa->kelas }}" required>
      </div>

      <button type="submit" class="btn btn-success">Update</button>
      <a href="{{ url('siswa') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</x-app-layout>