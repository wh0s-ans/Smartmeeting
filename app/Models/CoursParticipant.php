<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CoursParticipant extends Model {
  protected $table = 'cours_participants';
  protected $fillable = ['cours_id','user_id','presence'];
  public function cours() { return $this->belongsTo(Cours::class); }
  public function user()  { return $this->belongsTo(User::class); }
}
