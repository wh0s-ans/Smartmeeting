@extends('layouts.app')
@section('title', isset($cours) ? 'Modifier le cours' : 'Nouveau cours')
@section('styles')
<style>
.form-card{background:var(--surface);border-radius:var(--r-xl);border:1px solid var(--border);box-shadow:var(--shadow-md);overflow:hidden;max-width:760px;margin:0 auto;}
.form-header{background:linear-gradient(135deg,#4C1D95,#7C3AED 55%,#A855F7 100%);padding:24px 28px;position:relative;overflow:hidden;}
.form-header::before{content:'';position:absolute;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.05);right:-40px;top:-60px;}
.form-header h2{font-size:18px;font-weight:700;color:#fff;position:relative;z-index:1;}
.form-header p{font-size:12px;color:rgba(255,255,255,.7);margin-top:3px;position:relative;z-index:1;}
.form-body{padding:28px;}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-grid .full{grid-column:1/-1;}
.section-divider{font-size:11px;font-weight:700;color:var(--text-hint);text-transform:uppercase;letter-spacing:.8px;margin:20px 0 12px;padding-bottom:8px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:8px;}
.form-actions{display:flex;justify-content:flex-end;gap:10px;padding-top:20px;border-top:1px solid var(--border);margin-top:4px;}
.form-control:focus{border-color:var(--purple) !important;box-shadow:0 0 0 3px rgba(124,58,237,.12) !important;}
.user-checkbox{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:9px;border:1.5px solid var(--border);cursor:pointer;transition:all .15s;margin-bottom:7px;}
.user-checkbox:hover{border-color:var(--purple);background:var(--purple-light);}
.user-checkbox.checked{border-color:var(--purple);background:var(--purple-light);}
.user-checkbox input[type="checkbox"]{accent-color:var(--purple);width:15px;height:15px;flex-shrink:0;}
.uc-av{width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;flex-shrink:0;}
.uc-name{font-size:13px;font-weight:500;color:var(--text);}
.uc-role{font-size:11px;color:var(--text-hint);}
.lien-hint{font-size:11px;color:var(--text-hint);margin-top:4px;display:flex;align-items:center;gap:4px;}
.select-all-btn{font-size:11px;color:var(--purple);cursor:pointer;font-weight:600;display:flex;align-items:center;gap:4px;margin-bottom:10px;}
.select-all-btn:hover{opacity:.7;}
@media(max-width:640px){.form-grid{grid-template-columns:1fr;}.form-grid .full{grid-column:1;}}
</style>
@endsection
@section('content')
<div style="max-width:760px;margin:0 auto;">
  <div style="margin-bottom:16px;">
    <a href="{{ route('cours.index') }}" style="font-size:13px;color:var(--text-sub);display:flex;align-items:center;gap:6px;">
      <i class="fa-solid fa-arrow-left"></i> Retour aux cours
    </a>
  </div>

  <div class="form-card">
    <div class="form-header">
      <h2>{{ isset($cours) ? '✏️ Modifier le cours' : '🎓 Nouveau cours à distance' }}</h2>
      <p>{{ isset($cours) ? 'Modifiez les informations du cours' : 'Remplissez les informations pour créer un nouveau cours' }}</p>
    </div>
    <div class="form-body">
      <form method="POST" action="{{ isset($cours) ? route('cours.update', $cours->id) : route('cours.store') }}">
        @csrf
        @if(isset($cours)) @method('PUT') @endif

        <div class="section-divider"><i class="fa-solid fa-circle-info" style="color:var(--purple);"></i> Informations du cours</div>
        <div class="form-grid">
          <div class="form-group full">
            <label class="form-label">Titre du cours *</label>
            <input type="text" name="titre" class="form-control" placeholder="Ex: Introduction à l'algorithmique — L1 Info" value="{{ old('titre', $cours->titre ?? '') }}" required/>
          </div>
          <div class="form-group">
            <label class="form-label">Matière</label>
            <input type="text" name="matiere" class="form-control" placeholder="Ex: Informatique, Mathématiques..." value="{{ old('matiere', $cours->matiere ?? '') }}"/>
          </div>
          <div class="form-group">
            <label class="form-label">Niveau</label>
            <select name="niveau" class="form-control">
              <option value="">-- Sélectionner --</option>
              @foreach(['L1','L2','L3','M1','M2','Doctorat','Autre'] as $n)
                <option value="{{ $n }}" {{ old('niveau', $cours->niveau ?? '') === $n ? 'selected' : '' }}>{{ $n }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group full">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Décrivez le contenu du cours, les objectifs pédagogiques...">{{ old('description', $cours->description ?? '') }}</textarea>
          </div>
        </div>

        <div class="section-divider"><i class="fa-solid fa-clock" style="color:var(--purple);"></i> Date & Horaires</div>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Date du cours *</label>
            <input type="date" name="date_cours" class="form-control" value="{{ old('date_cours', isset($cours) ? \Carbon\Carbon::parse($cours->date_cours)->format('Y-m-d') : '') }}" required/>
          </div>
          <div class="form-group">
            <label class="form-label">Heure de début *</label>
            <input type="time" name="heure_debut" class="form-control" value="{{ old('heure_debut', isset($cours) ? \Carbon\Carbon::parse($cours->heure_debut)->format('H:i') : '') }}" required/>
          </div>
          <div class="form-group">
            <label class="form-label">Durée (minutes) *</label>
            <input type="number" name="duree" class="form-control" placeholder="90" min="15" max="480" value="{{ old('duree', $cours->duree ?? 90) }}" required/>
          </div>
        </div>

        <div class="section-divider"><i class="fa-solid fa-video" style="color:var(--purple);"></i> Lien de visioconférence (optionnel)</div>
        <div class="form-group">
          <label class="form-label">Lien de connexion</label>
          <input type="url" name="lien_visio" class="form-control" placeholder="https://zoom.us/... ou https://teams.microsoft.com/..." value="{{ old('lien_visio', $cours->lien_visio ?? '') }}"/>
          <div class="lien-hint">
            <i class="fa-brands fa-microsoft" style="color:#0A7EA4;"></i> Teams &nbsp;|&nbsp;
            <i class="fa-solid fa-video" style="color:#2D8CFF;"></i> Zoom &nbsp;|&nbsp;
            <i class="fa-brands fa-google" style="color:#EA4335;"></i> Google Meet
          </div>
        </div>

        <div class="section-divider"><i class="fa-solid fa-graduation-cap" style="color:var(--purple);"></i> Étudiants inscrits</div>
        <div onclick="selectAll()" class="select-all-btn"><i class="fa-solid fa-check-double"></i> Sélectionner tous les étudiants</div>
        @foreach($etudiants as $e)
        @php
          $isChecked = isset($cours) ? $cours->participants->contains('user_id', $e->id) : false;
        @endphp
        <div class="user-checkbox {{ $isChecked ? 'checked' : '' }}" onclick="toggleEtudiant(this)">
          <input type="checkbox" name="etudiants[]" value="{{ $e->id }}" {{ $isChecked ? 'checked' : '' }}/>
          <div class="uc-av av-etudiant">{{ strtoupper(substr($e->name,0,2)) }}</div>
          <div style="flex:1;">
            <div class="uc-name">{{ $e->name }}</div>
            <div class="uc-role">Étudiant · {{ $e->email }}</div>
          </div>
          <i class="fa-solid fa-graduation-cap" style="color:var(--text-hint);font-size:12px;"></i>
        </div>
        @endforeach

        <div class="form-actions">
          <a href="{{ route('cours.index') }}" class="btn btn-secondary">Annuler</a>
          <button type="submit" class="btn btn-purple">
            <i class="fa-solid fa-{{ isset($cours) ? 'floppy-disk' : 'plus' }}"></i>
            {{ isset($cours) ? 'Enregistrer' : 'Créer le cours' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script>
function toggleEtudiant(el){
  const cb = el.querySelector('input[type="checkbox"]');
  cb.checked = !cb.checked;
  el.classList.toggle('checked', cb.checked);
}
function selectAll(){
  document.querySelectorAll('.user-checkbox').forEach(el => {
    const cb = el.querySelector('input[type="checkbox"]');
    cb.checked = true;
    el.classList.add('checked');
  });
}
</script>
@endsection
