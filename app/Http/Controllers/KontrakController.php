<?php

namespace App\Http\Controllers;

use App\Models\Kontrak;
use App\Models\JadwalAngsuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KontrakController extends Controller
{   
    public function index()
    {
        // ambil total & total lunas untuk hit status dan progress
        $kontraks = Kontrak::withCount([
            'jadwal as total_angsurans',
            'jadwal as total_lunas' => fn($q)=>$q->where('is_paid', true)
        ])->orderBy('created_at','desc')->get();

        foreach ($kontraks as $k) {
            $k->status = ($k->total_angsurans > 0 && $k->total_angsurans == $k->total_lunas)
                ? 'Lunas' : 'Berjalan';
        }

        return view('kontrak.index', compact('kontraks'));
    }

    public function create()
    {
        return view('kontrak.create');
    }

    public function show(string $kontrak_no)
    {
        $kontrak = Kontrak::where('kontrak_no', $kontrak_no)->firstOrFail();
        $jadwal  = $kontrak->jadwal()->orderBy('angsuran_ke')->get();

        $total   = $jadwal->count();
        $lunas   = $jadwal->where('is_paid', true)->count();
        $sisa    = $total - $lunas;

        return view('kontrak.show', compact('kontrak','jadwal','total','lunas','sisa'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kontrak_no'   => 'required|string|unique:kontrak,kontrak_no',
            'client_name'  => 'required|string',
            'otr'          => 'required|integer|min:1',
            'dp_percent'   => 'required|integer|min:0|max:100',
            'tenor_month'  => 'required|integer|min:1',
            'start_date'   => 'required|date',
        ]);

        // Tentukan bunga otomatis dari tenor (sesuai flowchart)
        $flat = $this->rateFromTenor((int)$data['tenor_month']); // 12, 14, atau 16.5

        $dp       = (int) round($data['otr'] * $data['dp_percent'] / 100);
        $pokok    = $data['otr'] - $dp;
        $totBunga = (int) round($pokok * ($flat/100) * ($data['tenor_month']/12));
        $angsuran = (int) round(($pokok + $totBunga) / $data['tenor_month']);

        DB::transaction(function() use ($data, $dp, $pokok, $angsuran, $flat) {
            $kontrak = Kontrak::create([
                'kontrak_no'         => $data['kontrak_no'],
                'client_name'        => $data['client_name'],
                'otr'                => $data['otr'],
                'dp_percent'         => $data['dp_percent'],
                'tenor_month'        => $data['tenor_month'],
                'flat_rate_year'     => $flat, // SIMPAN RATE HASIL OTOMATIS
                'down_payment'       => $dp,
                'pokok_pembiayaan'   => $pokok,
                'angsuran_per_bulan' => $angsuran,
                'start_date'         => $data['start_date'],
            ]);

            // Generate jadwal tiap bulan dari start_date (tanpa overflow)
            $firstDue = Carbon::parse($data['start_date']);
            for ($i=1; $i <= $data['tenor_month']; $i++) {
                JadwalAngsuran::create([
                    'kontrak_no'          => $kontrak->kontrak_no,
                    'angsuran_ke'         => $i,
                    'angsuran_per_bulan'  => $angsuran,
                    'tanggal_jatuh_tempo' => $firstDue->copy()->addMonthsNoOverflow($i-1),
                ]);
            }
        });

        $kontrak = Kontrak::where('kontrak_no',$data['kontrak_no'])->first();
        $jadwal  = JadwalAngsuran::where('kontrak_no',$data['kontrak_no'])->orderBy('angsuran_ke')->get();

        return view('kontrak.show', compact('kontrak','jadwal'));
    }

    public function toggleAngsuran(Request $request, string $kontrak_no, int $id)
    {
        $row = JadwalAngsuran::where('id',$id)->where('kontrak_no',$kontrak_no)->firstOrFail();

        $new = !$row->is_paid;
        $row->is_paid = $new;
        $row->paid_at = $new ? now() : null;
        $row->save();

        return back()->with('success', 'Angsuran ke-'.$row->angsuran_ke.' ditandai '.($new?'LUNAS':'BELUM LUNAS').'.');
    }

    private function rateFromTenor(int $tenor): float
    {
        if ($tenor <= 12) return 12.0;
        if ($tenor <= 24) return 14.0;
        return 16.5;
    }
}