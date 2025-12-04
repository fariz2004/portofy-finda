<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'main_role',
        'hero_image',
        'hero_description',
        'about_description',
        'quote_description',
        'quote_maker',
        'link_facebook',
        'link_x',
        'link_instagram',
        'link_tiktok',
        'email',
        'phone',
        'address',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function roles()
    {
        return $this->hasMany(Role::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function portfolioItems()
    {
        return $this->hasMany(PortfolioItem::class);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }

    public function stats()
    {
        return $this->hasMany(Stat::class);
    }

    public function educations()
    {
        return $this->hasMany(Education::class);
    }

    public function blogPosts()
    {
        return $this->hasMany(BlogPost::class);
    }

    public function contactMessages()
    {
        return $this->hasMany(ContactMessage::class);
    }
}
