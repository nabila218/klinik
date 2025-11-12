@extends('layouts.main', ['bgColor' => 'bg-orange-50', 'headerColor' => 'bg-orange-400'])

@section('content')
<div class="max-w-xl mx-auto bg-white shadow-lg rounded-2xl p-8">
  <h1 class="text-2xl font-bold text-orange-600 mb-6 text-center">🧡 Tambah Rawat Jalan</h1>

  <form action="{{ route('outpatients.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
      <label class="block text-gray-600 mb-1">Pasien</label>
      <select name="patient_id" class="w-full border border-orange-200 focus:ring-orange-400 focus:border-orange-400 rounded-xl p-2" required>
        <option value="">-- Pilih Pasien --</option>
        @foreach($patients as $p)
          <option value="{{ $p->id }}">{{ $p->nama }}</option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Dokter</label>
      <select name="doctor_id" class="w-full border border-orange-200 focus:ring-orange-400 focus:border-orange-400 rounded-xl p-2" required>
        <option value="">-- Pilih Dokter --</option>
        @foreach($doctors as $d)
          <option value="{{ $d->id }}">{{ $d->nama }}</option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Penyakit</label>
      <select name="disease_id" class="w-full border border-orange-200 focus:ring-orange-400 focus:border-orange-400 rounded-xl p-2" required>
        <option value="">-- Pilih Penyakit --</option>
        @foreach($diseases as $dis)
          <option value="{{ $dis->id }}">{{ $dis->nama_penyakit }}</option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Tanggal Kunjungan</label>
      <input type="date" name="tanggal_kunjungan"
             class="w-full border border-orange-200 focus:ring-orange-400 focus:border-orange-400 rounded-xl p-2" required>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Catatan</label>
      <textarea name="catatan" rows="3"
                class="w-full border border-orange-200 focus:ring-orange-400 focus:border-orange-400 rounded-xl p-2"
                placeholder="Tulis catatan dokter..."></textarea>
    </div>

    <div class="flex justify-between mt-6">
      <a href="{{ route('outpatients.index') }}" class="text-sm text-gray-500 hover:text-orange-600">← Kembali</a>
      <button type="submit" class="bg-orange-400 hover:bg-orange-500 text-white px-4 py-2 rounded-xl shadow transition">
        Simpan
      </button>
    </div>
  </form>
</div>
@endsection
