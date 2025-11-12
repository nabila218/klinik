<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Klinik Sehat' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="{{ $bgColor ?? 'bg-blue-50' }} min-h-screen">

  <!-- Header -->
  <header class="{{ $headerColor ?? 'bg-blue-400' }} text-white p-4 shadow-md">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
      <h1 class="text-xl font-bold">🏥 Klinik Sehat</h1>
      <nav class="space-x-4">
        <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
        <a href="{{ route('doctors.index') }}" class="hover:underline">Dokter</a>
        <a href="{{ route('patients.index') }}" class="hover:underline">Pasien</a>
        <a href="{{ route('diseases.index') }}" class="hover:underline">Penyakit</a>
        <a href="{{ route('outpatients.index') }}" class="hover:underline">Rawat Jalan</a>
        <a href="{{ route('inpatients.index') }}" class="hover:underline">Rawat Inap</a>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main class="max-w-6xl mx-auto mt-10 bg-white shadow-md rounded-2xl p-8">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="text-center text-gray-500 text-sm mt-10 mb-4">
    © {{ date('Y') }} Klinik Sehat — All rights reserved
  </footer>

</body>
</html>
