@extends('layouts.main', ['bgColor' => 'bg-blue-50', 'headerColor' => 'bg-blue-400'])

@section('content')
<div class="max-w-xl mx-auto bg-white shadow-lg rounded-2xl p-8">
  <h1 class="text-2xl font-bold text-blue-600 mb-6 text-center">🩵 Tambah Dokter</h1>

  <form action="{{ route('doctors.store') }}" method="POST" class="space-y-4">
    @csrf

    <div>
      <label class="block text-gray-600 mb-1">Nama Dokter</label>
      <input type="text" name="nama"
             class="w-full border border-blue-200 focus:ring-blue-400 focus:border-blue-400 rounded-xl p-2"
             placeholder="Contoh: dr. Budi Setiawan" required>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Spesialis</label>
      <input type="text" name="spesialis"
             class="w-full border border-blue-200 focus:ring-blue-400 focus:border-blue-400 rounded-xl p-2"
             placeholder="Contoh: Penyakit Dalam" required>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">No. Telepon</label>
      <input type="text" name="no_telp"
             class="w-full border border-blue-200 focus:ring-blue-400 focus:border-blue-400 rounded-xl p-2"
             placeholder="Contoh: 0812xxxxxxx">
    </div>

    <div class="flex justify-between mt-6">
      <a href="{{ route('doctors.index') }}" 
         class="text-sm text-gray-500 hover:text-blue-600">← Kembali</a>
      <button type="submit" 
              class="bg-blue-400 hover:bg-blue-500 text-white px-4 py-2 rounded-xl shadow transition">
        Simpan
      </button>
    </div>
  </form>
</div>
@endsection
