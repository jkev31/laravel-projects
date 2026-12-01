<!DOCTYPE html>
<html>
<head><title>Edit Karyawan</title></head>
<body>
    <h1>Edit Karyawan</h1>
    <form action="{{ route('employees.update', $employee) }}" method="POST">
        @csrf
        @method('PUT')
        <p><input type="text" name="nama" value="{{ old('nama', $employee->nama) }}" required></p>
        <p><textarea name="alamat">{{ old('alamat', $employee->alamat) }}</textarea></p>
        <p><input type="text" name="telp" value="{{ old('telp', $employee->telp) }}" required></p>
        <p><input type="text" name="jabatan" value="{{ old('jabatan', $employee->jabatan) }}" required></p>
        <button type="submit">Update</button>
    </form>
</body>
</html>