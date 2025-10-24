<?php
namespace App\Http\Controllers;

use App\Models\CMSModel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CashierManagementController extends Controller
{
    // 🟢 BARANG
    public function getBarang()
    {
        $data = CMSModel::joinDataBarang();
        return response()->json($data);
    }

    public function storeBarang(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'id_kategori' => 'required',
            'nama_barang' => 'required|string',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
            'gambar'      => 'required|image|max:2048',
        ]);

        if ($validated->fails()) {
            return response()->json(['error' => $validated->errors()], 422);
        }

        if ($request->hasFile('gambar')) {
            $path = public_path('upload');
            if (! File::exists($path)) {
                File::makeDirectory($path, 0777, true);
            }

            $filename = Str::uuid() . '.' . $request->file('gambar')->extension();
            $request->file('gambar')->move($path, $filename);
        }

        $data = [
            'id_barang'   => (string) Str::uuid(),
            'id_kategori' => $request->id_kategori,
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'gambar'      => $filename ?? null,
            'created_at'  => now(),
        ];

        CMSModel::CreateData('data_barang', $data);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil ditambahkan',
            'data'    => $data,
        ], 201);
    }

    public function updateBarang(Request $request, $id)
    {
        $barang = CMSModel::GetDataById('data_barang', 'id_barang', $id);
        if (! $barang) {
            return response()->json(['error' => 'Barang tidak ditemukan'], 404);
        }

        $validated = Validator::make($request->all(), [
            'id_kategori' => 'required',
            'nama_barang' => 'required|string',
            'harga'       => 'required|numeric',
            'stok'        => 'required|integer',
        ]);

        if ($validated->fails()) {
            return response()->json(['error' => $validated->errors()], 422);
        }

        $data = $request->only(['id_kategori', 'nama_barang', 'harga', 'stok']);

        // Handle image upload if provided
        if ($request->hasFile('gambar')) {
            $path = public_path('upload');
            if (! File::exists($path)) {
                File::exists($path);
            }

            // Delete old image
            if ($barang->gambar && File::exists(public_path('upload/' . $barang->gambar))) {
                File::delete(public_path('upload/' . $barang->gambar));
            }

            $filename = Str::uuid() . '.' . $request->file('gambar')->extension();
            $request->file('gambar')->move($path, $filename);
            $data['gambar'] = $filename;
        }

        CMSModel::updateData('data_barang', 'id_barang', $id, $data);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil diperbarui',
            'data'    => $data,
        ]);
    }

    public function deleteBarang($id)
    {
        $barang = CMSModel::GetDataById('data_barang', 'id_barang', $id);
        if (! $barang) {
            return response()->json(['error' => 'Barang tidak ditemukan'], 404);
        }

        // Delete image file
        if ($barang->gambar && File::exists(public_path('upload/' . $barang->gambar))) {
            File::delete(public_path('upload/' . $barang->gambar));
        }

        CMSModel::DeleteById('data_barang', 'id_barang', $id);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil dihapus',
        ]);
    }

    // 🟢 KATEGORI
    public function getKategori()
    {
        $data = CMSModel::GetData('data_kategori');
        return response()->json($data);
    }

    public function storeKategori(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:255|unique:data_kategori,nama_kategori',
        ]);

        if ($validated->fails()) {
            return response()->json(['error' => $validated->errors()], 422);
        }

        $data = [
            'id_kategori'   => (string) Str::uuid(),
            'nama_kategori' => $request->nama_kategori,
            'created_at'    => now(),
        ];

        CMSModel::CreateData('data_kategori', $data);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan',
            'data'    => $data,
        ], 201);
    }

    public function updateKategori(Request $request, $id)
    {
        $validated = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:255',
        ]);

        if ($validated->fails()) {
            return response()->json(['error' => $validated->errors()], 422);
        }

        CMSModel::updateData('data_kategori', 'id_kategori', $id, [
            'nama_kategori' => $request->nama_kategori,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui',
        ]);
    }

    public function deleteKategori($id)
    {
        CMSModel::DeleteById('data_kategori', 'id_kategori', $id);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus',
        ]);
    }

    // 🟢 DISKON
    public function getDiskon()
    {
        $data = CMSModel::joinDataDiskon();
        return response()->json($data);
    }

    public function storeDiskon(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'id_barang' => 'required',
            'diskon'    => 'required|integer|min:0|max:100',
        ]);

        if ($validated->fails()) {
            return response()->json(['error' => $validated->errors()], 422);
        }

        // Check if discount already exists for this product
        $existing = DB::table('diskon')
            ->where('id_barang', $request->id_barang)
            ->first();

        if ($existing) {
            return response()->json([
                'error' => 'Diskon untuk produk ini sudah ada',
            ], 422);
        }

        $data = [
            'id_diskon'  => (string) Str::uuid(),
            'id_barang'  => $request->id_barang,
            'diskon'     => $request->diskon,
            'created_at' => now(),
        ];

        CMSModel::CreateData('diskon', $data);

        return response()->json([
            'success' => true,
            'message' => 'Diskon berhasil ditambahkan',
            'data'    => $data,
        ]);
    }

    public function updateDiskon(Request $request, $id)
    {
        $validated = Validator::make($request->all(), [
            'id_barang' => 'required',
            'diskon'    => 'required|integer|min:0|max:100',
        ]);

        if ($validated->fails()) {
            return response()->json(['error' => $validated->errors()], 422);
        }

        CMSModel::updateData('diskon', 'id_diskon', $id, [
            'id_barang' => $request->id_barang,
            'diskon'    => $request->diskon,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Diskon berhasil diperbarui',
        ]);
    }

    public function deleteDiskon($id)
    {
        CMSModel::DeleteById('diskon', 'id_diskon', $id);

        return response()->json([
            'success' => true,
            'message' => 'Diskon berhasil dihapus',
        ]);
    }

    // 🟢 PEMBAYARAN
    public function getPembayaran()
    {
        $data = CMSModel::joinData();
        return response()->json($data);
    }

    public function storePembayaran(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'items'                 => 'required|array',
            'items.*.id_barang'     => 'required',
            'items.*.jumlah_barang' => 'required|integer|min:1',
        ]);

        if ($validated->fails()) {
            return response()->json(['error' => $validated->errors()], 422);
        }

        $user       = auth()->user();
        $insertData = [];

        foreach ($request->items as $item) {
            $barang = CMSModel::GetDataById('data_barang', 'id_barang', $item['id_barang']);
            if (! $barang) {
                continue;
            }

            // Check stock availability
            if ($barang->stok < $item['jumlah_barang']) {
                return response()->json([
                    'error' => 'Stok tidak cukup untuk produk: ' . $barang->nama_barang,
                ], 422);
            }

            $total = $barang->harga * $item['jumlah_barang'];

            // Apply discount if exists
            $diskon = CMSModel::joinDataDiskonById($item['id_barang']);
            if ($diskon) {
                $total = $total - ($total * $diskon->diskon / 100);
            }

            $insertData[] = [
                'id_pembayaran' => (string) Str::uuid(),
                'id_user'       => $user->id_user,
                'id_barang'     => $item['id_barang'],
                'jumlah_barang' => $item['jumlah_barang'],
                'total_harga'   => $total,
                'created_at'    => now(),
            ];

            // Update stock
            $newStock = $barang->stok - $item['jumlah_barang'];
            CMSModel::updateData('data_barang', 'id_barang', $item['id_barang'], [
                'stok' => $newStock,
            ]);
        }

        if (empty($insertData)) {
            return response()->json(['error' => 'Tidak ada data yang valid untuk disimpan'], 422);
        }

        DB::table('data_pembayaran')->insert($insertData);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil',
            'data'    => $insertData,
        ]);
    }

    public function deletePembayaran($id)
    {
        CMSModel::DeleteById('data_pembayaran', 'id_pembayaran', $id);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dihapus',
        ]);
    }

    // 🟢 USER/PROFIL
    public function getUser($id)
    {
        $user = CMSModel::GetDataById('user', 'id_user', $id);
        if (! $user) {
            return response()->json(['error' => 'User tidak ditemukan'], 404);
        }

        return response()->json($user);
    }

    public function updateProfil(Request $request, $id)
    {
        $validated = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string',
            'email'        => 'required|email',
            'telephone'    => 'nullable|string',
            'username'     => 'required|string',
        ]);

        if ($validated->fails()) {
            return response()->json(['error' => $validated->errors()], 422);
        }

        // Check if username or email already taken by other users
        $existing = DB::table('user')
            ->where(function ($query) use ($request) {
                $query->where('username', $request->username)
                    ->orWhere('email', $request->email);
            })
            ->where('id_user', '!=', $id)
            ->first();

        if ($existing) {
            return response()->json([
                'error' => 'Username atau email sudah digunakan',
            ], 422);
        }

        CMSModel::updateData('user', 'id_user', $id, $validated->validated());

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
        ]);
    }

    public function updatePhoto(Request $request, $id)
    {
        $validated = Validator::make($request->all(), [
            'foto' => 'required|image|max:2048',
        ]);

        if ($validated->fails()) {
            return response()->json(['error' => $validated->errors()], 422);
        }

        $user = CMSModel::GetDataById('user', 'id_user', $id);
        if (! $user) {
            return response()->json(['error' => 'User tidak ditemukan'], 404);
        }

        if ($request->hasFile('foto')) {
            $path = public_path('profil');
            if (! File::exists($path)) {
                File::makeDirectory($path, 0777, true);
            }

            // Delete old photo
            if ($user->foto && File::exists(public_path('profil/' . $user->foto))) {
                File::delete(public_path('profil/' . $user->foto));
            }

            $filename = Str::uuid() . '.' . $request->file('foto')->extension();
            $request->file('foto')->move($path, $filename);

            CMSModel::updateData('user', 'id_user', $id, [
                'foto' => $filename,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil diperbarui',
                'foto'    => $filename,
            ]);
        }

        return response()->json(['error' => 'Tidak ada file yang diupload'], 422);
    }

    // 🟢 DASHBOARD STATS WITH CHARTS
    public function getDashboardStats()
    {
        try {
            // Basic Stats
            $totalBarang      = DB::table('data_barang')->count();
            $penjualanHariIni = DB::table('data_pembayaran')
                ->whereDate('created_at', today())
                ->sum('total_harga');
            $totalTransaksi = DB::table('data_pembayaran')
                ->whereDate('created_at', today())
                ->count();
            $stokMenipis = DB::table('data_barang')
                ->where('stok', '<', 10)
                ->count();

            // Data untuk charts
            // 1. Penjualan 7 hari terakhir (Line Chart)
            $penjualan7Hari = DB::table('data_pembayaran')
                ->select(
                    DB::raw('DATE(created_at) as tanggal'),
                    DB::raw('SUM(total_harga) as total_penjualan'),
                    DB::raw('COUNT(*) as jumlah_transaksi')
                )
                ->where('created_at', '>=', now()->subDays(7))
                ->groupBy('tanggal')
                ->orderBy('tanggal')
                ->get();

            // 2. Kategori terlaris (Pie Chart)
            $kategoriTerlaris = DB::table('data_pembayaran')
                ->select(
                    'data_kategori.nama_kategori',
                    DB::raw('SUM(data_pembayaran.jumlah_barang) as total_terjual'),
                    DB::raw('SUM(data_pembayaran.total_harga) as total_pendapatan')
                )
                ->join('data_barang', 'data_pembayaran.id_barang', '=', 'data_barang.id_barang')
                ->join('data_kategori', 'data_barang.id_kategori', '=', 'data_kategori.id_kategori')
                ->whereDate('data_pembayaran.created_at', today())
                ->groupBy('data_kategori.id_kategori', 'data_kategori.nama_kategori')
                ->orderBy('total_terjual', 'desc')
                ->limit(5)
                ->get();

            // 3. Barang terlaris hari ini (Bar Chart)
            $barangTerlarisHariIni = DB::table('data_pembayaran')
                ->select(
                    'data_barang.nama_barang',
                    DB::raw('SUM(data_pembayaran.jumlah_barang) as total_terjual'),
                    DB::raw('SUM(data_pembayaran.total_harga) as total_pendapatan')
                )
                ->join('data_barang', 'data_pembayaran.id_barang', '=', 'data_barang.id_barang')
                ->whereDate('data_pembayaran.created_at', today())
                ->groupBy('data_pembayaran.id_barang', 'data_barang.nama_barang')
                ->orderBy('total_terjual', 'desc')
                ->limit(10)
                ->get();

            return response()->json([
                'success' => true,
                'data'    => [
                    'stats'  => [
                        'total_barang'       => $totalBarang,
                        'penjualan_hari_ini' => (int) $penjualanHariIni,
                        'total_transaksi'    => $totalTransaksi,
                        'stok_menipis'       => $stokMenipis,
                    ],
                    'charts' => [
                        'penjualan_7_hari'         => $penjualan7Hari,
                        'kategori_terlaris'        => $kategoriTerlaris,
                        'barang_terlaris_hari_ini' => $barangTerlarisHariIni,
                    ],
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load dashboard stats',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
