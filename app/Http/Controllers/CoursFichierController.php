<?php
namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\CoursFichier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CoursFichierController extends Controller
{
    /** Upload un fichier sur un cours (professeur only) */
    public function store(Request $req, Cours $cour)
    {
        // Seul le prof du cours peut uploader
        if (Auth::user()->role !== 'professeur' || $cour->professeur_id !== Auth::id()) {
            abort(403);
        }

        $req->validate([
            'fichier' => [
                'required', 'file',
                'max:51200', // 50 Mo max
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,zip,rar,jpg,jpeg,png,gif',
            ],
        ], [
            'fichier.max'   => 'Le fichier ne doit pas dépasser 50 Mo.',
            'fichier.mimes' => 'Format non supporté (PDF, Word, Excel, PowerPoint, images, ZIP acceptés).',
        ]);

        $file        = $req->file('fichier');
        $nomOriginal = $file->getClientOriginalName();
        $nomStocke   = Str::uuid() . '.' . $file->getClientOriginalExtension();

        // Stockage dans storage/app/cours/{cours_id}/
        $file->storeAs("cours/{$cour->id}", $nomStocke);

        CoursFichier::create([
            'cours_id'     => $cour->id,
            'uploaded_by'  => Auth::id(),
            'nom_original' => $nomOriginal,
            'nom_fichier'  => $nomStocke,
            'type_mime'    => $file->getMimeType(),
            'taille'       => $file->getSize(),
        ]);

        return back()->with('success', "Fichier « {$nomOriginal} » uploadé avec succès !");
    }

    /** Téléchargement (prof + étudiant inscrit + directeur) */
    public function download(Cours $cour, CoursFichier $fichier)
    {
        $user = Auth::user();

        $autorise = match($user->role) {
            'admin'      => false, // admin n'a pas accès aux cours
            'directeur'  => true,
            'professeur' => $cour->professeur_id === $user->id,
            'etudiant'   => $cour->participants()->where('user_id', $user->id)->exists(),
            default      => false,
        };

        if (!$autorise) abort(403);

        $path = "cours/{$cour->id}/{$fichier->nom_fichier}";

        if (!Storage::exists($path)) {
            return back()->with('error', 'Fichier introuvable sur le serveur.');
        }

        return Storage::download($path, $fichier->nom_original);
    }

    /** Suppression (prof du cours uniquement) */
    public function destroy(Cours $cour, CoursFichier $fichier)
    {
        if (Auth::user()->role !== 'professeur' || $cour->professeur_id !== Auth::id()) {
            abort(403);
        }

        Storage::delete("cours/{$cour->id}/{$fichier->nom_fichier}");
        $fichier->delete();

        return back()->with('success', 'Fichier supprimé.');
    }
}
