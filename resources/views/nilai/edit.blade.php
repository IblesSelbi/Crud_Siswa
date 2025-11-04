<x-app-layout>

  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Data Nilai') }}
    </h2>
  </x-slot>

  <div class="container mt-4">
    <h2 class="mb-3">Edit Nilai</h2>
    <form action="{{ url('nilai/' .$nilai->id_nilai) }}" method="post" enctype="multipart/form-data" class="mb-4">
      @method('put')
      {{ csrf_field() }}

      
      <div class="mb-3">
        <label for="id_siswa" class="form-label">Id Siswa</label>
        <select class="form-select form-select-lg" name="id_siswa" id="id_siswa">
            <option value="{{ $nilai->id_siswa }}">{{ $nilai->id_siswa }}</option>
            @foreach($siswa as $row)
            <option value="{{ $row->id_siswa }}">{{ $row->nama_siswa }}</option>
            @endforeach
          </select>
        </div>

      <div class="mb-3">
          <label for="id_guru" class="form-label">Id Guru</label>
          <select class="form-select form-select-lg" name="id_guru" id="id_guru">
            <option value="{{ $nilai->id_guru }}">{{ $nilai->id_guru }}</option>
            @foreach($guru as $row)
            <option value="{{ $row->id_guru }}">{{ $row->nama_guru }}</option>
            @endforeach
          </select>
        </div>

      <div class="mb-3">
          <label for="id_pelajaran" class="form-label">Id Pelajaran</label>
          <select class="form-select form-select-lg" name="id_pelajaran" id="id_pelajaran">
            <option value="{{ $nilai->id_pelajaran }}">{{ $nilai->id_pelajaran }}</option>
            @foreach($pelajaran as $row)
            <option value="{{ $row->id_pelajaran }}">{{ $row->nama_pelajaran }}</option>
            @endforeach
          </select>
        </div>
        
        <div class="mb-3">
          <label for="nilai_tugas" class="form-label">Nilai Tugas</label>
          <input type="text" name="nilai_tugas" class="form-control" value="{{ $nilai->nilai_tugas }}" required>
        </div>

        <div class="mb-3">
          <label for="nilai_uts" class="form-label">Nilai UTS</label>
          <input type="text" name="nilai_uts" class="form-control" value="{{ $nilai->nilai_tugas }}" required>
        </div>

        <div class="mb-3">
            <label for="nilai_uas" class="form-label">Nilai UAS</label>
            <input type="text" name="nilai_uas" class="form-control" value="{{ $nilai->nilai_uas }}" required>
        </div>

        <div class="mb-3">
          <label for="semester" class="form-label">Semester</label>
          <select name="semester" id="semester" class="form-control" value="{{ $nilai->semester }}" required>>
          <option value="ganjil">Ganjil</option>
          <option value="genap">Genap</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
          <input type="text" name="tahun_ajaran" class="form-control" value="{{ $nilai->tahun_ajaran }}" required>
      </div>

        <button type="submit" class="btn btn-success">Update</button>
      <a href="{{ url('nilai') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</x-app-layout>