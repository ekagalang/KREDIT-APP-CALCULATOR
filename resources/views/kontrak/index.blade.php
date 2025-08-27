<x-layouts.app :title="'Daftar Kontrak'">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-semibold">Daftar Kredit</h1>
    <a href="{{ route('kontrak.create') }}"
       class="rounded-lg bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700">+ Kontrak Baru</a>
  </div>

  <div class="bg-white border rounded-2xl shadow-sm overflow-x-auto">
    <table class="w-full table-auto text-sm">
        <thead class="bg-slate-100 text-slate-600">
        <tr>
            <th class="p-3 text-left">No. Kontrak</th>
            <th class="p-3 text-left">Klien</th>
            <th class="p-3 text-right">OTR</th>
            <th class="p-3 text-center">Tenor</th>
            <th class="p-3 text-right">Angsuran/bln</th>
            <th class="p-3 text-center">Tenor</th>
            <th class="p-3 text-center">Status</th>
            <th class="p-3 text-right">Aksi</th>
        </tr>
        </thead>
        <tbody class="divide-y">
        @forelse($kontraks as $k)
        <tr class="hover:bg-slate-50">
        <td class="p-3 font-medium">{{ $k->kontrak_no }}</td>
        <td class="p-3">{{ $k->client_name }}</td>
        <td class="p-3 text-right">Rp {{ number_format($k->otr,0,',','.') }}</td>
        <td class="p-3 text-center">{{ $k->tenor_month }} bln</td>
        <td class="p-3 text-right">Rp {{ number_format($k->angsuran_per_bulan,0,',','.') }}</td>

        {{-- progress X/Y --}}
        <td class="p-3 text-center">
            <span class="text-xs text-slate-600">{{ $k->total_lunas }}/{{ $k->total_angsurans }}</span>
        </td>

        {{-- status: Berjalan/Lunas --}}
        <td class="p-3 text-center">
            <span class="px-2 py-1 rounded-full text-xs
            {{ $k->status=='Berjalan' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-200 text-green-700' }}">
            {{ $k->status }}
            </span>
        </td>

        <td class="p-3 text-right">
            <a href="{{ route('kontrak.show',$k->kontrak_no) }}"
            class="inline-flex items-center gap-1 rounded-lg bg-indigo-600 text-white px-3 py-2 hover:bg-indigo-700">
            Lihat rincian
            </a>
        </td>
        </tr>
        @empty
        <tr>
        <td colspan="8" class="p-6 text-center text-slate-500">Belum ada data kontrak</td>
        </tr>
        @endforelse
        </tbody>
    </table>
    </div>
</x-layouts.app>
