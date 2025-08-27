<x-layouts.app :title="'Ringkasan Kontrak ' . $kontrak->kontrak_no">
<x-slot:slot>

@if(session('success'))
  <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-emerald-700 text-sm">
    {{ session('success') }}
  </div>
@endif

@php
  // fallback: kalau user mendarat langsung di halaman ini (prev == current), arahkan ke daftar kontrak
  $backUrl = url()->previous() === url()->current() ? route('kontrak.index') : url()->previous();
@endphp

<nav aria-label="Breadcrumb" class="mb-4">
  <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
    <!-- Breadcrumb kiri -->
    <ol class="flex flex-wrap items-center gap-x-2 text-sm text-slate-500">
      <li><a href="{{ route('kontrak.index') }}" class="hover:text-slate-700">Daftar Kontrak</a></li>
      <li class="text-slate-400">/</li>
      <li><a href="{{ route('kontrak.create') }}" class="hover:text-slate-700">Buat Kontrak</a></li>
      <li class="text-slate-400">/</li>
      <li class="text-slate-700">Ringkasan</li>
    </ol>

    <!-- Tombol kanan -->
    <div class="flex justify-end">
      <a href="{{ $backUrl }}"
         class="inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-sm hover:bg-slate-50">
        <!-- icon panah kiri -->
        <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
          <path fill-rule="evenodd"
                d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4A1 1 0 018.707 6.293L6.414 8.586H17a1 1 0 110 2H6.414l2.293 2.293a1 1 0 010 1.414z"
                clip-rule="evenodd" />
        </svg>
        <span>Kembali</span>
      </a>
    </div>
  </div>
</nav>

<!-- Stat cards -->
<section class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <div class="bg-white border rounded-2xl p-4">
    <div class="text-xs text-slate-500">No. Kontrak</div>
    <div class="text-lg font-semibold">{{ $kontrak->kontrak_no }}</div>
  </div>
  <div class="bg-white border rounded-2xl p-4">
    <div class="text-xs text-slate-500">Klien</div>
    <div class="text-lg font-semibold">{{ $kontrak->client_name }}</div>
  </div>
  <div class="bg-white border rounded-2xl p-4">
    <div class="text-xs text-slate-500">Angsuran / bulan</div>
    <div class="text-lg font-semibold">Rp {{ number_format($kontrak->angsuran_per_bulan,0,',','.') }}</div>
  </div>
  <div class="bg-white border rounded-2xl p-4">
    <div class="text-xs text-slate-500">Tenor</div>
    <div class="text-lg font-semibold">{{ $kontrak->tenor_month }} bln</div>
  </div>
</section>

<!-- Detail kontrak -->
<section class="bg-white border rounded-2xl p-5 mb-6">
  <h2 class="text-base font-semibold mb-3">Detail</h2>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 text-sm">
    <div class="flex justify-between border rounded-lg px-3 py-2">
      <span>OTR</span>
      <span class="font-medium">Rp {{ number_format($kontrak->otr,0,',','.') }}</span>
    </div>
    <div class="flex justify-between border rounded-lg px-3 py-2">
      <span>DP</span>
      <span class="font-medium">{{ $kontrak->dp_percent }}% (Rp {{ number_format($kontrak->down_payment,0,',','.') }})</span>
    </div>
    <div class="flex justify-between border rounded-lg px-3 py-2">
      <span>Pokok Pembiayaan</span>
      <span class="font-medium">Rp {{ number_format($kontrak->pokok_pembiayaan,0,',','.') }}</span>
    </div>
    <div class="flex justify-between border rounded-lg px-3 py-2">
      <span>Flat rate/tahun (otomatis)</span>
      <span class="font-medium">{{ number_format($kontrak->flat_rate_year,2) }}%</span>
    </div>
    <div class="flex justify-between border rounded-lg px-3 py-2">
      <span>Jatuh Tempo 1</span>
      <span class="font-medium">{{ \Illuminate\Support\Carbon::parse($kontrak->start_date)->isoFormat('D MMMM Y') }}</span>
    </div>
  </div>
</section>

<section class="grid sm:grid-cols-3 gap-4 mb-6">
  <div class="bg-white border rounded-2xl p-4">
    <div class="text-xs text-slate-500">Total Angsuran</div>
    <div class="text-lg font-semibold">{{ $total }}</div>
  </div>
  <div class="bg-white border rounded-2xl p-4">
    <div class="text-xs text-slate-500">Lunas</div>
    <div class="text-lg font-semibold">{{ $lunas }}</div>
  </div>
  <div class="bg-white border rounded-2xl p-4">
    <div class="text-xs text-slate-500">Sisa</div>
    <div class="text-lg font-semibold">{{ $sisa }}</div>
  </div>
</section>

<!-- Jadwal angsuran -->
<section class="bg-white border rounded-2xl">
  <div class="p-5 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-base font-semibold">Jadwal Angsuran</h2>
    <div class="flex items-center gap-2 text-sm">
      <button onclick="window.print()" class="rounded-lg border px-3 py-2 hover:bg-slate-50">Cetak</button>
      <a href="{{ route('kontrak.create') }}" class="rounded-lg bg-indigo-600 text-white px-3 py-2 hover:bg-indigo-700">Buat Baru</a>
    </div>
  </div>
  <div class="overflow-auto nice-scroll">
    <table class="min-w-full border-t">
      <thead class="bg-slate-100 sticky top-0">
        <tr class="text-left text-sm">
            <th class="p-3 border-b">Angsuran Ke</th>
            <th class="p-3 border-b">Jatuh Tempo</th>
            <th class="p-3 border-b">Nominal</th>
            <th class="p-3 border-b text-center">Status</th>
            <th class="p-3 border-b text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        @foreach($jadwal as $j)
        <tr class="hover:bg-slate-50">
            <td class="p-3">{{ $j->angsuran_ke }}</td>
            <td class="p-3">{{ \Illuminate\Support\Carbon::parse($j->tanggal_jatuh_tempo)->isoFormat('D MMM Y') }}</td>
            <td class="p-3">Rp {{ number_format($j->angsuran_per_bulan,0,',','.') }}</td>

            {{-- Status --}}
            <td class="p-3 text-center">
            @if($j->is_paid)
                <span class="px-2 py-1 rounded-full text-xs bg-emerald-100 text-emerald-700">Lunas</span>
                <div class="text-[11px] text-slate-500 mt-1">{{ optional($j->paid_at)->isoFormat('D MMM Y HH:mm') }}</div>
            @else
                <span class="px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">Belum</span>
            @endif
            </td>

            {{-- Aksi --}}
            <td class="p-3 text-right">
            <form method="POST" action="{{ route('angsuran.toggle', [$kontrak->kontrak_no, $j->id]) }}"
                    onsubmit="return confirm('{{ $j->is_paid ? 'Batalkan pelunasan angsuran ke-'.$j->angsuran_ke.'?' : 'Tandai LUNAS angsuran ke-'.$j->angsuran_ke.'?' }}')">
                @csrf
                <button class="rounded-lg px-3 py-2 text-sm
                            {{ $j->is_paid ? 'bg-slate-200 text-slate-700 hover:bg-slate-300' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                {{ $j->is_paid ? 'Batal Lunas' : 'Tandai Lunas' }}
                </button>
            </form>
            </td>
        </tr>
        @endforeach
        </tbody>
      <tfoot class="bg-slate-50">
        <tr>
          <td class="p-3 font-medium" colspan="2">Total Pembayaran</td>
          <td class="p-3 font-semibold">
            @php
              $total = $jadwal->sum('angsuran_per_bulan');
            @endphp
            Rp {{ number_format($total,0,',','.') }}
          </td>
          <td></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
</section>
</x-slot:slot>
</x-layouts.app>
