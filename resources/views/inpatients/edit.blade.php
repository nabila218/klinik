@extends('layouts.main', ['bgColor' => 'bg-yellow-50', 'headerColor' => 'bg-yellow-400'])

@section('content')
<div class="max-w-xl mx-auto bg-white shadow-lg rounded-2xl p-8">
  <h1 class="text-2xl font-bold text-yellow-600 mb-6 text-center">💛 Edit Rawat Inap</h1>

  <form action="{{ route('inpatients.update', $inpatient->id) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
      <label class="block text-gray-600 mb-1">Pasien</label>
      <select name="patient_id" class="w-full border border-yellow-200 focus:ring-yellow-400 focus:border-yellow-400 rounded-xl p-2" required>
        @foreach($patients as $p)
          <option value="{{ $p->id }}" {{ $p->id == $inpatient->patient_id ? 'selected' : '' }}>
            {{ $p->nama }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Dokter</label>
      <select name="doctor_id" class="w-full border border-yellow-200 focus:ring-yellow-400 focus:border-yellow-400 rounded-xl p-2" required>
        @foreach($doctors as $d)
          <option value="{{ $d->id }}" {{ $d->id == $inpatient->doctor_id ? 'selected' : '' }}>
            {{ $d->nama }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Tanggal Masuk</label>
      <input type="date" name="tanggal_masuk" value="{{ $inpatient->tanggal_masuk }}"
             class="w-full border border-yellow-200 focus:ring-yellow-400 focus:border-yellow-400 rounded-xl p-2" required>
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Tanggal Keluar</label>
      <input type="date" name="tanggal_keluar" value="{{ $inpatient->tanggal_keluar }}"
             class="w-full border border-yellow-200 focus:ring-yellow-400 focus:border-yellow-400 rounded-xl p-2">
    </div>

    <div>
      <label class="block text-gray-600 mb-1">Kamar</label>
      <input type="text" name="kamar" value="{{ $inpatient->kamar }}"
             class="w-full border border-yellow-200 focus:ring-yellow-400 focus:border-yellow-400 rounded-xl p-2" required>
    </div>

    <div class="flex justify-between mt-6">
      <a href="{{ route('inpatients.index') }}" class="text-sm text-gray-500 hover:text-yellow-600">← Kembali</a>
      <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-xl shadow transition">
        Update
      </button>
    </div>
  </form>
</div>
@endsection
