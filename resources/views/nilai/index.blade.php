<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Nilai') }}
        </h2>
    </x-slot>

    <div class="container-fluid mt-4">
        <h2 class="mb-3">Daftar Nilai</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ url('nilai/create') }}" class="btn btn-primary mb-3" style="float: right;">Tambah nilai</a>

        <table id="slideTable" class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Id Nilai</th>
                    <th>Nama Siswa</th>
                    <th>Nama Guru</th>
                    <th>Nama Pelajaran</th>
                    <th>Nilai Tugas</th>
                    <th>Nilai UTS</th>
                    <th>Nilai UAS</th>
                    <th>Nilai Akhir</th>
                    <th>Semester</th>
                    <th>Tahun Ajar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($nilai as $row)
                <tr>
                    <td>{{ $row->id_nilai }}</td>
                    <td>{{ $row->siswa->nama_siswa ?? 'Tidak ditemukan' }}</td>
                    <td>{{ $row->guru->nama_guru }}</td>
                    <td>{{ $row->pelajaran->nama_pelajaran }}</td>
                    <td>{{ $row->nilai_tugas }}</td>
                    <td>{{ $row->nilai_uts }}</td>
                    <td>{{ $row->nilai_uas }}</td>
                    <td>{{ number_format(($row->nilai_tugas + $row->nilai_uts + $row->nilai_uas) / 3, 2) }}
                    </td> <!-- Kolom rata-rata --> </td>
                    <td>{{ $row->semester }}</td>
                    <td>{{ $row->tahun_ajaran }}</td>   
                    <td>
                        <a href="{{ url('nilai/'.$row->id_nilai.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('nilai/'.$row->id_nilai) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-app-layout>
