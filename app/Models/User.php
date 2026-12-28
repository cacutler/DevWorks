<?php

namespace App\Models;

use App\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $first_name
 * @property string $middle_name
 * @property string $last_name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string|null $phone
 * @property string $username
 * @property string $password
 * @property UserRole $role
 * @property string|null $pay_rate
 * @property string|null $lower_pay_range
 * @property string|null $upper_pay_range
 * @property string|null $skills
 * @property string|null $goals
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['first_name', 'middle_name', 'last_name', 'email', 'phone', 'username', 'password', 'role', 'pay_rate', 'lower_pay_range', 'upper_pay_range', 'skills', 'goals'])]
#[Hidden(['password', 'remember_token'])]
#[Appends(['full_name'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'role' => UserRole::class, 'pay_rate' => 'decimal:2', 'lower_pay_range' => 'decimal:2', 'upper_pay_range' => 'decimal:2'];
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn (): string => collect([$this->first_name, $this->middle_name, $this->last_name])->filter()->implode(' '));
    }

    public function requests(): HasMany
    {
        return $this->hasMany(Requests::class, 'client_id');
    }

    public function assignedRequests(): HasMany
    {
        return $this->hasMany(Requests::class, 'developer_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Reviews::class, 'client_id');
    }

    public function developerReviews(): HasMany
    {
        return $this->hasMany(Reviews::class, 'developer_id');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonials::class, 'client_id');
    }

    public function developerTestimonials(): HasMany
    {
        return $this->hasMany(Testimonials::class, 'developer_id');
    }
}
