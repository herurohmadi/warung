<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static ?array $cache = null;

    /** Semua pengaturan (nilai dari database, jika kosong pakai default di config/warung.php). */
    public static function map(): array
    {
        if (static::$cache !== null) {
            return static::$cache;
        }

        $db = [];
        try {
            $db = static::query()->pluck('value', 'key')->all();
        } catch (\Throwable $e) {
            // tabel belum ada (sebelum migrate) -> pakai default
        }

        // Nilai null dari form (field dikosongkan) adalah nilai valid "",
        // bukan alasan untuk kembali ke default config.
        $db = array_map(fn ($v) => $v ?? '', $db);

        return static::$cache = array_merge(config('warung.defaults'), $db);
    }

    public static function put(array $values): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($values) {
            foreach ($values as $key => $value) {
                static::updateOrCreate(['key' => $key], ['value' => $value ?? '']);
            }
        });

        static::$cache = null;
    }
}
