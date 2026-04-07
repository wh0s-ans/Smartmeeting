<?php
namespace App\Http\Controllers;

use App\Models\Ressource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RessourceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $ressources = Ressource::with('uploader')->orderByDesc('created_at')->paginate(20);
        return view('ressources.index', compact('ressources', 'user'));
    }

    public function store(Request $req)
    {
        if (Auth::user()->role !== 'professeur') {
            abort(403);
        }

        $req->validate([
            'fichier' => [
                'required', 'file',
                'max:51200', // 50 Mo
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,zip,rar,jpg,jpeg,png,gif',
            ],
        ], [
            'fichier.max'   => 'Le fichier ne doit pas dépasser 50 Mo.',
            'fichier.mimes' => 'Format non supporté (PDF, Word, Excel, PowerPoint, images, ZIP acceptés).',
        ]);

        $file        = $req->file('fichier');
        $nomOriginal = $file->getClientOriginalName();
        $nomStocke   = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $file->storeAs('ressources', $nomStocke);

        Ressource::create([
            'uploaded_by'  => Auth::id(),
            'nom_original' => $nomOriginal,
            'nom_fichier'  => $nomStocke,
            'type_mime'    => $file->getMimeType(),
            'taille'       => $file->getSize(),
        ]);

        return back()->with('success', "Fichier « {$nomOriginal} » uploadé avec succès !");
    }

    public function download(Ressource $ressource)
    {
        $path = "ressources/{$ressource->nom_fichier}";
        if (!Storage::exists($path)) {
            return back()->with('error', 'Fichier introuvable sur le serveur.');
        }
        return Storage::download($path, $ressource->nom_original);
    }

    public function destroy(Ressource $ressource)
    {
        if (Auth::user()->role !== 'professeur') {
            abort(403);
        }

        Storage::delete("ressources/{$ressource->nom_fichier}");
        $ressource->delete();

        return back()->with('success', 'Fichier supprimé.');
    }
}
