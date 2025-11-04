<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Tambah Data Nilai') }}
    </h2>
  </x-slot>

  <div class="container fluid mt-3">
    <h2>Tambah Data Nilai</h2>

    <form action="{{ route('nilai.store') }}" method="POST" class="mb-3">
      @csrf

      <div class="mb-3">
          <label for="id_siswa" class="form-label">Id Siswa</label>
          <select class="form-select form-select-lg" name="id_siswa" id="id_siswa">
            @foreach($siswa as $row)
              <option value="{{ $row->id_siswa }}">{{ $row->nama_siswa }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
            <label for="id_guru" class="form-label">Id Guru</label>
            <select class="form-select form-select-lg" name="id_guru" id="id_guru">
              @foreach($guru as $row)
                <option value="{{ $row->id_guru }}">{{ $row->nama_guru }}</option>
              @endforeach
            </select>
          </div>

        <div class="mb-3">
          <label for="id_pelajaran" class="form-label">Id Pelajaran</label>
          <select class="form-select form-select-lg" name="id_pelajaran" id="id_pelajaran">
            @foreach($pelajaran as $row)
              <option value="{{ $row->id_pelajaran }}">{{ $row->nama_pelajaran }}</option>
            @endforeach
          </select>
       </div>

      <div class="mb-3">
        <label for="nilai_tugas" class="form-label">Nilai Tugas</label>
        <input type="number" name="nilai_tugas" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="nilai_uts" class="form-label">Nilai UTS</label>
        <input type="number" name="nilai_uts" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="nilai_uas" class="form-label">Nilai UAS</label>
        <input type="number" name="nilai_uas" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="semester" class="form-label">Semester</label>
        <select name="semester" id="semester" class="form-control">
          <option value="ganjil">Ganjil</option>
          <option value="genap">Genap</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
        <input type="text" name="tahun_ajaran" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</x-app-layout>