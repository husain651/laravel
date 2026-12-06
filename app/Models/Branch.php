<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $address
 * @property string $phone
 * @property string|null $email
 * @property string|null $opening_hours
 * @property bool $is_active
 */
class Branch extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'opening_hours',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
