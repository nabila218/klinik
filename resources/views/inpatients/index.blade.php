@extends('layouts.main', ['bgColor' => 'bg-yellow-50', 'headerColor' => 'bg-yellow-100'])

@section('content')
<div class="text-center mb-8">
    <h1 class="text-3xl font-bold text-yellow-600 mb-2">💛 Data Rawat Inap</h1>
    <p class="text-gray-600">Pasien yang sedang dirawat inap di Klinik Sehat</p>
</div>

<div class="flex justify-end mb-4">
    <a href="{{ route('inpatients.create') }}" 
       class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-xl shadow-md transition">
        + Tambah Data
    </a>
</div>

<div class="overflow-x-auto bg-white rounded-2xl shadow-md">
    <table class="min-w-full border-collapse">
        <thead>
            <tr class="bg-yellow-100 text-yellow-700">
                <th class="px-4 py-2 border-b text-left">Pasien</th>
                <th class="px-4 py-2 border-b text-left">Dokter</th>
                <th class="px-4 py-2 border-b text-left">Penyakit</th>
                <th class="px-4 py-2 border-b text-left">Tanggal Masuk</th>
                <th class="px-4 py-2 border-b text-left">Tanggal Keluar</th>
                <th class="px-4 py-2 border-b text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inpatients as $i)
            <tr class="hover:bg-yellow-50">
                <td class="px-4 py-2 border-b">{{ $i->patient->nama }}</td>
                <td class="px-4 py-2 border-b">{{ $i->doctor->nama }}</td>
                <td class="px-4 py-2 border-b">{{ $i->disease->nama_penyakit }}</td>
                <td class="px-4 py-2 border-b">{{ $i->tanggal_masuk }}</td>
                <td class="px-4 py-2 border-b">{{ $i->tanggal_keluar }}</td>
                <td class="px-4 py-2 border-b text-center space-x-2">
                    <a href="{{ route('inpatients.edit', $i->id) }}" class="text-blue-500 hover:underline">Edit</a>
                    <form action="{{ route('inpatients.destroy', $i->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin mau hapus?')" class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
