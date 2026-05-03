<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name','email','password','role',
        'phone','specialty','dob','avatar',
    ];

    protected $hidden   = ['password','remember_token'];
    protected $casts    = ['email_verified_at' => 'datetime', 'dob' => 'date'];

    public function isAdmin():   bool { return $this->role === 'admin';   }
    public function isDoctor():  bool { return $this->role === 'doctor';  }
    public function isPatient(): bool { return $this->role === 'patient'; }

    public function isDoctorOrAdmin(): bool
    {
        return in_array($this->role, ['admin','doctor']);
    }

    public function appointmentsAsPatient()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    public function appointmentsAsDoctor()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'patient_id');
    }

    public function medicalRecordsWritten()
    {
        return $this->hasMany(MedicalRecord::class, 'doctor_id');
    }

    public function avatarUrl(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name)
              . '&background=0ea5e9&color=fff&size=128';
    }

    public function roleLabel(): string
    {
        return match($this->role) {
            'admin'   => '⚙️ Admin',
            'doctor'  => '👨‍⚕️ Doctor',
            'patient' => '🏥 Patient',
            default   => $this->role,
        };
    }
}
