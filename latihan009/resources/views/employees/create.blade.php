<!DOCTYPE html>
<html>
<head><title>Tambah Karyawan</title></head>
<body>
    <h1>Tambah Karyawan</h1>
    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        <p><input type="text" name="nama" placeholder="Nama Karyawan" value="{{ old('nama') }}" required></p>
        <p><textarea name="alamat" placeholder="Alamat">{{ old('alamat') }}</textarea></p>
        <p><input type="text" name="telp" placeholder="Nomor Telepon" value="{{ old('telp') }}" required></p>
        <p><input type="text" name="jabatan" placeholder="Jabatan" value="{{ old('jabatan') }}" required></p>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>