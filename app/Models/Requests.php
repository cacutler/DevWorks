<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
/**
 * @property int $id
 * @property int $client_id
 * @property int|null $developer_id
 * @property string $project_title
 * @property string|null $project_description
 * @property string|null $lower_bound
 * @property string|null $upper_bound
 * @property string|null $pay_rate
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['client_id', 'developer_id', 'project_title', 'project_description', 'lower_bound', 'upper_bound', 'pay_rate'])]
class Requests extends Model {
    protected function casts(): array {
        return ['lower_bound' => 'decimal:2', 'upper_bound' => 'decimal:2', 'pay_rate' => 'decimal:2'];
    }
    public function client(): BelongsTo {
        return $this->belongsTo(User::class, 'client_id');
    }
    public function developer(): BelongsTo {
        return $this->belongsTo(User::class, 'developer_id');
    }
}
