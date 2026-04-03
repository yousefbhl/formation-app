<?php
namespace App\Models;

use App\Enums\SessionMode;
use App\Enums\SessionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FormationSession extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'formation_id','trainer_id','start_date','end_date',
        'capacity','mode','city','meeting_link','status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date'   => 'datetime',
        'mode'       => SessionMode::class,
        'status'     => SessionStatus::class,
    ];

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function getAvailableSeats(): int
    {
        return $this->capacity - $this->enrollments()
            ->where('status', '!=', 'cancelled')->count();
    }

    public function hasAvailableSeats(): bool
    {
        return $this->getAvailableSeats() > 0;
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now());
    }
}
