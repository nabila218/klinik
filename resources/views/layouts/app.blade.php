<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Klinik Sehat</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 min-h-screen flex flex-col">

  <!-- 🌸 Navbar -->
  <nav class="bg-pink-100 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
      <a href="{{ route('dashboard') }}" class="text-pink-600 font-bold text-lg flex items-center gap-1">
        <span>🏥</span> Klinik Sehat
      </a>
      <div class="space-x-4">
        <a href="{{ route('doctors.index') }}" class="text-pink-500 hover:text-pink-700">Dokter</a>
        <a href="{{ route('patients.index') }}" class="text-pink-500 hover:text-pink-700">Pasien</a>
        <a href="{{ route('diseases.index') }}" class="text-pink-500 hover:text-pink-700">Penyakit</a>
        <a href="{{ route('outpatients.index') }}" class="text-pink-500 hover:text-pink-700">Rawat Jalan</a>
        <a href="{{ route('inpatients.index') }}" class="text-pink-500 hover:text-pink-700">Rawat Inap</a>
      </div>
    </div>
  </nav>

  <!-- 🌷 Konten halaman -->
  <main class="flex-1">
    @yield('content')
  </main>

  <!-- 🌸 Footer -->
  <footer class="text-center py-4 text-pink-400 text-sm border-t border-pink-100">
    © 2025 Klinik Sehat
  </footer>

</body>
</html>
