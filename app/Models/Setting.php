<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Setting extends Model {
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];
    private static ?array $cache = null;

    public static function get(string $key, ?string $default = null): ?string {
        try { self::$cache ??= static::query()->pluck('value', 'key')->all(); }
        catch (\Throwable $e) { self::$cache = []; }
        return self::$cache[$key] ?? $default;
    }
    public static function put(string $key, ?string $value): void {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        self::$cache = null;
    }
}
