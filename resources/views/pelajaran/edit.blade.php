<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Data Pelajaran') }}
    </h2>
  </x-slot>

  <div class="container mt-4">
    <h2 class="mb-3">Edit Pelajaran</h2>
    <form action="{{ url('pelajaran/' .$pelajaran->id_pelajaran) }}" method="post" enctype="multipart/form-data" class="mb-4">
      @method('put')
      {{ csrf_field() }}

      <div class="mb-3">
        <label for="nama_pelajaran" class="form-label">Nama Pelajaran</label>
        <input type="text" name="nama_pelajaran" class="form-control" value="{{ $pelajaran->nama_pelajaran }}" required>
      </div>

      <div class="mb-3">
        <label for="kode_pelajarn" class="form-label">Kode Pelajaran</label>
        <input type="number" name="kode_pelajaran" class="form-control" value="{{ $pelajaran->kode_pelajaran }}" required>
      </div>

      <div class="mb-3">
          <label for="id_guru" class="form-label">Guru ID</label>
          <select class="form-select form-select-lg" name="id_guru" id="id_guru">
            <option value="{{ $pelajaran->id_guru }}">{{ $pelajaran->id_guru }}</option>
            @foreach($guru as $row)
            <option value="{{ $row->id_guru }}">{{ $row->nama_guru }}</option>
            @endforeach
          </select>
        </div>

      <button type="submit" class="btn btn-success">Update</button>
      <a href="{{ url('pelajaran') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</x-app-layout>