<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Courses::class);
    }

    /**
     * Mengambil ulasan terbaru dengan batasan limit, termasuk nama pengguna dan kursus.
     *
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getLatestReviews($limit = 6)
    {
        return self::with(['user', 'course'])
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->get();
    }
}
