<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Sparepart') }}
        </h2>
    </x-slot>

    <div class="container-fluid mt-4">
        <h2 class="mb-3">Daftar Sparepart</h2>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ url('pelajaran/create') }}" class="btn btn-primary mb-3" style="float: right;">Tambah Pelajaran</a>

        <table id="slideTable" class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Pelajaran ID</th>
                    <th>Nama Pelajaran</th>
                    <th>Kode Pelajaran</th>
                    <th>Guru ID</th>    
                    <th>Nama Guru</th>    
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pelajaran as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->id_pelajaran }}</td>
                    <td>{{ $row->nama_pelajaran }}</td>
                    <td>{{ $row->kode_pelajaran }}</td>
                    <td>{{ $row->id_guru }}</td>
                    <td>{{ $row->guru->nama_guru }}</td>
                    <td>
                        <a href="{{ url('pelajaran/'.$row->id_pelajaran.'/edit') }}"
                            class="btn btn-warning btn-sm">Edit</a>

                        <form
                            action="{{ url('pelajaran/'.$row->id_pelajaran) }}"
                            method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-app-layout>