<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Simple helper untuk mencatat aktivitas sistem ke tabel activity_logs.
 *
 * Usage:
 *   ActivityLogger::log('loan.created', 'Peminjaman buku X oleh Y', $loan, ['book_id' => 1]);
 *   ActivityLogger::log('fine.paid', 'Denda dilunasi');
 */
class ActivityLogger
{
    /**
     * Catat aktivitas.
     *
     * @param  string      $action      e.g. 'loan.created', 'book.deleted'
     * @param  string      $description Deskripsi singkat (Bahasa Indonesia)
     * @param  Model|null  $model       Eloquent model yang terlibat (polimorfik)
     * @param  array       $metadata    Data tambahan sebagai JSON
     * @param  int|null    $userId      Override user ID (default: auth user)
     */
    public static function log(
        string $action,
        string $description,
        ?Model $model    = null,
        array  $metadata = [],
        ?int   $userId   = null
    ): void {
        try {
            ActivityLog::create([
                'user_id'     => $userId ?? auth()->id(),
                'action'      => $action,
                'description' => $description,
                'model_type'  => $model ? get_class($model) : null,
                'model_id'    => $model?->getKey(),
                'metadata'    => !empty($metadata) ? $metadata : null,
            ]);
        } catch (\Throwable) {
            // Jangan crash aplikasi karena kegagalan log
        }
    }
}
