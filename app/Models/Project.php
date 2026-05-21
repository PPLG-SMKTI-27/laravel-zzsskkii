<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
protected $fillable = [
    'title',        // <--- Tambahkan ini!
    'name',
    'description',
    'category',
    'image',
    'technologies',
    'status',
    'user_id',
];

    protected $casts = [
        'technologies' => 'array',
    ];

    public function getNameAttribute($value): string
    {
        return (string) ($value ?? $this->attributes['title'] ?? '');
    }

    /**
     * Ensure technologies is always an array
     */
    public function getTechnologiesAttribute($value)
    {
        if (is_null($value)) {
            return [];
        }
        
        if (is_array($value)) {
            return $value;
        }
        
        // If it's a string, try to parse it
        if (is_string($value)) {
            // If it's JSON, decode it
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
            
            // Otherwise, split by comma
            return array_map('trim', explode(',', $value));
        }
        
        return [];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
