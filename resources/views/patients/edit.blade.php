@extends('layouts.main', ['bgColor' => 'bg-pink-50', 'headerColor' => 'bg-pink-100'])

@section('content')
<div class="max-w-xl mx-auto bg-white shadow-lg rounded-2xl p-8">
  <h1 class="text-2xl font-bold text-pink-600 mb-6 text-center">💗 Edit Pasien</h1>

  <form action="{{ route('patients.update', $patient->id) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
      <label class="block text-gray-600 mb-1">Nama Pasien</label>
      <input type="text" name="nama" value="{{ $patient->nama }}"
             class="w-full border border-pink-200 focus:ring-pink-400 focus:border-pink-400 rounded-xl p-2" required>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Alamat</label>
      <input type="text" name="alamat" value="{{ $patient->alamat }}"
             class="w-full border border-pink-200 focus:ring-pink-400 focus:border-pink-400 rounded-xl p-2" required>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">No. Telepon</label>
      <input type="text" name="no_telp" value="{{ $patient->no_telp }}"
             class="w-full border border-pink-200 focus:ring-pink-400 focus:border-pink-400 rounded-xl p-2">
    </div>

    <div class="flex justify-between mt-6">
      <a href="{{ route('patients.index') }}" 
         class="text-sm text-gray-500 hover:text-pink-600">← Kembali</a>
      <button type="submit" 
              class="bg-pink-400 hover:bg-pink-500 text-white px-4 py-2 rounded-xl shadow transition">
        Update
      </button>
    </div>
  </form>
</div>
@endsection
