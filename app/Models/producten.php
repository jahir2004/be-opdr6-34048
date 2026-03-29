<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class producten extends Model
{
    protected $table = 'Product';
    public $timestamps = false;
    protected $fillable = ['Naam', 'Barcode'];

    /**
     * Alle producten die uit het assortiment gaan, gesorteerd op EinddatumLevering aflopend.
     * Gebruikt stored procedure sp_GetProductenUitAssortiment of fallback query voor SQLite.
     */
    public static function getProductenUitAssortiment(): array
    {
        // Voor SQLite (testing) gebruiken we een gewone query
        if (DB::getDriverName() === 'sqlite') {
            return DB::table('Product as p')
                ->join('ProductEinddatumLevering as pel', 'p.Id', '=', 'pel.ProductId')
                ->select('p.Id', 'p.Naam', 'p.Barcode', 'pel.EinddatumLevering')
                ->orderBy('pel.EinddatumLevering', 'desc')
                ->get()
                ->toArray();
        }
        // Voor MySQL/SQL Server gebruiken we de stored procedure
        return DB::select('CALL sp_GetProductenUitAssortiment()');
    }

    /**
     * Producten die uit het assortiment gaan binnen een tijdvak, gesorteerd op EinddatumLevering aflopend.
     * Gebruikt stored procedure sp_GetProductenUitAssortimentByPeriod of fallback query voor SQLite.
     */
    public static function getProductenUitAssortimentByPeriod(string $startDatum, string $eindDatum): array
    {
        // Voor SQLite (testing) gebruiken we een gewone query
        if (DB::getDriverName() === 'sqlite') {
            return DB::table('Product as p')
                ->join('ProductEinddatumLevering as pel', 'p.Id', '=', 'pel.ProductId')
                ->whereBetween('pel.EinddatumLevering', [$startDatum, $eindDatum])
                ->select('p.Id', 'p.Naam', 'p.Barcode', 'pel.EinddatumLevering')
                ->orderBy('pel.EinddatumLevering', 'desc')
                ->get()
                ->toArray();
        }
        // Voor MySQL/SQL Server gebruiken we de stored procedure
        return DB::select('CALL sp_GetProductenUitAssortimentByPeriod(?, ?)', [$startDatum, $eindDatum]);
    }

    /**
     * Eén product ophalen met EinddatumLevering (directe query, werkt ook met SQLite).
     */
    public static function getProductById(int $productId): ?object
    {
        return DB::table('Product as p')
            ->join('ProductEinddatumLevering as pel', 'p.Id', '=', 'pel.ProductId')
            ->where('p.Id', $productId)
            ->select('p.Id', 'p.Naam', 'p.Barcode', 'pel.EinddatumLevering')
            ->first();
    }

    /**
     * Product verwijderen uit de database (cascade via FK naar gerelateerde tabellen).
     */
    public static function deleteProduct(int $productId): void
    {
        DB::table('Product')->where('Id', $productId)->delete();
    }
}