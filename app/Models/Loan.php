<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Loan extends Model
{
    use HasFactory;

    const TARIF_DENDA = 2000;

    protected $fillable = [
        'book_id',
        'member_id',
        'tanggal_pinjam',
        'tanggal_kembali_rencana',
        'tanggal_kembali',
        'denda',
        'status',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali_rencana' => 'date',
        'tanggal_kembali' => 'date',
        'denda' => 'integer',
    ];

    protected $appends = [
        'hari_terlambat',
        'perkiraan_denda',
    ];

    protected function hariTerlambat(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->tanggal_kembali_rencana) {
                    return 0;
                }

                $tanggalAcuan = $this->tanggal_kembali ?? now();

                return max(
                    0,
                    (int) $this->tanggal_kembali_rencana
                        ->copy()
                        ->startOfDay()
                        ->diffInDays($tanggalAcuan->copy()->startOfDay(), false)
                );
            }
        );
    }

    protected function perkiraanDenda(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->hari_terlambat * self::TARIF_DENDA
        );
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
