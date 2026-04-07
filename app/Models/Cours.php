<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Cours extends Model {
  protected $table = 'cours';
  protected $fillable = ['titre','matiere','description','niveau','date_cours','heure_debut','duree','statut','lien_visio','fichier','professeur_id'];
  public function professeur()    { return $this->belongsTo(User::class,'professeur_id'); }
  public function participants()  { return $this->hasMany(CoursParticipant::class); }
  public function etudiants()     { return $this->hasManyThrough(User::class, CoursParticipant::class,'cours_id','id','id','user_id'); }
  public function fichiers()      { return $this->hasMany(CoursFichier::class)->orderBy('created_at','desc'); }
}
