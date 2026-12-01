<!DOCTYPE html>
<html>
<head><title>Daftar Karyawan</title></head>
<body>
    <h1>Daftar Karyawan</h1>
    <a href="{{ route('employees.create') }}">+ Tambah Karyawan</a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telp</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->nama }}</td>
                <td>{{ $employee->alamat ?? '-' }}</td>
                <td>{{ $employee->telp }}</td>
                <td>{{ $employee->jabatan }}</td>
                <td>
                    <a href="{{ route('employees.edit', $employee) }}">Edit</a>
                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus data karyawan ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $employees->links() }}
</body>
</html>