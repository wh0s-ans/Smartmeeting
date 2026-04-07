<?php
namespace App\Http\Controllers;
use App\Models\Meeting; use App\Models\Cours;
use Illuminate\Support\Facades\Auth;
class CalendrierController extends Controller {
  public function index() {
    $user = Auth::user();
    $meetings = collect();
    $cours = collect();
    if($user->canAccessReunions()) {
      $meetings = Meeting::with(['participants.user'])
        ->whereYear('date_reunion', now()->year)->get();
    }
    if($user->canAccessCours()) {
      $q = Cours::with(['professeur','participants']);
      if($user->isEtudiant()) $q->whereHas('participants', fn($p)=>$p->where('user_id',$user->id));
      elseif($user->isProfesseur()) $q->where('professeur_id',$user->id);
      $cours = $q->whereYear('date_cours', now()->year)->get();
    }
    $events = collect();
    foreach($meetings as $m) {
      $events->push([
        'id'    => 'meeting_'.$m->id,
        'title' => $m->titre,
        'date'  => $m->date_reunion,
        'time'  => $m->heure_debut,
        'duree' => $m->duree,
        'type'  => 'reunion',
        'statut'=> $m->statut,
        'lieu'  => $m->lieu,
        'priorite' => $m->priorite,
        'url'   => route('meetings.room', $m->id),
      ]);
    }
    foreach($cours as $c) {
      $events->push([
        'id'    => 'cours_'.$c->id,
        'title' => $c->titre,
        'date'  => $c->date_cours,
        'time'  => $c->heure_debut,
        'duree' => $c->duree,
        'type'  => 'cours',
        'statut'=> $c->statut,
        'lieu'  => $c->matiere ?? 'En ligne',
        'priorite' => 'Normal',
        'url'   => route('cours.room', $c->id),
      ]);
    }
    return view('calendrier.index', compact('events'));
  }
}
