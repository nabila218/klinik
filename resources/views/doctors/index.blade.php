@extends('layouts.main', ['bgColor' => 'bg-blue-50', 'headerColor' => 'bg-blue-100'])
@section('content')
<h1 class="text-3xl font-bold text-blue-700 mb-6 text-center">🩺 Data Dokter</h1>

<div class="flex justify-between mb-6">
  <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-blue-600">← Kembali ke Dashboard</a>
  <a href="{{ route('doctors.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
    + Tambah Dokter
  </a>
</div>

<table class="min-w-full border border-gray-200 rounded-lg overflow-hidden shadow-sm">
  <thead class="bg-blue-100">
    <tr>
      <th class="px-4 py-2 text-left text-blue-700">Nama</th>
      <th class="px-4 py-2 text-left text-blue-700">Spesialis</th>
      <th class="px-4 py-2 text-left text-blue-700">No. Telepon</th>
      <th class="px-4 py-2 text-center text-blue-700">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($doctors as $d)
      <tr class="border-t hover:bg-blue-50">
        <td class="px-4 py-2">{{ $d->nama }}</td>
        <td class="px-4 py-2">{{ $d->spesialis }}</td>
        <td class="px-4 py-2">{{ $d->no_telp }}</td>
        <td class="px-4 py-2 text-center">
          <a href="{{ route('doctors.edit', $d->id) }}" class="text-blue-500 hover:underline mr-2">Edit</a>
          <form action="{{ route('doctors.destroy', $d->id) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button class="text-red-500 hover:underline" onclick="return confirm('Yakin mau hapus dokter ini?')">
              Hapus
            </button>
          </form>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="4" class="text-center py-4 text-gray-500">Belum ada data dokter.</td>
      </tr>
    @endforelse
  </tbody>
</table>
@endsection
