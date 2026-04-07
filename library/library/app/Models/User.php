<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use Notifiable, HasFactory;

    protected $fillable = [
        'name','email','password','role','student_code'
    ];

    protected $hidden = ['password','remember_token'];

    public function loans(){ return $this->hasMany(Loan::class); }
    public function reservations(){ return $this->hasMany(Reservation::class); }
    public function fines(){ return $this->hasMany(Fine::class); }

    public function isAdmin(){ return $this->role === 'admin'; }
    public function isLibrarian(){ return $this->role === 'librarian'; }
    public function isStudent(){ return $this->role === 'student'; }
}
