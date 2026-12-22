<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
/**
 * @property int $id
 * @property int $client_id
 * @property int|null $developer_id
 * @property string $project_title
 * @property string|null $project_description
 * @property float|null $lower_bound
 * @property float|null $upper_bound
 * @property float|null $pay_rate
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Requests extends Model {
    //
}
