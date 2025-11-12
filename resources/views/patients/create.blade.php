@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white p-8 rounded-2xl shadow-lg">
  <h2 class="text-2xl font-bold text-center mb-6 text-pink-600">
    ❤️ Tambah Pasien
  </h2>

  <form action="{{ route('patients.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
      <label class="block font-medium text-gray-700">Nama Pasien</label>
      <input type="text" name="nama" class="w-full p-2 border rounded-lg" placeholder="Nama lengkap pasien" required>
    </div>

    <div>
      <label class="block font-medium text-gray-700">Jenis Kelamin</label>
      <select name="jenis_kelamin" class="w-full p-2 border rounded-lg">
        <option value="Perempuan">Perempuan</option>
        <option value="Laki-laki">Laki-laki</option>
      </select>
    </div>

    <div>
      <label class="block font-medium text-gray-700">Alamat</label>
      <input type="text" name="alamat" class="w-full p-2 border rounded-lg" placeholder="Alamat pasien" required>
    </div>

    <div>
      <label class="block font-medium text-gray-700">No. Telepon</label>
      <input type="text" name="no_telp" class="w-full p-2 border rounded-lg" placeholder="Contoh: 0812xxxxxxx">
    </div>

    <div class="flex justify-between mt-4">
      <a href="{{ route('patients.index') }}" class="text-gray-500 hover:text-pink-500">← Kembali</a>
      <button type="submit" class="bg-pink-500 text-white px-4 py-2 rounded-lg hover:bg-pink-600">Simpan</button>
    </div>
  </form>
</div>
@endsection
