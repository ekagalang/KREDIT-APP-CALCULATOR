<x-layouts.app :title="'Buat Kontrak'">
<section class="grid md:grid-cols-3 gap-6"
         x-data="formAngsuran()"
         x-init="initMoney()">

  <!-- Form -->
  <div class="md:col-span-2">
    <div class="bg-white rounded-2xl shadow-sm border p-5 space-y-4">
      <h1 class="text-xl font-semibold">Buat Kontrak</h1>

      @if($errors->any())
        <div class="rounded-lg border border-rose-200 bg-rose-50 p-3 text-rose-700 text-sm">
          <b>Periksa input:</b>
          <ul class="list-disc ml-5">
            @foreach($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('kontrak.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf

        <div>
          <label class="block text-sm mb-1">No. Kontrak</label>
          <input name="kontrak_no" x-model="kontrak_no" class="w-full rounded-lg border p-2" placeholder="Kode Kontrak" required>
        </div>

        <div>
          <label class="block text-sm mb-1">Nama Klien</label>
          <input name="client_name" x-model="client_name" class="w-full rounded-lg border p-2" placeholder="Nama Lengkap" required>
        </div>

        <div class="md:col-span-2 grid md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm mb-1">OTR (Rp)</label>
            <input id="otr" name="otr" x-ref="otr" x-on:input="syncFromMoney('otr', $event)"
                   class="w-full rounded-lg border p-2" placeholder="Mis. 240.000.000" required>
          </div>

          <div>
            <label class="block text-sm mb-1">DP (%)</label>
            <input name="dp_percent" type="number" min="0" max="100" x-model.number="dp_percent"
                   class="w-full rounded-lg border p-2" placeholder="Mis. 20" required>
          </div>
        </div>

        <div>
          <label class="block text-sm mb-1">Tenor (bulan)</label>
          <input name="tenor_month" type="number" min="1" x-model.number="tenor_month"
                 class="w-full rounded-lg border p-2" placeholder="Mis. 18" required>
        </div>

        <!-- Rate otomatis (readonly, dikirim lewat hidden input supaya tersimpan) -->
        <div>
          <label class="block text-sm mb-1">Bunga (% / tahun)</label>
          <input type="text" class="w-full rounded-lg border p-2 bg-slate-50" :value="rate().toLocaleString('id-ID')" readonly>
          <input type="hidden" name="flat_rate_year" :value="rate()">
          <p class="text-xs text-slate-500 mt-1">
            Otomatis: ≤12 bln = 12%, >12 & ≤24 = 14%, >24 = 16,5%
          </p>
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm mb-1">Tanggal Jatuh Tempo Pertama</label>
          <input name="start_date" type="date" x-model="start_date"
                 class="w-full rounded-lg border p-2" required>
          <p class="text-xs text-slate-500 mt-1">
            Jadwal selanjutnya otomatis tiap bulan pada tanggal yang sama.
          </p>
        </div>

        <div class="md:col-span-2 flex items-center gap-3 pt-2">
          <button class="rounded-xl bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700">Generate Jadwal</button>
          <button type="button" @click="resetForm" class="rounded-xl border px-4 py-2 hover:bg-slate-50">Reset</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Preview kalkulasi -->
  <aside class="space-y-4">
    <div class="bg-white rounded-2xl shadow-sm border p-5">
      <h2 class="font-semibold mb-2">Ringkasan</h2>
      <dl class="space-y-2 text-sm">
        <div class="flex justify-between">
          <dt>OTR</dt><dd x-text="fmt(otr)"></dd>
        </div>
        <div class="flex justify-between">
          <dt>DP (<span x-text="dp_percent"></span>%)</dt>
          <dd x-text="fmt(dp())"></dd>
        </div>
        <div class="flex justify-between">
          <dt>Pokok Pembiayaan</dt><dd x-text="fmt(pokok())"></dd>
        </div>
        <div class="flex justify-between">
          <dt>Total Bunga (flat <span x-text="rate()"></span>%/th)</dt>
          <dd x-text="fmt(totalBunga())"></dd>
        </div>
      </dl>
      <div class="mt-4 p-4 rounded-xl bg-slate-50 border">
        <div class="text-xs text-slate-500">Perkiraan angsuran / bulan</div>
        <div class="text-2xl font-semibold" x-text="'Rp ' + formatNumber(angsuran())"></div>
        <div class="text-xs text-slate-500 mt-1" x-text="tenor_month + ' bulan'"></div>
      </div>
    </div>
  </aside>
</section>

<script>
function formAngsuran(){
  return {
    kontrak_no: '', client_name: '',
    otr: 0, dp_percent: 20, tenor_month: 18,
    start_date: '', money: {},

    initMoney(){
      this.money.otr = new AutoNumeric(this.$refs.otr, {
        digitGroupSeparator: '.', decimalCharacter: ',', decimalPlaces: 0,
        unformatOnSubmit: true
      });
    },
    syncFromMoney(field, e){
      this[field] = AutoNumeric.unformat(e.target.value, { digitGroupSeparator: '.', decimalCharacter: ',' }) || 0;
    },

    // === LOGIKA SESUAI FLOWCHART ===
    rate(){
      const t = Number(this.tenor_month||0);
      if (t <= 12) return 12.0;
      if (t <= 24) return 14.0;
      return 16.5;
    },

    dp(){ return Math.round(this.otr * (this.dp_percent/100)); },
    pokok(){ return Math.max(this.otr - this.dp(), 0); },
    totalBunga(){ return Math.round(this.pokok() * (this.rate()/100) * (Math.max(this.tenor_month,1)/12)); },
    angsuran(){
      const denom = Math.max(this.tenor_month,1);
      return Math.round( (this.pokok()+this.totalBunga()) / denom );
    },

    resetForm(){
      this.kontrak_no=''; this.client_name='';
      this.otr=0; this.dp_percent=20; this.tenor_month=18; this.start_date='';
      this.money.otr.clear();
    },

    fmt(v){ return 'Rp ' + this.formatNumber(v); },
    formatNumber(x){ x=Number(x||0); return x.toLocaleString('id-ID'); }
  }
}
</script>
</x-layouts.app>
