<?php

namespace App\Models;

use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    public const STATUSES = ['pending' => 'Menunggu', 'approved' => 'Terbit', 'rejected' => 'Ditolak'];

    protected $fillable = ['name', 'rating', 'comment'];

    protected function casts(): array
    {
        return ['rating' => 'integer', 'moderated_at' => 'datetime'];
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', 'approved');
    }

    /** @return array{total:int, average:float, counts:array<int,int>} */
    public static function summary(): array
    {
        $counts = static::query()->published()->selectRaw('rating, count(*) as votes')
            ->groupBy('rating')->pluck('votes', 'rating')->map(fn ($count) => (int) $count);
        $total = $counts->sum();
        $points = $counts->map(fn ($votes, $rating) => $rating * $votes)->sum();

        return [
            'total' => $total,
            'average' => $total ? round($points / $total, 1) : 0.0,
            'counts' => $counts->all(),
        ];
    }
}
