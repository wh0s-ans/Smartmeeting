<?php
namespace App\Http\Controllers;
use App\Models\Cours; use App\Models\User; use App\Models\CoursParticipant;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth;

class CoursController extends Controller {

  public function index(Request $req) {
    $user = Auth::user();
    $q = Cours::with(['professeur','participants','fichiers']);
    if($user->isEtudiant()) {
      $q->whereHas('participants', fn($p) => $p->where('user_id',$user->id));
    } elseif($user->isProfesseur()) {
      $q->where('professeur_id',$user->id);
    }
    // directeur sees all
    if($req->statut) $q->where('statut',$req->statut);
    $cours = $q->orderBy('date_cours','asc')->orderBy('heure_debut','asc')->paginate(12);
    $allCours = Cours::with(['professeur','participants','fichiers'])->get(); // for stats
    return view('cours.index', compact('cours','allCours'));
  }

  /**
   * Page dédiée supports/fichiers d'un cours
   * Accessible : professeur (propriétaire), étudiant inscrit, directeur
   */
  public function show(Cours $cour) {
    $user = Auth::user();

    $autorise = match($user->role) {
      'admin'      => false,
      'directeur'  => true,
      'professeur' => (int)$cour->professeur_id === (int)$user->id,
      'etudiant'   => $cour->participants()->where('user_id', $user->id)->exists(),
      default      => false,
    };

    if (!$autorise) abort(403, 'Accès non autorisé.');

    $cour->load(['professeur', 'participants.user', 'fichiers.uploader']);
    return view('cours.show', compact('cour'));
  }

  public function create() {
    $this->authorize_role(['professeur']);
    $etudiants = User::where('role','etudiant')->get();
    return view('cours.edit', compact('etudiants'));
  }

  public function store(Request $req) {
    $this->authorize_role(['professeur']);
    $req->validate(['titre'=>'required','date_cours'=>'required|date','heure_debut'=>'required','duree'=>'required|integer']);
    $cours = Cours::create([
      'titre'         => $req->titre,
      'matiere'       => $req->matiere,
      'description'   => $req->description,
      'niveau'        => $req->niveau,
      'date_cours'    => $req->date_cours,
      'heure_debut'   => $req->heure_debut,
      'duree'         => $req->duree,
      'statut'        => 'A venir',
      'lien_visio'    => $req->lien_visio,
      'professeur_id' => Auth::id(),
    ]);
    if($req->etudiants) {
      foreach($req->etudiants as $uid) {
        CoursParticipant::create(['cours_id'=>$cours->id,'user_id'=>$uid,'presence'=>false]);
      }
    }
    return redirect()->route('cours.index')->with('success','Cours créé avec succès !');
  }

  public function edit(Cours $cour) {
    $this->authorize_role(['professeur']);
    $etudiants = User::where('role','etudiant')->get();
    return view('cours.edit', ['cours'=>$cour,'etudiants'=>$etudiants]);
  }

  public function update(Request $req, Cours $cour) {
    $this->authorize_role(['professeur']);
    $cour->update([
      'titre'       => $req->titre,
      'matiere'     => $req->matiere,
      'description' => $req->description,
      'niveau'      => $req->niveau,
      'date_cours'  => $req->date_cours,
      'heure_debut' => $req->heure_debut,
      'duree'       => $req->duree,
      'lien_visio'  => $req->lien_visio,
    ]);
    $cour->participants()->delete();
    if($req->etudiants) {
      foreach($req->etudiants as $uid) {
        CoursParticipant::create(['cours_id'=>$cour->id,'user_id'=>$uid,'presence'=>false]);
      }
    }
    return redirect()->route('cours.index')->with('success','Cours mis à jour !');
  }

  public function destroy(Cours $cour) {
    $cour->delete();
    return redirect()->route('cours.index')->with('success','Cours supprimé.');
  }

  public function room(Cours $cour) {
    $cour->load(['professeur','participants.user','fichiers.uploader']);
    if($cour->statut === 'A venir') $cour->update(['statut'=>'En cours']);
    return view('cours.room', compact('cour'));
  }

  public function end(Cours $cour) {
    $cour->update(['statut'=>'Termine']);
    return redirect()->route('cours.index')->with('success','Cours terminé !');
  }

  private function authorize_role(array $roles) {
    if(!in_array(Auth::user()->role, $roles)) {
      abort(403, 'Accès non autorisé.');
    }
  }
}
