<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Rythme;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public function mesArticles() {
        return $this->hasMany(Article::class, "user_id");
    }

    public function avis() {
        return $this->hasMany(Avis::class, "user_id");
    }

    public function likes() {
        return $this->belongsToMany(Article::class, 'likes');
    }

    public function suivis() {
        return $this->belongsToMany(User::class, 'suivis', 'suiveur_id', 'suivi_id');
    }

    public function suiveurs() {
        return $this->belongsToMany(User::class, 'suivis', 'suivi_id', 'suiveur_id');
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Récupère les rythmes basés sur les articles likés (Approche Implicite)
     */
    public function rythmesPreferes()
    {
        return Rythme::query()
            ->join('articles', 'rythmes.id', '=', 'articles.rythme_id')
            ->join('likes', 'articles.id', '=', 'likes.article_id')
            ->where('likes.user_id', $this->id)
            ->select('rythmes.*')
            ->distinct()
            ->get();
    }

    public function estSuiviPar($user) {
        if (!$user) return false;
        return $this->suiveurs()->where('suiveur_id', $user->id)->exists();
    }
}

