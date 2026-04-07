<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
  use HasFactory, Notifiable;
  protected $fillable = ['name','email','password','role'];
  protected $hidden   = ['password','remember_token'];
  protected $casts    = ['email_verified_at'=>'datetime','password'=>'hashed'];
  public function participants()   { return $this->hasMany(Participant::class); }
  public function coursCreated()   { return $this->hasMany(Cours::class,'professeur_id'); }
  public function coursInscrits()  { return $this->hasMany(CoursParticipant::class); }
  public function isAdmin()        { return $this->role === 'admin'; }
  public function isDirecteur()    { return $this->role === 'directeur'; }
  public function isProfesseur()   { return $this->role === 'professeur'; }
  public function isEtudiant()     { return $this->role === 'etudiant'; }
  public function canAccessReunions()  { return in_array($this->role,['admin','directeur','professeur']); }
  public function canCreateReunions()  { return in_array($this->role,['admin','directeur']); }
  public function canAccessCours()     { return in_array($this->role,['professeur','etudiant','directeur']); }
  public function canCreateCours()     { return $this->role === 'professeur'; }
}
