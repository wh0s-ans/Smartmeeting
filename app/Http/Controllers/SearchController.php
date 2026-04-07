<?php
namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Cours;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q    = trim($request->get('q', ''));
        $user = Auth::user();

        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $results = collect();

        // ── Réunions ──
        if ($user->canAccessReunions()) {
            $meetings = Meeting::where('titre', 'like', "%{$q}%")
                ->orWhere('lieu', 'like', "%{$q}%")
                ->orWhere('type', 'like', "%{$q}%")
                ->limit(4)->get();

            foreach ($meetings as $m) {
                $results->push([
                    'type'    => 'reunion',
                    'icon'    => 'fa-calendar-days',
                    'color'   => '#0A7EA4',
                    'label'   => 'Réunion',
                    'titre'   => $m->titre,
                    'sub'     => $m->lieu . ' · ' . \Carbon\Carbon::parse($m->date_reunion)->translatedFormat('d M Y'),
                    'url'     => route('meetings.index'),
                    'statut'  => $m->statut,
                ]);
            }
        }

        // ── Cours ──
        if ($user->canAccessCours()) {
            $coursQ = Cours::where('titre', 'like', "%{$q}%")
                ->orWhere('matiere', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%");

            if ($user->isEtudiant()) {
                $coursQ->whereHas('participants', fn($p) => $p->where('user_id', $user->id));
            } elseif ($user->isProfesseur()) {
                $coursQ->where('professeur_id', $user->id);
            }

            foreach ($coursQ->limit(4)->get() as $c) {
                $results->push([
                    'type'   => 'cours',
                    'icon'   => 'fa-chalkboard-user',
                    'color'  => '#7C3AED',
                    'label'  => 'Cours',
                    'titre'  => $c->titre,
                    'sub'    => ($c->matiere ?? '') . ' · ' . \Carbon\Carbon::parse($c->date_cours)->translatedFormat('d M Y'),
                    'url'    => route('cours.show', $c->id),
                    'statut' => $c->statut,
                ]);
            }
        }

        // ── Tâches ──
        $tasks = Task::where('titre', 'like', "%{$q}%")
            ->orWhere('responsable', 'like', "%{$q}%")
            ->limit(3)->get();

        foreach ($tasks as $t) {
            $results->push([
                'type'   => 'tache',
                'icon'   => 'fa-list-check',
                'color'  => '#D97706',
                'label'  => 'Tâche',
                'titre'  => $t->titre,
                'sub'    => 'Responsable : ' . ($t->responsable ?? 'N/A') . ' · ' . $t->statut,
                'url'    => route('tasks.index'),
                'statut' => $t->statut,
            ]);
        }

        // ── Utilisateurs (admin/directeur seulement) ──
        if ($user->isAdmin() || $user->isDirecteur()) {
            $users = User::where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->limit(3)->get();

            foreach ($users as $u) {
                $results->push([
                    'type'   => 'user',
                    'icon'   => 'fa-user',
                    'color'  => '#16A34A',
                    'label'  => ucfirst($u->role),
                    'titre'  => $u->name,
                    'sub'    => $u->email,
                    'url'    => route('participants.index'),
                    'statut' => null,
                ]);
            }
        }

        return response()->json(['results' => $results->take(10)->values()]);
    }
}
