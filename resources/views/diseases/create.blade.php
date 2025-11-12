@extends('layouts.main', ['bgColor' => 'bg-violet-50', 'headerColor' => 'bg-violet-100'])

@section('content')
<div class="max-w-xl mx-auto bg-white shadow-lg rounded-2xl p-8">
  <h1 class="text-2xl font-bold text-violet-600 mb-6 text-center">🩷 Tambah Penyakit</h1>

  <form action="{{ route('diseases.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
      <label class="block text-gray-600 mb-1">Nama Penyakit</label>
      <input type="text" name="nama_penyakit" 
             class="w-full border border-violet-200 focus:ring-violet-400 focus:border-violet-400 rounded-xl p-2"
             placeholder="Contoh: Demam Berdarah" required>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Deskripsi</label>
      <textarea name="deskripsi" rows="3"
                class="w-full border border-violet-200 focus:ring-violet-400 focus:border-violet-400 rounded-xl p-2"
                placeholder="Tulis deskripsi penyakit..."></textarea>
    </div>

    <div class="flex justify-between mt-6">
      <a href="{{ route('diseases.index') }}" 
         class="text-sm text-gray-500 hover:text-violet-600">← Kembali</a>
      <button type="submit" 
              class="bg-violet-400 hover:bg-violet-500 text-white px-4 py-2 rounded-xl shadow transition">
        Simpan
      </button>
    </div>
  </form>
</div>
@endsection
