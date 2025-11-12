@extends('layouts.main', ['bgColor' => 'bg-pink-50', 'headerColor' => 'bg-pink-100'])
@section('content')
<h1 class="text-3xl font-bold text-pink-700 mb-6 text-center">🧍‍♀️ Data Pasien</h1>

<div class="flex justify-between mb-6">
  <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-blue-600">← Kembali ke Dashboard</a>
  <a href="{{ route('patients.create') }}" class="bg-pink-500 text-white px-4 py-2 rounded-lg hover:bg-pink-600">
    + Tambah Pasien
  </a>
</div>

<table class="min-w-full border border-gray-200 rounded-lg overflow-hidden shadow-sm">
  <thead class="bg-pink-100">
    <tr>
      <th class="px-4 py-2 text-left text-pink-700">Nama</th>
      <th class="px-4 py-2 text-left text-pink-700">Jenis Kelamin</th>
      <th class="px-4 py-2 text-left text-pink-700">Alamat</th>
      <th class="px-4 py-2 text-left text-pink-700">No. Telepon</th>
      <th class="px-4 py-2 text-center text-pink-700">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($patients as $p)
      <tr class="border-t hover:bg-pink-50">
        <td class="px-4 py-2">{{ $p->nama }}</td>
        <td class="px-4 py-2">{{ $p->jenis_kelamin }}</td>
        <td class="px-4 py-2">{{ $p->alamat }}</td>
        <td class="px-4 py-2">{{ $p->no_telp ?? '-' }}</td>
        <td class="px-4 py-2 text-center">
          <a href="{{ route('patients.edit', $p->id) }}" class="text-pink-500 hover:underline mr-2">Edit</a>
          <form action="{{ route('patients.destroy', $p->id) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button class="text-red-500 hover:underline" onclick="return confirm('Hapus pasien ini?')">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="5" class="text-center py-4 text-gray-500">Belum ada data pasien.</td>
      </tr>
    @endforelse
  </tbody>
</table>
@endsection
