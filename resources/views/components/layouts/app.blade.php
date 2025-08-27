<!doctype html>
<html lang="id" x-data class="h-full">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Aplikasi Angsuran' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <!-- AutoNumeric untuk format rupiah pada input -->
  <script src="https://cdn.jsdelivr.net/npm/autonumeric@4.10.5/dist/autoNumeric.min.js"></script>

  <style>
    html, body { height: 100%; }
    body { display:flex; flex-direction:column; min-height:100vh; }
    main { flex: 1 0 auto; }
    footer { margin-top:auto; }
    /* Smooth scrollbar for table */
    .nice-scroll::-webkit-scrollbar{height:8px;width:8px}
    .nice-scroll::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:8px}
    .nice-scroll::-webkit-scrollbar-track{background:#f1f5f9}
  </style>

</head>

<body class="min-h-full bg-slate-50 text-slate-800">
  <!-- Topbar -->
  <header class="border-b bg-white/80 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 py-3 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-white font-semibold">A</span>
        <span class="font-semibold">Aplikasi Angsuran</span>
      </div>
      <nav class="text-sm text-slate-500 flex gap-4">
        <a href="{{ route('kontrak.index') }}" class="hover:text-slate-700">Daftar Kontrak</a>
        <a href="{{ route('kontrak.create') }}" class="hover:text-slate-700">Buat Kontrak</a>
      </nav>
    </div>
  </header>

  <!-- Page -->
  <main class="flex-1 mx-auto max-w-7xl w-full px-4 py-6">
    {{ $slot }}
  </main>

  <footer class="mt-auto border-t bg-white">
    <div class="mx-auto max-w-6xl px-4 py-6 text-xs text-slate-500">
      © {{ date('Y') }} — Laravel + Tailwind
    </div>
  </footer>
</body>
</html>
