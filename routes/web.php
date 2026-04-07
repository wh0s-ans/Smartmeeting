<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\CalendrierController;
use App\Http\Controllers\RessourceController;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware(['auth'])->group(function () {
  // Recherche globale
  Route::get('/search', App\Http\Controllers\SearchController::class)->name('search');
  Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

  // Calendrier
  Route::get('/calendrier', [CalendrierController::class,'index'])->name('calendrier.index');

  // Reunions
  Route::resource('meetings', MeetingController::class);
  Route::get('/meetings/{meeting}/room',  [MeetingController::class,'room'])->name('meetings.room');
  Route::patch('/meetings/{meeting}/end', [MeetingController::class,'end'])->name('meetings.end');

  // Cours à distance
  Route::resource('cours', CoursController::class);

  // Page supports/fichiers d'un cours (avant les routes spécifiques pour éviter conflits)
  Route::get('/cours/{cour}/supports', [CoursController::class,'show'])->name('cours.show');

  // Fichiers de cours
  Route::post('/cours/{cour}/fichiers',             [App\Http\Controllers\CoursFichierController::class,'store'])->name('cours.fichiers.store');
  Route::get('/cours/{cour}/fichiers/{fichier}/dl', [App\Http\Controllers\CoursFichierController::class,'download'])->name('cours.fichiers.download');
  Route::delete('/cours/{cour}/fichiers/{fichier}', [App\Http\Controllers\CoursFichierController::class,'destroy'])->name('cours.fichiers.destroy');

  Route::get('/cours/{cour}/room',  [CoursController::class,'room'])->name('cours.room');
  Route::patch('/cours/{cour}/end', [CoursController::class,'end'])->name('cours.end');

  // Ressources partagées (tous profs upload / étudiants download)
  Route::get('/ressources', [RessourceController::class,'index'])->name('ressources.index');
  Route::post('/ressources', [RessourceController::class,'store'])->name('ressources.store');
  Route::get('/ressources/{ressource}/dl', [RessourceController::class,'download'])->name('ressources.download');
  Route::delete('/ressources/{ressource}', [RessourceController::class,'destroy'])->name('ressources.destroy');

  // Tasks, Reports, Stats, Participants
  Route::resource('tasks', TaskController::class)->only(['index','update']);
  Route::get('/report',            [ReportController::class,'index'])->name('report.index');
  Route::get('/report/{meeting}',  [ReportController::class,'show'])->name('report.show');
  Route::get('/report/{meeting}/pdf', [ReportController::class,'pdf'])->name('report.pdf');
  Route::get('/stats',             [StatsController::class,'index'])->name('stats.index');
  Route::get('/participants',      [ParticipantController::class,'index'])->name('participants.index');
});

require __DIR__.'/auth.php';
