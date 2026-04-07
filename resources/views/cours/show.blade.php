@extends('layouts.app')
@php
  $user     = Auth::user();
  $isOwner  = $user->isProfesseur() && (int)$cour->professeur_id === (int)$user->id;
  $isDone   = $cour->statut === 'Termine';
  $isLive   = $cour->statut === 'En cours';
  $isEtud   = $user->isEtudiant();
  $cDate    = \Carbon\Carbon::parse($cour->date_cours);
  $pageTitle = 'Supports — ' . $cour->titre;
@endphp
@section('title', $pageTitle)
@section('styles')
<style>
/* ── PAGE HEADER ── */
.sh-header{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:24px;}
.sh-back{display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;color:var(--text-sub);padding:6px 12px;border-radius:8px;border:1px solid var(--border);background:var(--surface);transition:all .15s;margin-bottom:12px;}
.sh-back:hover{border-color:var(--purple);color:var(--purple);}
.sh-title{font-size:22px;font-weight:800;color:var(--text);line-height:1.2;}
.sh-title span{color:var(--purple);}
.sh-sub{font-size:13px;color:var(--text-sub);margin-top:4px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
.sh-badge{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:100px;font-size:11px;font-weight:700;}
.badge-live{background:rgba(22,163,74,.15);color:#16A34A;border:1px solid rgba(22,163,74,.25);}
.badge-done{background:var(--surface-2);color:var(--text-hint);border:1px solid var(--border);}
.badge-soon{background:var(--purple-light);color:var(--purple);border:1px solid rgba(124,58,237,.2);}

/* ── LAYOUT ── */
.sh-layout{display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;}
@media(max-width:900px){.sh-layout{grid-template-columns:1fr;}}

/* ── MAIN CARD ── */
.sh-card{background:var(--surface);border-radius:var(--r-xl);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden;}
.sh-card-head{padding:18px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:12px;}
.sh-card-title{font-size:14px;font-weight:700;color:var(--text);display:flex;align-items:center;gap:8px;}
.f-count-pill{font-size:10px;font-weight:700;padding:2px 9px;border-radius:100px;background:var(--purple-light);color:var(--purple);}

/* ── FILE ITEM ── */
.f-list{padding:12px 16px;display:flex;flex-direction:column;gap:8px;}
.f-item{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;border:1px solid var(--border);background:var(--surface-2);transition:all .18s;}
.f-item:hover{border-color:var(--purple);box-shadow:0 2px 12px rgba(124,58,237,.1);transform:translateY(-1px);}
.f-ico{width:42px;height:42px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
.f-info{flex:1;min-width:0;}
.f-nom{font-size:13px;font-weight:700;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.f-meta{font-size:11px;color:var(--text-hint);margin-top:3px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.f-meta i{font-size:10px;}
.f-actions{display:flex;gap:6px;flex-shrink:0;}
.f-btn{display:inline-flex;align-items:center;gap:5px;padding:7px 13px;border-radius:8px;font-size:12px;font-weight:600;border:none;cursor:pointer;transition:all .15s;text-decoration:none;}
.f-btn-dl{background:var(--primary-light);color:var(--primary);border:1px solid rgba(10,126,164,.2);}
.f-btn-dl:hover{background:var(--primary);color:#fff;}
.f-btn-del{background:var(--danger-light);color:var(--danger);border:1px solid rgba(220,38,38,.15);}
.f-btn-del:hover{background:var(--danger);color:#fff;}

.f-empty{text-align:center;padding:48px 20px;color:var(--text-hint);}
.f-empty i{font-size:48px;display:block;margin-bottom:14px;opacity:.2;}
.f-empty p{font-size:13px;}

/* ── UPLOAD ZONE ── */
.upload-section{padding:16px 20px;border-top:1px solid var(--border);}
.upload-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--purple);display:flex;align-items:center;gap:6px;margin-bottom:12px;}
.drop-zone{position:relative;border:2px dashed rgba(124,58,237,.35);border-radius:12px;padding:24px 16px;text-align:center;background:rgba(124,58,237,.03);cursor:pointer;transition:all .2s;}
.drop-zone:hover,.drop-zone.drag-over{border-color:var(--purple);background:rgba(124,58,237,.08);}
.drop-zone input[type="file"]{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;z-index:2;}
.dz-icon{font-size:34px;color:var(--purple);opacity:.55;margin-bottom:8px;display:block;pointer-events:none;}
.dz-text{font-size:13px;color:var(--text-sub);pointer-events:none;}
.dz-text strong{color:var(--purple);}
.dz-formats{font-size:11px;color:var(--text-hint);margin-top:5px;pointer-events:none;}
.sel-preview{display:none;align-items:center;gap:10px;padding:10px 12px;border-radius:10px;background:var(--purple-light);border:1px solid rgba(124,58,237,.2);margin-top:10px;}
.sel-preview i{color:var(--purple);font-size:16px;}
.sel-preview .sp-name{font-size:12px;font-weight:700;color:var(--purple);flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sel-preview .sp-size{font-size:10px;color:var(--text-sub);white-space:nowrap;}
.prog-wrap{height:5px;background:var(--border);border-radius:5px;margin-top:10px;overflow:hidden;display:none;}
.prog-inner{height:100%;background:linear-gradient(90deg,#7C3AED,#A855F7);border-radius:5px;width:0%;transition:width .25s;}
.send-btn{width:100%;margin-top:10px;padding:11px;border-radius:10px;border:none;background:linear-gradient(135deg,#7C3AED,#A855F7);color:#fff;font-family:inherit;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 4px 14px rgba(124,58,237,.3);transition:opacity .15s,transform .15s;}
.send-btn:hover:not(:disabled){opacity:.9;transform:translateY(-1px);}
.send-btn:disabled{opacity:.4;cursor:not-allowed;transform:none;}

/* ── SIDEBAR INFO ── */
.info-card{background:var(--surface);border-radius:var(--r-xl);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden;}
.info-banner{height:5px;background:linear-gradient(90deg,#7C3AED,#A855F7);}
.info-body{padding:18px;}
.info-titre{font-size:15px;font-weight:800;color:var(--text);margin-bottom:4px;}
.info-matiere{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--purple);margin-bottom:14px;display:flex;align-items:center;gap:5px;}
.info-row{display:flex;align-items:flex-start;gap:10px;font-size:12px;color:var(--text-sub);padding:7px 0;border-bottom:1px solid var(--border);}
.info-row:last-child{border-bottom:none;}
.info-row i{width:16px;text-align:center;color:var(--text-hint);margin-top:1px;flex-shrink:0;}
.info-row strong{color:var(--text);}
.prof-chip{display:flex;align-items:center;gap:10px;padding:12px;border-radius:10px;background:var(--purple-light);border:1px solid rgba(124,58,237,.15);margin-bottom:14px;}
.prof-av{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#7C3AED,#A855F7);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;flex-shrink:0;}
.prof-name{font-size:13px;font-weight:700;color:var(--text);}
.prof-role{font-size:10px;color:var(--purple);font-weight:600;}
.join-btn{display:flex;align-items:center;justify-content:center;gap:7px;padding:11px;border-radius:10px;background:linear-gradient(135deg,#7C3AED,#A855F7);color:#fff;font-size:13px;font-weight:700;text-decoration:none;box-shadow:0 4px 14px rgba(124,58,237,.3);transition:opacity .15s;margin-top:14px;border:none;cursor:pointer;width:100%;}
.join-btn:hover{opacity:.88;}
.join-btn:disabled,.join-btn.done{background:var(--surface-3);color:var(--text-hint);box-shadow:none;cursor:not-allowed;}
</style>
@endsection

@section('content')
@php
  $user     = Auth::user();
  $isOwner  = $user->isProfesseur() && (int)$cour->professeur_id === (int)$user->id;
  $isDone   = $cour->statut === 'Termine';
  $isLive   = $cour->statut === 'En cours';
  $isEtud   = $user->isEtudiant();
  $cDate    = \Carbon\Carbon::parse($cour->date_cours);
@endphp

{{-- Retour --}}
<a href="{{ route('cours.index') }}" class="sh-back">
  <i class="fa-solid fa-arrow-left"></i> Retour aux cours
</a>

{{-- Header --}}
<div class="sh-header">
  <div>
    <div class="sh-title">
      📁 Supports de&nbsp;<span>{{ $cour->titre }}</span>
    </div>
    <div class="sh-sub">
      @if($cour->matiere)<span><i class="fa-solid fa-book-open" style="color:var(--purple);"></i> {{ $cour->matiere }}</span>@endif
      @if($cour->niveau)<span>· {{ $cour->niveau }}</span>@endif
      <span class="sh-badge {{ $isLive ? 'badge-live' : ($isDone ? 'badge-done' : 'badge-soon') }}">
        <i class="fa-solid fa-circle" style="font-size:6px;"></i>
        {{ $isLive ? 'En cours' : ($isDone ? 'Terminé' : 'À venir') }}
      </span>
    </div>
  </div>
</div>

<div class="sh-layout">

  {{-- ══ COLONNE PRINCIPALE ══ --}}
  <div>

    {{-- Alertes session --}}
    @if(session('success'))
      <div class="alert alert-success" style="margin-bottom:14px;padding:12px 16px;border-radius:10px;background:var(--accent-light);border:1px solid rgba(22,163,74,.25);color:var(--accent);font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger" style="margin-bottom:14px;padding:12px 16px;border-radius:10px;background:var(--danger-light);border:1px solid rgba(220,38,38,.2);color:var(--danger);font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;">
        <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
      </div>
    @endif

    {{-- Card fichiers --}}
    <div class="sh-card">
      <div class="sh-card-head">
        <div class="sh-card-title">
          <i class="fa-solid fa-folder-open" style="color:var(--purple);"></i>
          Supports de cours
          <span class="f-count-pill">{{ $cour->fichiers->count() }} fichier(s)</span>
        </div>
        @if($isOwner)
          <span style="font-size:11px;color:var(--text-hint);">Max 50 Mo par fichier</span>
        @endif
      </div>

      {{-- Liste --}}
      @if($cour->fichiers->count() > 0)
      <div class="f-list">
        @foreach($cour->fichiers as $f)
        <div class="f-item">
          <div class="f-ico" style="background:{{ $f->couleur }}18;color:{{ $f->couleur }};">
            <i class="fa-solid {{ $f->icone }}"></i>
          </div>
          <div class="f-info">
            <div class="f-nom" title="{{ $f->nom_original }}">{{ $f->nom_original }}</div>
            <div class="f-meta">
              <span><i class="fa-solid fa-weight-hanging"></i> {{ $f->taille_formatee }}</span>
              <span><i class="fa-solid fa-clock"></i> {{ $f->created_at->diffForHumans() }}</span>
              @if($f->uploader)
              <span><i class="fa-solid fa-user"></i> {{ $f->uploader->name }}</span>
              @endif
            </div>
          </div>
          <div class="f-actions">
            <a href="{{ route('cours.fichiers.download', [$cour->id, $f->id]) }}"
               class="f-btn f-btn-dl" title="Télécharger">
              <i class="fa-solid fa-download"></i> Télécharger
            </a>
            @if($isOwner)
            <form method="POST"
                  action="{{ route('cours.fichiers.destroy', [$cour->id, $f->id]) }}"
                  onsubmit="return confirm('Supprimer ce fichier ?')">
              @csrf @method('DELETE')
              <button type="submit" class="f-btn f-btn-del" title="Supprimer">
                <i class="fa-solid fa-trash"></i>
              </button>
            </form>
            @endif
          </div>
        </div>
        @endforeach
      </div>
      @else
      <div class="f-empty">
        <i class="fa-solid fa-folder-open"></i>
        <p>Aucun support partagé pour ce cours.</p>
        @if($isOwner)<p style="margin-top:6px;">Déposez des fichiers ci-dessous pour les partager avec vos étudiants.</p>@endif
      </div>
      @endif

      {{-- ══ ZONE UPLOAD (prof propriétaire uniquement) ══ --}}
      @if($isOwner)
      <div class="upload-section">
        <div class="upload-label">
          <i class="fa-solid fa-arrow-up-from-bracket"></i> Déposer un nouveau support
        </div>

        <form method="POST"
              action="{{ route('cours.fichiers.store', $cour->id) }}"
              enctype="multipart/form-data"
              id="uploadForm">
          @csrf

          {{-- Validation errors --}}
          @error('fichier')
            <div style="margin-bottom:10px;padding:10px 14px;border-radius:9px;background:var(--danger-light);border:1px solid rgba(220,38,38,.2);color:var(--danger);font-size:12px;font-weight:600;">
              <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
            </div>
          @enderror

          <div class="drop-zone"
               id="dropZone"
               ondragover="dzOver(event)"
               ondragleave="dzLeave()"
               ondrop="dzDrop(event)">

            <input type="file"
                   name="fichier"
                   id="fileInput"
                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.jpg,.jpeg,.png,.gif"
                   onchange="onPick(this)"/>

            <i class="fa-solid fa-cloud-arrow-up dz-icon"></i>
            <p class="dz-text">
              Glissez votre fichier ici<br>
              ou <strong>cliquez pour parcourir</strong>
            </p>
            <p class="dz-formats">PDF · Word · Excel · PowerPoint · Images · ZIP &mdash; max 50 Mo</p>
          </div>

          <div class="sel-preview" id="selPreview">
            <i class="fa-solid fa-file-circle-check"></i>
            <span class="sp-name" id="spName">—</span>
            <span class="sp-size" id="spSize"></span>
          </div>

          <div class="prog-wrap" id="progWrap">
            <div class="prog-inner" id="progBar"></div>
          </div>

          <button type="submit"
                  class="send-btn"
                  id="sendBtn"
                  disabled
                  onclick="onSend()">
            <i class="fa-solid fa-arrow-up-from-bracket"></i>
            Envoyer le fichier
          </button>
        </form>
      </div>
      @endif
      {{-- ══ FIN UPLOAD ══ --}}

    </div>
  </div>

  {{-- ══ COLONNE SIDEBAR ══ --}}
  <div>
    <div class="info-card">
      <div class="info-banner"></div>
      <div class="info-body">
        <div class="info-matiere">
          @if($cour->matiere)<i class="fa-solid fa-book-open"></i> {{ $cour->matiere }}@else<i class="fa-solid fa-chalkboard-user"></i> Cours@endif
        </div>
        <div class="info-titre">{{ $cour->titre }}</div>
        @if($cour->niveau)
          <span style="display:inline-block;font-size:10px;font-weight:700;padding:2px 9px;border-radius:100px;background:var(--purple-light);color:var(--purple);border:1px solid rgba(124,58,237,.2);margin:6px 0 14px;">{{ $cour->niveau }}</span>
        @endif

        {{-- Prof --}}
        <div class="prof-chip">
          <div class="prof-av">{{ strtoupper(substr($cour->professeur->name ?? '?', 0, 2)) }}</div>
          <div>
            <div class="prof-name">{{ $cour->professeur->name ?? 'Professeur' }}</div>
            <div class="prof-role">Professeur</div>
          </div>
        </div>

        {{-- Infos --}}
        <div class="info-row">
          <i class="fa-solid fa-calendar"></i>
          <span>{{ $cDate->translatedFormat('l d F Y') }}</span>
        </div>
        <div class="info-row">
          <i class="fa-solid fa-clock"></i>
          <span>{{ \Carbon\Carbon::parse($cour->heure_debut)->format('H:i') }} &bull; {{ $cour->duree }} min</span>
        </div>
        <div class="info-row">
          <i class="fa-solid fa-users"></i>
          <span>{{ $cour->participants->count() }} étudiant(s) inscrit(s)</span>
        </div>
        <div class="info-row">
          <i class="fa-solid fa-folder-open"></i>
          <span><strong>{{ $cour->fichiers->count() }}</strong> support(s) disponible(s)</span>
        </div>
        @if($cour->description)
        <div class="info-row" style="border:none;">
          <i class="fa-solid fa-align-left"></i>
          <span style="font-style:italic;">{{ $cour->description }}</span>
        </div>
        @endif

        {{-- Bouton rejoindre / salle --}}
        @if(!$isDone)
          <a href="{{ route('cours.room', $cour->id) }}" class="join-btn">
            <i class="fa-solid fa-{{ $isLive ? 'circle-dot' : 'play' }}"></i>
            {{ $isLive ? 'Rejoindre le cours en direct' : 'Démarrer le cours' }}
          </a>
        @else
          <button class="join-btn done" disabled>
            <i class="fa-solid fa-check-circle"></i> Cours terminé
          </button>
        @endif
      </div>
    </div>
  </div>

</div>

@section('scripts')
<script>
function onPick(input) {
  const f = input.files[0]; if (!f) return;
  showPreview(f.name, f.size);
}
function dzOver(e) {
  e.preventDefault();
  document.getElementById('dropZone').classList.add('drag-over');
}
function dzLeave() {
  document.getElementById('dropZone').classList.remove('drag-over');
}
function dzDrop(e) {
  e.preventDefault();
  document.getElementById('dropZone').classList.remove('drag-over');
  if (!e.dataTransfer.files.length) return;
  const dt = new DataTransfer();
  dt.items.add(e.dataTransfer.files[0]);
  const inp = document.getElementById('fileInput');
  inp.files = dt.files;
  showPreview(dt.files[0].name, dt.files[0].size);
}
function showPreview(name, size) {
  document.getElementById('spName').textContent = name;
  document.getElementById('spSize').textContent = fmtSize(size);
  document.getElementById('selPreview').style.display = 'flex';
  document.getElementById('sendBtn').disabled = false;
}
function onSend() {
  const pw  = document.getElementById('progWrap');
  const pb  = document.getElementById('progBar');
  const btn = document.getElementById('sendBtn');
  pw.style.display = 'block';
  btn.disabled = true;
  btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Envoi en cours…';
  let w = 0;
  setInterval(() => { w = Math.min(w + 3, 90); pb.style.width = w + '%'; }, 80);
}
function fmtSize(b) {
  if (b < 1024)    return b + ' o';
  if (b < 1048576) return (b / 1024).toFixed(1) + ' Ko';
  return (b / 1048576).toFixed(1) + ' Mo';
}
</script>
@endsection
