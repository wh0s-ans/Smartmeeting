@extends('layouts.app')
@section('title','Cours à distance')
@section('styles')
<style>
.page-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;}
.filters{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.filter-btn{padding:6px 14px;border-radius:8px;font-size:12px;font-weight:500;border:1.5px solid var(--border);background:var(--surface-2);color:var(--text-sub);cursor:pointer;transition:all .15s;}
.filter-btn.active,.filter-btn:hover{border-color:var(--purple);background:var(--purple-light);color:var(--purple);}

.cours-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:18px;}
.c-card{background:var(--surface);border-radius:var(--r-xl);border:1px solid var(--border);overflow:hidden;box-shadow:var(--shadow-sm);transition:all .2s;}
.c-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px);}
.c-banner{height:4px;background:linear-gradient(90deg,#7C3AED,#A855F7);}
.c-banner.today{background:linear-gradient(90deg,#16A34A,#0A7EA4);}
.c-banner.done{background:var(--border-2);}
.c-body{padding:18px;}

.c-matiere{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--purple);margin-bottom:5px;display:flex;align-items:center;gap:5px;}
.c-titre{font-size:15px;font-weight:700;color:var(--text);line-height:1.3;margin-bottom:8px;}
.niveau-tag{display:inline-block;font-size:9px;font-weight:700;padding:2px 8px;border-radius:100px;background:var(--purple-light);color:var(--purple);border:1px solid rgba(124,58,237,.2);margin-left:6px;vertical-align:middle;}
.c-desc{font-size:12px;color:var(--text-sub);line-height:1.55;margin-bottom:12px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
.c-meta{display:flex;flex-direction:column;gap:5px;margin-bottom:14px;}
.c-meta-row{display:flex;align-items:center;gap:7px;font-size:12px;color:var(--text-sub);}
.c-meta-row i{width:14px;text-align:center;color:var(--text-hint);}

/* ─── FICHIERS ─── */
.fichiers-wrap{border-top:1px solid var(--border);padding-top:14px;margin-top:14px;}
.fichiers-label{font-size:11px;font-weight:700;color:var(--text);display:flex;align-items:center;gap:7px;margin-bottom:10px;}
.f-count{font-size:9px;font-weight:700;padding:1px 7px;border-radius:100px;background:var(--purple-light);color:var(--purple);}

.f-item{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:9px;border:1px solid var(--border);background:var(--surface-2);margin-bottom:6px;transition:border-color .15s;}
.f-item:hover{border-color:var(--purple);}
.f-ico{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;}
.f-info{flex:1;min-width:0;}
.f-nom{font-size:12px;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.f-sub{font-size:10px;color:var(--text-hint);margin-top:2px;}
.f-btns{display:flex;gap:5px;flex-shrink:0;}
.f-btn{width:28px;height:28px;border-radius:7px;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:11px;transition:all .15s;text-decoration:none;flex-shrink:0;}
.f-btn-dl {background:var(--primary-light);color:var(--primary);}
.f-btn-dl:hover{background:var(--primary);color:#fff;}
.f-btn-del{background:var(--danger-light);color:var(--danger);}
.f-btn-del:hover{background:var(--danger);color:#fff;}

.f-empty{text-align:center;padding:14px 8px;color:var(--text-hint);font-size:11px;border:1.5px dashed var(--border);border-radius:9px;margin-bottom:10px;}
.f-empty i{font-size:20px;display:block;margin-bottom:5px;opacity:.3;}

/* ─── UPLOAD ─── */
.upload-wrap{margin-top:8px;}
.upload-label-bar{font-size:10px;font-weight:700;color:var(--purple);text-transform:uppercase;letter-spacing:.6px;display:flex;align-items:center;gap:5px;margin-bottom:8px;}

.drop-zone{position:relative;border:2px dashed rgba(124,58,237,.4);border-radius:10px;padding:18px 12px;text-align:center;cursor:pointer;background:rgba(124,58,237,.04);transition:all .2s;}
.drop-zone:hover,.drop-zone.drag-over{border-color:var(--purple);background:rgba(124,58,237,.1);}
.drop-zone input[type="file"]{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;z-index:2;}
.drop-zone .dz-icon{font-size:28px;color:var(--purple);opacity:.6;margin-bottom:6px;display:block;pointer-events:none;}
.drop-zone .dz-text{font-size:12px;color:var(--text-sub);pointer-events:none;}
.drop-zone .dz-text strong{color:var(--purple);}
.drop-zone .dz-formats{font-size:10px;color:var(--text-hint);margin-top:4px;pointer-events:none;}

.sel-preview{display:none;align-items:center;gap:8px;padding:8px 10px;border-radius:8px;background:var(--purple-light);border:1px solid rgba(124,58,237,.2);margin-top:8px;}
.sel-preview i{color:var(--purple);font-size:14px;}
.sel-preview span{font-size:12px;font-weight:600;color:var(--purple);flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sel-preview .sel-size{font-size:10px;color:var(--text-sub);white-space:nowrap;}

.send-btn{width:100%;margin-top:8px;padding:9px;border-radius:9px;border:none;background:linear-gradient(135deg,#7C3AED,#A855F7);color:#fff;font-family:inherit;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:7px;box-shadow:0 3px 12px rgba(124,58,237,.3);transition:opacity .15s,transform .15s;}
.send-btn:hover:not(:disabled){opacity:.9;transform:translateY(-1px);}
.send-btn:disabled{opacity:.4;cursor:not-allowed;transform:none;}

.prog-wrap{height:5px;background:var(--border);border-radius:5px;margin-top:8px;overflow:hidden;display:none;}
.prog-inner{height:100%;background:linear-gradient(90deg,#7C3AED,#A855F7);border-radius:5px;width:0%;transition:width .25s;}

/* ─── FOOTER ─── */
.c-footer{display:flex;align-items:center;justify-content:space-between;padding-top:12px;border-top:1px solid var(--border);margin-top:14px;}
.prof-chip{display:flex;align-items:center;gap:7px;}
.prof-av{width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;color:#fff;}
.prof-nm{font-size:11px;color:var(--text-sub);}
.c-actions{display:flex;gap:6px;}
.c-btn{padding:5px 12px;border-radius:7px;font-size:11px;font-weight:600;border:none;cursor:pointer;transition:all .15s;display:flex;align-items:center;gap:4px;text-decoration:none;}
.c-btn-join{background:linear-gradient(135deg,#7C3AED,#A855F7);color:#fff;}
.c-btn-join:hover{opacity:.85;}
.c-btn-edit{background:var(--surface-2);color:var(--text-sub);border:1px solid var(--border);}
.c-btn-edit:hover{border-color:var(--purple);color:var(--purple);}
.c-btn-del{background:var(--danger-light);color:var(--danger);border:1px solid rgba(220,38,38,.2);}

/* ─── STATS ─── */
.stats-bar{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:18px;}
.s-card{background:var(--surface);border-radius:var(--r-lg);border:1px solid var(--border);padding:14px;display:flex;align-items:center;gap:12px;}
.s-ico{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;}
.s-val{font-size:20px;font-weight:800;color:var(--text);}
.s-lbl{font-size:11px;color:var(--text-sub);}

.empty-state{text-align:center;padding:60px 20px;color:var(--text-hint);}
.empty-state i{font-size:52px;margin-bottom:16px;display:block;opacity:.25;}
@media(max-width:640px){.cours-grid{grid-template-columns:1fr;}.stats-bar{grid-template-columns:1fr 1fr;}}
</style>
@endsection

@section('content')
@php
  $user        = Auth::user();
  $isProf      = $user->isProfesseur();
  $isEtudiant  = $user->isEtudiant();
@endphp

<div class="page-head">
  <div>
    <div style="font-size:20px;font-weight:800;color:var(--text);">🎓 Cours à <span style="color:var(--purple);">Distance</span></div>
    <div style="font-size:12px;color:var(--text-hint);margin-top:2px;">{{ $cours->total() }} cours disponible(s)</div>
  </div>
  <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
    <div class="filters">
      <button class="filter-btn {{ !request('statut') ? 'active':'' }}" onclick="filter('')">Tous</button>
      <button class="filter-btn {{ request('statut')==='A venir' ? 'active':'' }}" onclick="filter('A venir')">À venir</button>
      <button class="filter-btn {{ request('statut')==='En cours' ? 'active':'' }}" onclick="filter('En cours')">En cours</button>
      <button class="filter-btn {{ request('statut')==='Termine'  ? 'active':'' }}" onclick="filter('Termine')">Terminés</button>
    </div>
    @if($isProf)
      <a href="{{ route('cours.create') }}" class="btn btn-purple btn-sm">
        <i class="fa-solid fa-plus"></i> Créer un cours
      </a>
    @endif
  </div>
</div>

{{-- Stats --}}
<div class="stats-bar">
  <div class="s-card">
    <div class="s-ico" style="background:var(--purple-light);color:var(--purple);"><i class="fa-solid fa-chalkboard-user"></i></div>
    <div><div class="s-val">{{ $allCours->count() }}</div><div class="s-lbl">Total cours</div></div>
  </div>
  <div class="s-card">
    <div class="s-ico" style="background:var(--accent-light);color:var(--accent);"><i class="fa-solid fa-circle-play"></i></div>
    <div><div class="s-val">{{ $allCours->where('statut','En cours')->count() }}</div><div class="s-lbl">En cours</div></div>
  </div>
  <div class="s-card">
    <div class="s-ico" style="background:var(--primary-light);color:var(--primary);"><i class="fa-solid fa-file-arrow-down"></i></div>
    <div><div class="s-val">{{ $allCours->sum(fn($c) => $c->fichiers->count()) }}</div><div class="s-lbl">Fichiers partagés</div></div>
  </div>
</div>

@if($cours->isEmpty())
  <div class="empty-state">
    <i class="fa-solid fa-chalkboard-user"></i>
    <h3 style="font-size:16px;font-weight:600;color:var(--text-sub);margin-bottom:8px;">Aucun cours disponible</h3>
    @if($isProf)
      <p style="margin-bottom:20px;">Commencez par créer votre premier cours.</p>
      <a href="{{ route('cours.create') }}" class="btn btn-purple"><i class="fa-solid fa-plus"></i> Créer un cours</a>
    @else
      <p>Aucun cours n'est disponible pour le moment.</p>
    @endif
  </div>
@else
<div class="cours-grid">
  @foreach($cours as $c)
  @php
    $cDate    = \Carbon\Carbon::parse($c->date_cours);
    $isToday  = $cDate->isToday();
    $isDone   = $c->statut === 'Termine';
    $isLive   = $c->statut === 'En cours';
    $isOwner  = $isProf && ((int)$c->professeur_id === (int)$user->id);
    $banner   = ($isToday || $isLive) ? 'today' : ($isDone ? 'done' : '');
  @endphp
  <div class="c-card">
    <div class="c-banner {{ $banner }}"></div>
    <div class="c-body">

      {{-- Titre + badge --}}
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:6px;">
        <div style="min-width:0;">
          @if($c->matiere)<div class="c-matiere"><i class="fa-solid fa-book-open"></i>{{ $c->matiere }}</div>@endif
          <div class="c-titre">{{ $c->titre }}@if($c->niveau)<span class="niveau-tag">{{ $c->niveau }}</span>@endif</div>
        </div>
        <span class="badge flex-shrink-0 {{
          $isLive  ? 'badge-green'  :
          ($isDone ? 'badge-gray'   :
          ($isToday? 'badge-purple' : 'badge-blue'))
        }}" style="white-space:nowrap;flex-shrink:0;">
          {{ $isLive ? 'Live' : ($isDone ? 'Terminé' : ($isToday ? "Aujourd'hui" : 'À venir')) }}
        </span>
      </div>

      @if($c->description)<div class="c-desc">{{ $c->description }}</div>@endif

      <div class="c-meta">
        <div class="c-meta-row"><i class="fa-solid fa-calendar"></i>{{ $cDate->translatedFormat('l d F Y') }}</div>
        <div class="c-meta-row"><i class="fa-solid fa-clock"></i>{{ \Carbon\Carbon::parse($c->heure_debut)->format('H:i') }} · {{ $c->duree }} min</div>
        @if($c->lien_visio)
        <div class="c-meta-row">
          <i class="fa-solid fa-video" style="color:var(--purple);"></i>
          <a href="{{ $c->lien_visio }}" target="_blank" style="color:var(--purple);font-size:11px;">Rejoindre la visioconférence</a>
        </div>
        @endif
        <div class="c-meta-row"><i class="fa-solid fa-users"></i>{{ $c->participants->count() }} étudiant(s) inscrit(s)</div>
      </div>

      {{-- ══════════════════════════════
           SUPPORTS DE COURS
      ══════════════════════════════ --}}
      <div class="fichiers-wrap">
        <div class="fichiers-label">
          <i class="fa-solid fa-folder-open" style="color:var(--purple);"></i>
          Supports de cours
          <span class="f-count">{{ $c->fichiers->count() }}</span>
        </div>

        {{-- Liste des fichiers --}}
        @if($c->fichiers->count() > 0)
          @foreach($c->fichiers as $f)
          <div class="f-item">
            <div class="f-ico" style="background:{{ $f->couleur }}18;color:{{ $f->couleur }};">
              <i class="fa-solid {{ $f->icone }}"></i>
            </div>
            <div class="f-info">
              <div class="f-nom" title="{{ $f->nom_original }}">{{ $f->nom_original }}</div>
              <div class="f-sub">{{ $f->taille_formatee }} · {{ $f->created_at->diffForHumans() }}</div>
            </div>
            <div class="f-btns">
              <a href="{{ route('cours.fichiers.download', [$c->id, $f->id]) }}"
                 class="f-btn f-btn-dl" title="Télécharger">
                <i class="fa-solid fa-download"></i>
              </a>
              @if($isOwner)
              <form method="POST"
                    action="{{ route('cours.fichiers.destroy', [$c->id, $f->id]) }}"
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
        @else
          <div class="f-empty">
            <i class="fa-solid fa-folder-open"></i>
            Aucun support partagé pour ce cours
          </div>
        @endif

        {{-- ══ ZONE UPLOAD (professeur propriétaire uniquement) ══ --}}
        @if($isOwner)
        <div class="upload-wrap">
          <div class="upload-label-bar">
            <i class="fa-solid fa-arrow-up-from-bracket"></i> Déposer un support
          </div>

          <form method="POST"
                action="{{ route('cours.fichiers.store', $c->id) }}"
                enctype="multipart/form-data"
                id="form-{{ $c->id }}">
            @csrf

            {{-- Dropzone --}}
            <div class="drop-zone"
                 id="dz-{{ $c->id }}"
                 ondragover="dzOver(event,'{{ $c->id }}')"
                 ondragleave="dzLeave('{{ $c->id }}')"
                 ondrop="dzDrop(event,'{{ $c->id }}')">

              <input type="file"
                     name="fichier"
                     id="inp-{{ $c->id }}"
                     accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.jpg,.jpeg,.png,.gif"
                     onchange="onPick(this,'{{ $c->id }}')"/>

              <i class="fa-solid fa-cloud-arrow-up dz-icon"></i>
              <p class="dz-text">
                Glissez votre fichier ici<br>ou <strong>cliquez pour parcourir</strong>
              </p>
              <p class="dz-formats">PDF · Word · Excel · PowerPoint · Images · ZIP — max 50 Mo</p>
            </div>

            {{-- Aperçu fichier sélectionné --}}
            <div class="sel-preview" id="prev-{{ $c->id }}">
              <i class="fa-solid fa-file-circle-check"></i>
              <span id="prevName-{{ $c->id }}">—</span>
              <span class="sel-size" id="prevSize-{{ $c->id }}"></span>
            </div>

            {{-- Barre de progression --}}
            <div class="prog-wrap" id="prog-{{ $c->id }}">
              <div class="prog-inner" id="progBar-{{ $c->id }}"></div>
            </div>

            {{-- Bouton envoyer --}}
            <button type="submit"
                    class="send-btn"
                    id="sendBtn-{{ $c->id }}"
                    disabled
                    onclick="onSend('{{ $c->id }}')">
              <i class="fa-solid fa-arrow-up-from-bracket"></i>
              Envoyer le fichier
            </button>

          </form>
        </div>
        @endif
        {{-- ══ FIN UPLOAD ══ --}}

      </div>
      {{-- ══ FIN SUPPORTS ══ --}}

      {{-- Footer --}}
      <div class="c-footer">
        <div class="prof-chip">
          <div class="prof-av av-professeur">{{ strtoupper(substr($c->professeur->name ?? '?',0,2)) }}</div>
          <div>
            <div class="prof-nm" style="font-weight:600;">{{ $c->professeur->name ?? 'Prof.' }}</div>
            <div class="prof-nm">Professeur</div>
          </div>
        </div>
        <div class="c-actions">
          {{-- Bouton Supports (accessible à tous les rôles autorisés) --}}
          <a href="{{ route('cours.show', $c->id) }}" class="c-btn c-btn-edit" title="Voir les supports">
            <i class="fa-solid fa-folder-open"></i>
            Supports
            @if($c->fichiers->count() > 0)
              <span style="background:var(--purple);color:#fff;font-size:9px;padding:1px 5px;border-radius:100px;margin-left:2px;">{{ $c->fichiers->count() }}</span>
            @endif
          </a>
          @if($isOwner)
          {{-- Bouton rapide upload (ouvre le sélecteur de fichier) --}}
          <button type="button" class="c-btn c-btn-edit" onclick="openUpload('{{ $c->id }}')" title="Ajouter un support">
            <i class="fa-solid fa-upload"></i>
          </button>
          @endif
          @if(!$isDone)
          <a href="{{ route('cours.room', $c->id) }}" class="c-btn c-btn-join">
            <i class="fa-solid fa-{{ $isLive ? 'circle':'play' }}"></i>
            {{ $isLive ? 'Rejoindre':'Démarrer' }}
          </a>
          @endif
          @if($isOwner)
          <a href="{{ route('cours.edit', $c->id) }}" class="c-btn c-btn-edit">
            <i class="fa-solid fa-pen"></i>
          </a>
          <form method="POST" action="{{ route('cours.destroy', $c->id) }}"
                onsubmit="return confirm('Supprimer ce cours et tous ses fichiers ?')">
            @csrf @method('DELETE')
            <button type="submit" class="c-btn c-btn-del"><i class="fa-solid fa-trash"></i></button>
          </form>
          @endif
        </div>
      </div>

    </div>{{-- /c-body --}}
  </div>{{-- /c-card --}}
  @endforeach
</div>

<div style="margin-top:16px;">{{ $cours->links() }}</div>
@endif
@endsection

@section('scripts')
<script>
/* Filtre statut */
function filter(s){
  const u=new URL(window.location);
  s ? u.searchParams.set('statut',s) : u.searchParams.delete('statut');
  window.location=u;
}

/* Fichier sélectionné via bouton */
function onPick(input, id){
  const f=input.files[0]; if(!f)return;
  showPreview(id, f.name, f.size);
}

/* Drag & Drop */
function dzOver(e,id){ e.preventDefault(); document.getElementById('dz-'+id).classList.add('drag-over'); }
function dzLeave(id){ document.getElementById('dz-'+id).classList.remove('drag-over'); }
function dzDrop(e,id){
  e.preventDefault();
  document.getElementById('dz-'+id).classList.remove('drag-over');
  if(!e.dataTransfer.files.length) return;
  const dt=new DataTransfer();
  dt.items.add(e.dataTransfer.files[0]);
  const inp=document.getElementById('inp-'+id);
  inp.files=dt.files;
  showPreview(id, dt.files[0].name, dt.files[0].size);
}

function showPreview(id, name, size){
  document.getElementById('prevName-'+id).textContent = name;
  document.getElementById('prevSize-'+id).textContent = fmtSize(size);
  document.getElementById('prev-'+id).style.display   = 'flex';
  document.getElementById('sendBtn-'+id).disabled     = false;
}

/* Envoi — animation barre */
function onSend(id){
  const pw=document.getElementById('prog-'+id);
  const pb=document.getElementById('progBar-'+id);
  const btn=document.getElementById('sendBtn-'+id);
  pw.style.display='block';
  btn.disabled=true;
  btn.innerHTML='<i class="fa-solid fa-spinner fa-spin"></i> Envoi en cours…';
  let w=0;
  setInterval(()=>{ w=Math.min(w+3,90); pb.style.width=w+'%'; },80);
}

function fmtSize(b){
  if(b<1024) return b+' o';
  if(b<1048576) return (b/1024).toFixed(1)+' Ko';
  return (b/1048576).toFixed(1)+' Mo';
}

function openUpload(id){
  const input = document.getElementById('inp-'+id);
  if(!input) return;
  input.click();
}
</script>
@endsection
