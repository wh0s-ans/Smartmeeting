<?php
namespace App\Http\Controllers;
use App\Models\User;
class ParticipantController extends Controller {
  public function index() {
    $users = User::with(['participants','coursCreated','coursInscrits'])->get();
    return view('participants.index', compact('users'));
  }
}
