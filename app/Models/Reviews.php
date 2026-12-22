<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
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
class Reviews extends Model {

}
