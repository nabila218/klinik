@extends('layouts.main', ['bgColor' => 'bg-orange-50', 'headerColor' => 'bg-orange-100'])

@section('content')
<div class="text-center mb-8">
    <h1 class="text-3xl font-bold text-orange-600 mb-2">🧡 Data Rawat Jalan</h1>
    <p class="text-gray-600">Pasien yang menjalani rawat jalan di Klinik Sehat</p>
</div>

<div class="flex justify-end mb-4">
    <a href="{{ route('outpatients.create') }}" 
       class="bg-orange-400 hover:bg-orange-500 text-white px-4 py-2 rounded-xl shadow-md transition">
        + Tambah Data
    </a>
</div>

<div class="overflow-x-auto bg-white rounded-2xl shadow-md">
    <table class="min-w-full border-collapse">
        <thead>
            <tr class="bg-orange-100 text-orange-700">
                <th class="px-4 py-2 border-b text-left">Pasien</th>
                <th class="px-4 py-2 border-b text-left">Dokter</th>
                <th class="px-4 py-2 border-b text-left">Penyakit</th>
                <th class="px-4 py-2 border-b text-left">Tanggal</th>
                <th class="px-4 py-2 border-b text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($outpatients as $o)
            <tr class="hover:bg-orange-50">
                <td class="px-4 py-2 border-b">{{ $o->patient->nama }}</td>
                <td class="px-4 py-2 border-b">{{ $o->doctor->nama }}</td>
                <td class="px-4 py-2 border-b">{{ $o->disease->nama_penyakit }}</td>
                <td class="px-4 py-2 border-b">{{ $o->tanggal_kunjungan }}</td>
                <td class="px-4 py-2 border-b text-center space-x-2">
                    <a href="{{ route('outpatients.edit', $o->id) }}" class="text-blue-500 hover:underline">Edit</a>
                    <form action="{{ route('outpatients.destroy', $o->id) }}" method="POST" class="inline">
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
