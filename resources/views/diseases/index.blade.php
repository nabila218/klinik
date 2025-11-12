@extends('layouts.main', ['bgColor' => 'bg-violet-50', 'headerColor' => 'bg-violet-100'])

@section('content')
<div class="text-center mb-8">
    <h1 class="text-3xl font-bold text-violet-600 mb-2">🩷 Data Penyakit</h1>
    <p class="text-gray-600">Daftar penyakit yang terdaftar di Klinik Sehat</p>
</div>

<div class="flex justify-end mb-4">
    <a href="{{ route('diseases.create') }}" 
       class="bg-violet-400 hover:bg-violet-500 text-white px-4 py-2 rounded-xl shadow-md transition">
        + Tambah Penyakit
    </a>
</div>

<div class="overflow-x-auto bg-white rounded-2xl shadow-md">
    <table class="min-w-full border-collapse">
        <thead>
            <tr class="bg-violet-100 text-violet-700">
                <th class="px-4 py-2 border-b text-left">Nama Penyakit</th>
                <th class="px-4 py-2 border-b text-left">Deskripsi</th>
                <th class="px-4 py-2 border-b text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($diseases as $d)
            <tr class="hover:bg-violet-50">
                <td class="px-4 py-2 border-b">{{ $d->nama_penyakit }}</td>
                <td class="px-4 py-2 border-b">{{ $d->deskripsi }}</td>
                <td class="px-4 py-2 border-b text-center space-x-2">
                    <a href="{{ route('diseases.edit', $d->id) }}" 
                       class="text-blue-500 hover:underline">Edit</a>
                    <form action="{{ route('diseases.destroy', $d->id) }}" method="POST" 
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Yakin mau hapus?')" 
                                class="text-red-500 hover:underline">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
