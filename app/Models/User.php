<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// Import model-model yang dibutuhkan jika letaknya berbeda folder, 
// tetapi jika sama-sama di App\Models, ini opsional/otomatis.
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Experience;
use App\Models\Contact;

class User extends Authenticatable implements FilamentUser
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Eloquent untuk Portofolio
    |--------------------------------------------------------------------------
    */

    /**
     * Relasi One-to-One ke Profile
     */
    public function profile()
{
    return $this->hasOne(Profile::class);
}

public function about()
{
    return $this->hasOne(About::class);
}

public function skills()
{
    return $this->hasMany(Skill::class);
}

public function experiences()
{
    return $this->hasMany(Experience::class);
}

public function projects()
{
    return $this->hasMany(Project::class);
}

public function contacts()
{
    return $this->hasMany(Contact::class);
}
}