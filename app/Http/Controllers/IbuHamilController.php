<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\IbuHamil;
use Illuminate\Http\Request;

use Google_Client;
use Google_Service_Sheets;

use Illuminate\Support\Str;
use QrCode;


class IbuHamilController extends Controller
{
    public function index()
{
     $ibuHamils = IbuHamil::orderBy('created_at', 'desc')->paginate(10);
    $ibuHamilsAll = IbuHamil::select('nama', 'umur', 'kategori', 'latitude', 'longitude')->get();

    return view('ibu-hamil.index', compact('ibuHamils', 'ibuHamilsAll'));
}


    public function create()
    {
        return view('ibu-hamil.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'kategori' => 'required|in:ibu_hamil,menyusui',
        'bulan_kandungan' => 'nullable|integer|min:1|max:12',
        'pas_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'umur' => 'required|integer|min:10|max:99',
        'nik' => 'required|digits_between:8,20',
        'alamat' => 'required|string',
        'rt' => 'required|string|max:3',
        'rw' => 'required|string|max:3',
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'riwayat_kematian' => 'required|in:tidak_ada,keguguran,bayi_meninggal_3bulan,bayi_meninggal_1tahun'
    ]);

    $data = $request->except('pas_foto');

    if ($request->hasFile('pas_foto')) {
        $imageName = time().'.'.$request->pas_foto->extension();
        $request->pas_foto->move(public_path('images'), $imageName);
        $data['pas_foto'] = $imageName;
    }

    // Simpan data ke database SEKALI saja
    $ibu = IbuHamil::create($data);

    // Kirim ke Google Sheets
    try {
        $client = new \Google_Client();
        $client->setAuthConfig(storage_path('app/credentials/google-sheets.json'));
        $client->addScope(\Google_Service_Sheets::SPREADSHEETS);

        $service = new \Google_Service_Sheets($client);

        $spreadsheetId = env('GOOGLE_SHEET_ID');
        $sheetName = env('GOOGLE_SHEET_NAME', 'Sheet1');
        $range = $sheetName . '!A1';

        $newRow = [
            $ibu->nama,
            $ibu->kategori,
            $ibu->bulan_kandungan ?? '',
            $ibu->umur,
            $ibu->nik,
            $ibu->alamat,
            $ibu->rt,
            $ibu->rw,
            $ibu->latitude,
            $ibu->longitude,
            $ibu->riwayat_kematian,
            now()->toDateTimeString(),
        ];

        $body = new \Google_Service_Sheets_ValueRange([
            'values' => [$newRow]
        ]);

        $params = ['valueInputOption' => 'RAW'];
        $service->spreadsheets_values->append($spreadsheetId, $range, $body, $params);
    } catch (\Exception $e) {
        \Log::error('Gagal menambahkan data ke Google Sheets: ' . $e->getMessage());
    }

   if (!file_exists(public_path('qr'))) {
    mkdir(public_path('qr'), 0777, true);
}

$url = route('ibu-hamil.scan', $ibu->id);

QrCode::format('png')
    ->size(300)
    ->generate($url, public_path('qr/ibu-' . $ibu->id . '.png'));

$ibu->qr_code = asset('qr/ibu-' . $ibu->id . '.png');
$ibu->save();


    return redirect()->route('ibu-hamil.index')->with('success', 'Data berhasil ditambahkan');
}


public function show(IbuHamil $ibuHamil)
{
    return view('ibu-hamil.show', compact('ibuHamil'));
}


   public function search(Request $request)
{
    $query = IbuHamil::query();

    if ($request->filled('nama')) {
        $query->where('nama', 'like', '%' . $request->nama . '%');
    }

    if ($request->filled('umur')) {
        $query->where('umur', $request->umur);
    }

    if ($request->filled('riwayat_kematian')) {
        $query->where('riwayat_kematian', $request->riwayat_kematian);
    }

    if ($request->filled('kategori')) {
        $query->where('kategori', $request->kategori);
    }

    if ($request->kategori === 'ibu_hamil' && $request->filled('rentang_kandungan')) {
        if ($request->rentang_kandungan == '1-5') {
            $query->whereBetween('bulan_kandungan', [1, 5]);
        } elseif ($request->rentang_kandungan == '5-10') {
            $query->whereBetween('bulan_kandungan', [5, 10]);
        }
    }
    if ($request->filled('rt')) {
    $query->where('rt', $request->rt);
}
if ($request->filled('rw')) {
    $query->where('rw', $request->rw);
}

    $ibuHamils = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->query());
$ibuHamilsAll = IbuHamil::all();

    return view('ibu-hamil.index', compact('ibuHamils', 'ibuHamilsAll'));
   
}

public function exportPDF()
{
    try {
        $ibuHamils = IbuHamil::orderBy('created_at', 'desc')->get();
        
        if($ibuHamils->isEmpty()) {
            return back()->with('error', 'Tidak ada data untuk di-export');
        }
        
        $pdf = PDF::loadView('ibu-hamil.export_pdf', compact('ibuHamils'))
                  ->setPaper('a4', 'landscape');
        
        return $pdf->download('data-ibu-hamil-'.date('Y-m-d').'.pdf');
        
    } catch (\Exception $e) {
        return back()->with('error', 'Gagal membuat PDF: '.$e->getMessage());
    }
}

public function edit(IbuHamil $ibuHamil)
{
    return view('ibu-hamil.edit', compact('ibuHamil'));
}

public function update(Request $request, IbuHamil $ibuHamil)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'kategori' => 'required|in:ibu_hamil,menyusui',
        'bulan_kandungan' => 'nullable|integer|min:1|max:12',
        'pas_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'umur' => 'required|integer|min:10|max:99',
        'nik' => 'required|digits_between:8,20',
        'alamat' => 'required|string',
        'rt' => 'required|string|max:3',
        'rw' => 'required|string|max:3',
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'riwayat_kematian' => 'required|in:tidak_ada,keguguran,bayi_meninggal_3bulan,bayi_meninggal_1tahun'
    ]);

    $data = $request->except('pas_foto');

    if ($request->hasFile('pas_foto')) {
        $imageName = time().'.'.$request->pas_foto->extension();  
        $request->pas_foto->move(public_path('images'), $imageName);
        $data['pas_foto'] = $imageName;
    }

    $ibuHamil->update($data);

    return redirect()->route('ibu-hamil.index')
                     ->with('success', 'Data berhasil diperbarui');
}


public function generateQr($user)
{
    $code = Str::uuid(); // Kode unik
    $user->qr_code = $code;
    $user->save();

    // Simpan QR ke public path
    QrCode::format('png')->size(300)->generate($code, public_path("qr/{$user->id}.png"));
}

public function showQrLogin()
{
    return view('login-qr');
}

public function handleQrLogin(Request $request)
{
    $user = User::where('qr_code', $request->qr_code)->first();

    if ($user) {
        Auth::login($user);
        return redirect()->route('home');
    }

    return back()->withErrors(['qr_code' => 'QR tidak dikenali']);
}

public function scanView($id)
{
    $ibuHamil = IbuHamil::findOrFail($id);
    return view('scan-detail', compact('ibuHamil'));
}








}
