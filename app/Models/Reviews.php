<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
/**
 * @property int $id
 * @property int $client_id
 * @property int $developer_id
 * @property string $message
 * @property int|null $rating
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['client_id', 'developer_id', 'message', 'rating'])]
class Reviews extends Model {
    protected function casts(): array {
        return ['rating' => 'integer'];
    }
    public function client(): BelongsTo {
        return $this->belongsTo(User::class, 'client_id');
    }
    public function developer(): BelongsTo {
        return $this->belongsTo(User::class, 'developer_id');
    }
}
