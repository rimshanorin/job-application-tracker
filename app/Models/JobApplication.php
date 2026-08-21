<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'job_title',
        'location',
        'job_type',
        'status',
        'salary',
        'job_url',
        'applied_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'applied_date' => 'date',
             'status' => ApplicationStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
