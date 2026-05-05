<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Notifications\VerifyEmailNotification;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'city',
        'postal_code',
        'role',
        'google_id',
        'points',
        'theme_preference',
        'admin_theme',
        'login_count',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'points' => 'integer',
        'login_count' => 'integer',
        'last_login_at' => 'datetime',
    ];

    // Relationships
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function postComments()
    {
        return $this->hasMany(PostComment::class);
    }

    public function productViews()
    {
        return $this->hasMany(UserProductView::class);
    }

    // Methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    /**
     * Add points to user
     */
    public function addPoints($points, $reason = null)
    {
        $this->increment('points', $points);
        
        // Create notification
        \App\Models\Notification::create([
            'user_id' => $this->id,
            'type' => 'points',
            'title' => '🎁 Bạn nhận được ' . $points . ' điểm!',
            'message' => $reason ?? 'Cảm ơn bạn đã mua sắm tại NextTech!',
            'link' => route('profile'),
            'icon' => '⭐',
            'is_read' => false,
        ]);
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmailNotification);
    }
}

