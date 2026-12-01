<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;

/**
 * Read-only models for the LBSNAA master tables (database set by OMR_MASTER_DB, default "data_for_omr").
 * The connection copies the app's own database settings and only changes the database name.
 */
abstract class MasterModel extends Model
{
    public const CONNECTION = 'omr_master';

    public $timestamps = false;

    protected $guarded = ['*'];

    public static function ensureConnection(): void
    {
        if (config('database.connections.'.self::CONNECTION)) {
            return;
        }
        $base = config('database.connections.'.config('database.default'));
        config(['database.connections.'.self::CONNECTION => array_merge($base, [
            'database' => config('omr.master.database', 'data_for_omr'),
        ])]);
    }

    public function getConnectionName()
    {
        self::ensureConnection();

        return self::CONNECTION;
    }

    /** Names in the master tables sometimes contain HTML entities such as "&amp;". */
    protected static function clean(?string $v): string
    {
        return trim(html_entity_decode((string) $v, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    /** True when the master database can be reached (the exam form still works without it). */
    public static function available(): bool
    {
        try {
            self::ensureConnection();
            $schema = \Illuminate\Support\Facades\Schema::connection(self::CONNECTION);
            foreach (['course_master', 'subject_master', 'component_master', 'examination_drive_component_maps'] as $t) {
                if (! $schema->hasTable($t)) {
                    return false;
                }
            }

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
