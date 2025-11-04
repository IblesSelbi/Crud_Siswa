<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Siswa') }}
        </h2>
    </x-slot>

    <div class="container-fluid mt-4">
        <h2 class="mb-3">Daftar Siswa</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ url('siswa/create') }}" class="btn btn-primary mb-3" style="float: right;">Tambah Siswa</a>

        <table id="slideTable" class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Id Siswa</th>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Jenis Kelamin</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswa as $row)
                <tr>
                    <td>{{ $row->id_siswa }}</td>
                    <td>{{ $row->nama_siswa }}</td>
                    <td>{{ $row->nis }}</td>
                    <td>{{ $row->jenis_kelamin }}</td>
                    <td>{{ $row->kelas }}</td>
                    <td>
                        <a href="{{ url('siswa/'.$row->id_siswa.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('siswa/'.$row->id_siswa) }}" method="POST" style="display:inline;">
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
