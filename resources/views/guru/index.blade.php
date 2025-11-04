<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Guru') }}
        </h2>
    </x-slot>

    <div class="container-fluid mt-4">
        <h2 class="mb-3">Daftar Guru</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ url('guru/create') }}" class="btn btn-primary mb-3" style="float: right;">Tambah Guru</a>

        <table id="slideTable" class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Id Guru</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($guru as $row)
                <tr>
                    <td>{{ $row->id_guru }}</td>
                    <td>{{ $row->nama_guru }}</td>
                    <td>{{ $row->nip }}</td>
                    <td>{{ $row->email }}</td>
                    <td>{{ $row->no_hp }}</td>
                    <td>{{ $row->alamat }}</td>
                    <td>
                        <a href="{{ url('guru/'.$row->id_guru.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('guru/'.$row->id_guru) }}" method="POST" style="display:inline;">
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
