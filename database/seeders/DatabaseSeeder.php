<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User; use App\Models\Meeting; use App\Models\Participant;
use App\Models\Agenda; use App\Models\Task; use App\Models\Decision;
use App\Models\Cours; use App\Models\CoursParticipant;
class DatabaseSeeder extends Seeder {
  public function run(): void {
    $u1 = User::create(['name'=>'Ahmed Karimi',  'email'=>'admin@smartmeeting.ma',     'password'=>Hash::make('password'),'role'=>'admin']);
    $u2 = User::create(['name'=>'Omar Tazi',     'email'=>'directeur@smartmeeting.ma', 'password'=>Hash::make('password'),'role'=>'directeur']);
    $u3 = User::create(['name'=>'Sara Mansouri', 'email'=>'prof1@smartmeeting.ma',     'password'=>Hash::make('password'),'role'=>'professeur']);
    $u4 = User::create(['name'=>'Yassine Morin', 'email'=>'prof2@smartmeeting.ma',     'password'=>Hash::make('password'),'role'=>'professeur']);
    $u5 = User::create(['name'=>'Lina Benali',   'email'=>'etudiant1@smartmeeting.ma', 'password'=>Hash::make('password'),'role'=>'etudiant']);
    $u6 = User::create(['name'=>'Nadia Rachidi', 'email'=>'etudiant2@smartmeeting.ma', 'password'=>Hash::make('password'),'role'=>'etudiant']);
    $u7 = User::create(['name'=>'Karim Saidi',   'email'=>'etudiant3@smartmeeting.ma', 'password'=>Hash::make('password'),'role'=>'etudiant']);

    $meetingUsers = [$u1,$u2,$u3,$u4];
    $etudiants    = [$u5,$u6,$u7];
    $profs        = [$u3,$u4];

    $meetingsData = [
      ['titre'=>'Conseil pédagogique — Semestre 2','type'=>'Comité de pilotage','lieu'=>'Salle A','date_reunion'=>now()->toDateString(),'heure_debut'=>'09:00','duree'=>120,'statut'=>'A venir','priorite'=>'Important'],
      ['titre'=>'Réunion de suivi hebdomadaire','type'=>'Réunion de suivi','lieu'=>'Salle B','date_reunion'=>now()->toDateString(),'heure_debut'=>'14:00','duree'=>60,'statut'=>'A venir','priorite'=>'Normal'],
      ['titre'=>'Commission examens PFE','type'=>'Réunion de lancement','lieu'=>'Amphi 1','date_reunion'=>now()->addDays(3)->toDateString(),'heure_debut'=>'10:00','duree'=>90,'statut'=>'A venir','priorite'=>'Urgent'],
      ['titre'=>'Bilan pédagogique Janvier','type'=>'Réunion de suivi','lieu'=>'Salle de conférence','date_reunion'=>now()->subDays(5)->toDateString(),'heure_debut'=>'10:00','duree'=>60,'statut'=>'Terminee','priorite'=>'Normal'],
      ['titre'=>'Réunion budget département','type'=>'Comité de pilotage','lieu'=>'Bureau direction','date_reunion'=>now()->addDays(7)->toDateString(),'heure_debut'=>'11:00','duree'=>90,'statut'=>'A venir','priorite'=>'Important'],
      ['titre'=>'Planning examens S2','type'=>'Réunion de planification','lieu'=>'Salle A','date_reunion'=>now()->addDays(14)->toDateString(),'heure_debut'=>'09:30','duree'=>120,'statut'=>'A venir','priorite'=>'Urgent'],
    ];
    foreach($meetingsData as $md) {
      $m = Meeting::create(array_merge($md, ['createur_id'=>$u1->id]));
      foreach($meetingUsers as $i => $u) {
        Participant::create(['meeting_id'=>$m->id,'user_id'=>$u->id,'role_reunion'=>$i===0?'Animateur':($i===1?'Rapporteur':'Participant'),'presence'=>$m->statut==='Terminee']);
      }
      foreach([['Accueil et tour de table',10,1],['Point principal',30,2],['Questions et clôture',10,3]] as [$t,$d,$o]) {
        Agenda::create(['meeting_id'=>$m->id,'titre'=>$t,'duree'=>$d,'ordre'=>$o,'statut'=>'En attente']);
      }
    }

    $coursData = [
      ['titre'=>'Introduction à l\'algorithmique','matiere'=>'Informatique','description'=>'Bases de l algorithme, complexite et structures de donnees','niveau'=>'L1','date_cours'=>now()->toDateString(),'heure_debut'=>'08:00','duree'=>90,'statut'=>'A venir','lien_visio'=>'https://zoom.us/j/example','prof'=>$u3],
      ['titre'=>'Mathematiques — Algebre lineaire','matiere'=>'Mathematiques','description'=>'Matrices, vecteurs, espaces vectoriels et applications lineaires','niveau'=>'L2','date_cours'=>now()->toDateString(),'heure_debut'=>'10:00','duree'=>90,'statut'=>'A venir','lien_visio'=>null,'prof'=>$u4],
      ['titre'=>'Programmation orientee objet — PHP','matiere'=>'Developpement Web','description'=>'POO avancee avec PHP, design patterns et Laravel','niveau'=>'L3','date_cours'=>now()->addDays(1)->toDateString(),'heure_debut'=>'14:00','duree'=>120,'statut'=>'A venir','lien_visio'=>'https://teams.microsoft.com/example','prof'=>$u3],
      ['titre'=>'Bases de donnees avancees','matiere'=>'Informatique','description'=>'SQL avance, transactions, securite et optimisation','niveau'=>'M1','date_cours'=>now()->subDays(3)->toDateString(),'heure_debut'=>'09:00','duree'=>90,'statut'=>'Termine','lien_visio'=>null,'prof'=>$u4],
      ['titre'=>'Reseaux et protocoles','matiere'=>'Reseaux','description'=>'TCP/IP, routage, securite reseau','niveau'=>'L2','date_cours'=>now()->addDays(4)->toDateString(),'heure_debut'=>'08:00','duree'=>90,'statut'=>'A venir','lien_visio'=>null,'prof'=>$u3],
      ['titre'=>'Systemes d exploitation','matiere'=>'Informatique','description'=>'Linux, gestion des processus et memoire','niveau'=>'L2','date_cours'=>now()->addDays(8)->toDateString(),'heure_debut'=>'10:00','duree'=>120,'statut'=>'A venir','lien_visio'=>null,'prof'=>$u4],
    ];
    foreach($coursData as $cd) {
      $prof = $cd['prof'];
      unset($cd['prof']);
      $cours = Cours::create(array_merge($cd, ['professeur_id'=>$prof->id]));
      foreach($etudiants as $e) {
        CoursParticipant::create(['cours_id'=>$cours->id,'user_id'=>$e->id,'presence'=>$cours->statut==='Termine']);
      }
    }

    $tasks = [
      ['titre'=>'Preparer supports PFE','priorite'=>'Urgent','statut'=>'En retard','responsable'=>'Sara Mansouri'],
      ['titre'=>'Corriger copies examen S1','priorite'=>'Important','statut'=>'En cours','responsable'=>'Yassine Morin'],
      ['titre'=>'Reserver salle de conference','priorite'=>'Normal','statut'=>'En cours','responsable'=>'Ahmed Karimi'],
      ['titre'=>'Valider planning pedagogique','priorite'=>'Important','statut'=>'En cours','responsable'=>'Omar Tazi'],
      ['titre'=>'Envoyer convocations conseil','priorite'=>'Normal','statut'=>'Terminee','responsable'=>'Ahmed Karimi'],
    ];
    foreach($tasks as $t) {
      Task::create(array_merge($t,['deadline'=>now()->addDays(rand(1,10))->toDateString()]));
    }

    if(Meeting::where('statut','Terminee')->exists()) {
      $done = Meeting::where('statut','Terminee')->first();
      Decision::create(['meeting_id'=>$done->id,'texte'=>'Validation du calendrier pedagogique S2']);
      Decision::create(['meeting_id'=>$done->id,'texte'=>'Recrutement 2 enseignants vacataires']);
    }
  }
}
