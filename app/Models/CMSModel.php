<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CMSModel extends Model
{
    use HasFactory;
    public static function GetData($table)
    {
        return DB::table($table)
            ->get();
    }

    public static function GetDataById($table, $key, $value)
    {
        return DB::table($table)->where($key, $value)->first();
    }

    public static function GetDataByColumn($table, $column, $value)
    {
        return DB::table($table)->where($column, $value)->first();
    }

    public static function CreateData($table, $data)
    {
        return DB::table($table)->insert($data);
    }

    public static function updateData($table, $key, $value, $data)
    {
        return DB::table($table)->where($key, $value)->update($data);
    }

    public static function DeleteById($table, $key, $value)
    {
        return DB::table($table)->where($key, $value)->delete();
    }

    // 🟢 JOIN DATA BARANG (barang + kategori)
    public static function joinDataBarang()
    {
        return DB::table('data_barang')
            ->select(
                'data_barang.*',
                'data_kategori.nama_kategori'
            )
            ->join('data_kategori', 'data_kategori.id_kategori', '=', 'data_barang.id_kategori')
            ->orderBy('data_barang.created_at', 'desc')
            ->get();
    }

    // 🟢 JOIN DATA DISKON (diskon + barang)
    public static function joinDataDiskon()
    {
        return DB::table('diskon')
            ->select(
                'diskon.*',
                'data_barang.nama_barang',
                'data_barang.harga',
                'data_barang.stok'
            )
            ->join('data_barang', 'data_barang.id_barang', '=', 'diskon.id_barang')
            ->orderBy('diskon.created_at', 'desc')
            ->get();
    }

    // 🟢 JOIN DISKON BY ID (untuk pembayaran)
    public static function joinDataDiskonById($id_barang)
    {
        return DB::table('diskon')
            ->select('diskon.*', 'data_barang.nama_barang', 'data_barang.harga')
            ->join('data_barang', 'data_barang.id_barang', '=', 'diskon.id_barang')
            ->where('diskon.id_barang', $id_barang)
            ->first();
    }

    // 🟢 JOIN PEMBAYARAN (pembayaran + user + barang + diskon opsional)
    public static function joinData()
    {
        return DB::table('data_pembayaran')
            ->select(
                'data_pembayaran.*',
                'user.nama_lengkap',
                'user.email',
                'data_barang.nama_barang',
                'data_barang.harga',
                'data_barang.gambar',
                'diskon.diskon as persentase_diskon'
            )
            ->join('user', 'user.id_user', '=', 'data_pembayaran.id_user')
            ->join('data_barang', 'data_barang.id_barang', '=', 'data_pembayaran.id_barang')
            ->leftJoin('diskon', 'diskon.id_diskon', '=', 'data_pembayaran.id_diskon')
            ->orderBy('data_pembayaran.created_at', 'desc')
            ->get();
    }
}
