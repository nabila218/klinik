<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Klinik</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-pink-50 min-h-screen flex items-center justify-center">

  <div class="max-w-4xl w-full mx-auto bg-white shadow-lg rounded-3xl p-10 text-center border border-blue-100">
    <h1 class="text-4xl font-extrabold mb-4 text-blue-600">🏥 Klinik Sehat Bahagia</h1>
    <p class="mb-10 text-gray-500">Kelola data klinik dengan mudah dan tampilan yang menenangkan ✨</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

      {{-- Data Dokter --}}
      <a href="{{ route('doctors.index') }}"
         class="bg-blue-100 hover:bg-blue-200 text-blue-700 font-semibold py-5 rounded-2xl shadow-sm transition-all transform hover:scale-105">
         🩵 Data Dokter
      </a>

      {{-- Data Pasien --}}
      <a href="{{ route('patients.index') }}"
         class="bg-pink-100 hover:bg-pink-200 text-pink-700 font-semibold py-5 rounded-2xl shadow-sm transition-all transform hover:scale-105">
         💗 Data Pasien
      </a>

      {{-- Jenis Penyakit --}}
      <a href="{{ route('diseases.index') }}"
         class="bg-violet-100 hover:bg-violet-200 text-violet-700 font-semibold py-5 rounded-2xl shadow-sm transition-all transform hover:scale-105">
         💜 Jenis Penyakit
      </a>

      {{-- Rawat Jalan --}}
      <a href="{{ route('outpatients.index') }}"
         class="bg-orange-100 hover:bg-orange-200 text-orange-700 font-semibold py-5 rounded-2xl shadow-sm transition-all transform hover:scale-105">
         🧡 Rawat Jalan
      </a>

      {{-- Rawat Inap --}}
      <a href="{{ route('inpatients.index') }}"
         class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 font-semibold py-5 rounded-2xl shadow-sm transition-all transform hover:scale-105">
         💛 Rawat Inap
      </a>

    </div>

    <footer class="mt-10 text-sm text-gray-400">
      © {{ date('Y') }} Klinik Sehat Bahagia | by abila 🌷
    </footer>
  </div>
</body>
</html>
