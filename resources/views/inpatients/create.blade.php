@extends('layouts.main', ['bgColor' => 'bg-yellow-50', 'headerColor' => 'bg-yellow-400'])

@section('content')
<div class="max-w-xl mx-auto bg-white shadow-lg rounded-2xl p-8">
  <h1 class="text-2xl font-bold text-yellow-600 mb-6 text-center">💛 Tambah Rawat Inap</h1>

  <form action="{{ route('inpatients.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
      <label class="block text-gray-600 mb-1">Pasien</label>
      <select name="patient_id" class="w-full border border-yellow-200 focus:ring-yellow-400 focus:border-yellow-400 rounded-xl p-2" required>
        <option value="">-- Pilih Pasien --</option>
        @foreach($patients as $p)
          <option value="{{ $p->id }}">{{ $p->nama }}</option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Dokter</label>
      <select name="doctor_id" class="w-full border border-yellow-200 focus:ring-yellow-400 focus:border-yellow-400 rounded-xl p-2" required>
        <option value="">-- Pilih Dokter --</option>
        @foreach($doctors as $d)
          <option value="{{ $d->id }}">{{ $d->nama }}</option>
        @endforeach
      </select>
    </div>

    <div>
  <label class="block font-medium text-gray-700">Penyakit</label>
  <select name="disease_id" class="w-full p-2 border rounded-lg">
    @foreach($diseases as $d)
      <option value="{{ $d->id }}">{{ $d->nama_penyakit }}</option>
    @endforeach
  </select>
</div>

    <div>
      <label class="block text-gray-600 mb-1">Tanggal Masuk</label>
      <input type="date" name="tanggal_masuk"
             class="w-full border border-yellow-200 focus:ring-yellow-400 focus:border-yellow-400 rounded-xl p-2" required>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Tanggal Keluar</label>
      <input type="date" name="tanggal_keluar"
             class="w-full border border-yellow-200 focus:ring-yellow-400 focus:border-yellow-400 rounded-xl p-2">
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Kamar</label>
      <input type="text" name="kamar"
             class="w-full border border-yellow-200 focus:ring-yellow-400 focus:border-yellow-400 rounded-xl p-2"
             placeholder="Contoh: Kamar 202B" required>
    </div>

    <div class="flex justify-between mt-6">
      <a href="{{ route('inpatients.index') }}" class="text-sm text-gray-500 hover:text-yellow-600">← Kembali</a>
      <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-xl shadow transition">
        Simpan
      </button>
    </div>
  </form>
</div>
@endsection
