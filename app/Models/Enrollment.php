<?php
namespace App\Models;

use App\Enums\EnrollmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Enrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id','formation_session_id','reference',
        'status','note','confirmed_at','cancelled_at',
    ];

    protected $casts = [
        'status'       => EnrollmentStatus::class,
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'note'         => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($enrollment) {
            $enrollment->reference = 'ENR-' . strtoupper(Str::random(8));
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function session()
    {
        return $this->belongsTo(FormationSession::class, 'formation_session_id');
    }
}
