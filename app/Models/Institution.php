<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Institution extends Model
{
    use HasFactory;

    protected $table = 'institution';

    protected $fillable = [
        'institution_type',
        'name',
        'slug',
        'welcome_note',
        'founder',
        'address',
        'phone',
        'college',
        'website',
        'map',
        'image',
        'logo',
        'about_text',
        'about_image',
        'principal_image',
        'leadership_message_type',
        'leadership_message',
        'email',
        'facebook_url',
        'instagram_url',
        'linkedin_url',
        'x_url',
        'threads_url',
        'tiktok_url',
        'show_facebook',
        'show_instagram',
        'show_linkedin',
        'show_website',
        'show_x',
        'show_threads',
        'show_tiktok',
    ];

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }


    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}


