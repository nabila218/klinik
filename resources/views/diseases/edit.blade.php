@extends('layouts.main', ['bgColor' => 'bg-violet-50', 'headerColor' => 'bg-violet-400'])

@section('content')
<div class="max-w-xl mx-auto bg-white shadow-lg rounded-2xl p-8">
  <h1 class="text-2xl font-bold text-violet-600 mb-6 text-center">🩷 Edit Penyakit</h1>

  <form action="{{ route('diseases.update', $disease->id) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
      <label class="block text-gray-600 mb-1">Nama Penyakit</label>
      <input type="text" name="nama_penyakit" value="{{ $disease->nama_penyakit }}"
             class="w-full border border-violet-200 focus:ring-violet-400 focus:border-violet-400 rounded-xl p-2" required>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Deskripsi</label>
      <textarea name="deskripsi" rows="3"
                class="w-full border border-violet-200 focus:ring-violet-400 focus:border-violet-400 rounded-xl p-2">{{ $disease->deskripsi }}</textarea>
    </div>

    <div class="flex justify-between mt-6">
      <a href="{{ route('diseases.index') }}" 
         class="text-sm text-gray-500 hover:text-violet-600">← Kembali</a>
      <button type="submit" 
              class="bg-violet-400 hover:bg-violet-500 text-white px-4 py-2 rounded-xl shadow transition">
        Update
      </button>
    </div>
  </form>
</div>
@endsection
