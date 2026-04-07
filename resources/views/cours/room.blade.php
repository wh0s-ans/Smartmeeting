<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>SmartMeeting — {{ $cour->titre }}</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --purple:#7C3AED;--purple-h:#6D28D9;--purple-light:rgba(124,58,237,.2);
  --accent:#16A34A;--danger:#DC2626;--warn:#D97706;
  --bg:#0D1117;--surface:#161B22;--surface-2:#1C2128;--surface-3:#21262D;
  --border:rgba(255,255,255,.08);--border-2:rgba(255,255,255,.12);
  --text:#E6EDF3;--text-sub:#8B949E;--text-hint:#484F58;
  font-family:'Outfit',sans-serif;
}
html,body{height:100%;overflow:hidden;}
body{background:var(--bg);color:var(--text);display:flex;flex-direction:column;}

/* TOPBAR */
.topbar{height:52px;flex-shrink:0;background:var(--surface);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 16px;gap:12px;z-index:100;}
.logo{display:flex;align-items:center;gap:9px;text-decoration:none;}
.logo-mark{width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#7C3AED,#A855F7);display:flex;align-items:center;justify-content:center;}
.logo-mark i{font-size:14px;color:#fff;}
.logo-name{font-size:14px;font-weight:700;color:var(--text);}
.logo-name span{color:#A78BFA;}
.divider{width:1px;height:20px;background:var(--border-2);}
.cours-title{font-size:13px;font-weight:600;color:var(--text);max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.cours-matiere{font-size:10px;font-weight:600;padding:3px 10px;border-radius:100px;background:var(--purple-light);border:1px solid rgba(124,58,237,.3);color:#A78BFA;white-space:nowrap;flex-shrink:0;}
.live-badge{display:flex;align-items:center;gap:5px;padding:3px 10px;border-radius:100px;background:rgba(124,58,237,.15);border:1px solid rgba(124,58,237,.25);font-size:10px;font-weight:700;color:#A78BFA;flex-shrink:0;}
.live-dot{width:6px;height:6px;border-radius:50%;background:#A78BFA;animation:blink 1.2s infinite;}
@keyframes blink{0%,100%{opacity:1;}50%{opacity:.3;}}
.topbar-timer{font-size:13px;font-weight:700;color:var(--text);font-variant-numeric:tabular-nums;background:var(--surface-2);padding:4px 12px;border-radius:7px;border:1px solid var(--border);letter-spacing:.5px;}
.topbar-right{margin-left:auto;display:flex;align-items:center;gap:8px;}
.tb-btn{display:flex;align-items:center;gap:6px;padding:6px 12px;border-radius:8px;border:1px solid var(--border);background:var(--surface-2);color:var(--text-sub);font-family:inherit;font-size:12px;font-weight:500;cursor:pointer;transition:all .15s;white-space:nowrap;}
.tb-btn:hover{border-color:var(--purple);color:var(--purple);}
.end-btn{display:flex;align-items:center;gap:6px;padding:6px 14px;border-radius:8px;border:none;background:var(--danger);color:#fff;font-family:inherit;font-size:12px;font-weight:600;cursor:pointer;transition:opacity .15s;box-shadow:0 3px 12px rgba(220,38,38,.3);}
.end-btn:hover{opacity:.85;}

/* ROOM */
.room{flex:1;display:flex;overflow:hidden;height:calc(100vh - 52px);min-height:0;}
.video-area{flex:1;display:flex;flex-direction:column;background:var(--bg);min-width:0;position:relative;}
.video-grid{flex:1;display:grid;gap:6px;padding:10px;overflow:hidden;min-height:0;}
.grid-1{grid-template-columns:1fr;grid-template-rows:1fr;}
.grid-2{grid-template-columns:repeat(2,1fr);grid-template-rows:1fr;}
.grid-3,.grid-4{grid-template-columns:repeat(2,1fr);grid-template-rows:repeat(2,1fr);}

.vcell{position:relative;border-radius:14px;overflow:hidden;background:var(--surface-2);border:2px solid transparent;min-height:0;transition:border-color .2s;}
.vcell.you{border-color:rgba(124,58,237,.5);}
.vcell.speaking{border-color:var(--accent);}
video{width:100%;height:100%;object-fit:cover;display:block;transform:scaleX(-1);background:#000;}
video.screen{transform:none;}
.cam-off-overlay{position:absolute;inset:0;display:none;flex-direction:column;align-items:center;justify-content:center;gap:10px;background:var(--surface-2);z-index:2;}
.cam-off-overlay.show{display:flex;}
.cam-off-av{width:76px;height:76px;border-radius:50%;background:linear-gradient(135deg,#7C3AED,#A855F7);display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;color:#fff;}
.cam-placeholder{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;}
.big-avatar{width:72px;height:72px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;color:#fff;}
.nametag{position:absolute;bottom:10px;left:10px;background:rgba(0,0,0,.65);backdrop-filter:blur(8px);color:#fff;font-size:11px;font-weight:600;padding:4px 10px;border-radius:7px;display:flex;align-items:center;gap:6px;z-index:3;}
.you-tag{position:absolute;top:10px;right:10px;background:rgba(124,58,237,.75);backdrop-filter:blur(6px);color:#fff;font-size:10px;font-weight:700;padding:3px 9px;border-radius:6px;z-index:3;}
.prof-tag{background:rgba(124,58,237,.85);}
.screen-banner{display:none;position:absolute;top:10px;left:50%;transform:translateX(-50%);background:rgba(124,58,237,.9);backdrop-filter:blur(8px);color:#fff;padding:6px 16px;border-radius:8px;font-size:12px;font-weight:600;z-index:10;align-items:center;gap:8px;}
.screen-banner.show{display:flex;}
.stop-share{padding:3px 10px;border-radius:5px;border:1px solid rgba(255,255,255,.3);background:transparent;color:#fff;font-family:inherit;font-size:11px;cursor:pointer;}

/* CONTROLS */
.controls{height:80px;flex-shrink:0;background:var(--surface);border-top:1px solid var(--border);display:flex;align-items:center;justify-content:center;gap:8px;padding:0 20px;}
.ctrl{display:flex;flex-direction:column;align-items:center;gap:4px;cursor:pointer;}
.ctrl-circle{width:46px;height:46px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:17px;border:none;cursor:pointer;transition:all .2s cubic-bezier(.4,0,.2,1);}
.ctrl-label{font-size:10px;font-weight:500;color:var(--text-sub);transition:color .15s;}
.ctrl-circle.on{background:var(--surface-3);color:var(--text);box-shadow:0 2px 8px rgba(0,0,0,.3);}
.ctrl-circle.on:hover{background:var(--surface-2);transform:scale(1.06);}
.ctrl-circle.off{background:rgba(220,38,38,.2);color:var(--danger);border:1px solid rgba(220,38,38,.25);}
.ctrl-circle.off:hover{background:rgba(220,38,38,.3);transform:scale(1.06);}
.ctrl-circle.screen-on{background:var(--purple-light);color:#A78BFA;border:1px solid rgba(124,58,237,.3);}
.ctrl-circle.neutral{background:var(--surface-3);color:var(--text-sub);}
.ctrl-circle.neutral:hover{background:var(--surface-2);color:var(--text);transform:scale(1.06);}
.ctrl-circle.end{background:var(--danger);color:#fff;width:50px;height:50px;font-size:18px;box-shadow:0 4px 16px rgba(220,38,38,.4);}
.ctrl-circle.end:hover{background:#B91C1C;transform:scale(1.08);}
.sep-v{width:1px;height:36px;background:var(--border-2);margin:0 4px;}

/* SIDE PANEL */
.side-panel{width:290px;flex-shrink:0;background:var(--surface);border-left:1px solid var(--border);display:flex;flex-direction:column;transition:width .25s cubic-bezier(.4,0,.2,1),opacity .25s;}
.side-panel.hidden{width:0;opacity:0;pointer-events:none;overflow:hidden;}
.ptabs{display:flex;border-bottom:1px solid var(--border);flex-shrink:0;}
.ptab{flex:1;padding:11px 4px;text-align:center;font-size:11px;font-weight:500;color:var(--text-sub);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;transition:all .15s;}
.ptab:hover{color:var(--text);}
.ptab.active{color:#A78BFA;border-bottom-color:#7C3AED;}
.tab-body{flex:1;overflow-y:auto;padding:14px;}
.tab-body::-webkit-scrollbar{width:3px;}
.tab-body::-webkit-scrollbar-thumb{background:var(--border);border-radius:10px;}
.p-count-label{font-size:10px;color:var(--text-hint);margin-bottom:10px;text-transform:uppercase;letter-spacing:.8px;font-weight:600;}
.pitem{display:flex;align-items:center;gap:10px;padding:8px 9px;border-radius:9px;transition:background .15s;margin-bottom:3px;}
.pitem:hover{background:rgba(255,255,255,.04);}
.pav{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff;flex-shrink:0;position:relative;}
.pav::after{content:'';position:absolute;width:9px;height:9px;border-radius:50%;bottom:0;right:0;border:2px solid var(--surface);background:#22C55E;}
.pname{font-size:12px;font-weight:500;color:var(--text);}
.prole-tag{font-size:9px;padding:1px 6px;border-radius:4px;font-weight:600;}
.prole-prof{background:var(--purple-light);color:#A78BFA;}
.prole-etud{background:rgba(22,163,74,.2);color:#6EE7B7;}
.you-label{font-size:9px;font-weight:700;padding:1px 6px;border-radius:4px;background:rgba(124,58,237,.2);color:#A78BFA;margin-left:4px;}
.picons{margin-left:auto;display:flex;gap:5px;font-size:11px;}

/* COURSE NOTES */
.notes-area{width:100%;}
.notes-textarea{width:100%;border:1.5px solid var(--border);border-radius:9px;background:var(--surface-2);color:var(--text);font-family:inherit;font-size:12px;padding:10px;outline:none;resize:vertical;min-height:120px;line-height:1.6;}
.notes-textarea:focus{border-color:var(--purple);}
.notes-textarea::placeholder{color:var(--text-hint);}
.save-notes-btn{margin-top:8px;padding:7px 14px;border-radius:8px;border:none;background:var(--purple-light);color:#A78BFA;font-family:inherit;font-size:12px;font-weight:600;cursor:pointer;border:1px solid rgba(124,58,237,.3);transition:all .15s;}
.save-notes-btn:hover{background:rgba(124,58,237,.3);}

/* PERM MODAL */
.perm-overlay{position:fixed;inset:0;background:rgba(0,0,0,.85);backdrop-filter:blur(12px);z-index:999;display:flex;align-items:center;justify-content:center;}
.perm-card{background:var(--surface);border-radius:20px;border:1px solid var(--border-2);padding:36px 32px;max-width:400px;width:90%;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,.5);animation:popIn .3s cubic-bezier(.34,1.56,.64,1);}
@keyframes popIn{from{opacity:0;transform:scale(.88);}to{opacity:1;transform:scale(1);}}
.perm-icon{width:76px;height:76px;border-radius:50%;background:linear-gradient(135deg,rgba(124,58,237,.2),rgba(168,85,247,.1));border:1px solid rgba(124,58,237,.25);display:flex;align-items:center;justify-content:center;font-size:30px;color:#A78BFA;margin:0 auto 20px;}
.perm-title{font-size:20px;font-weight:700;margin-bottom:8px;}
.perm-desc{font-size:13px;color:var(--text-sub);line-height:1.65;margin-bottom:24px;}
.perm-desc strong{color:var(--text);}
.perm-actions{display:flex;gap:10px;}
.perm-allow{flex:1;padding:12px;border-radius:10px;border:none;background:linear-gradient(135deg,#7C3AED,#A855F7);color:#fff;font-family:inherit;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 4px 16px rgba(124,58,237,.3);}
.perm-allow:hover{opacity:.9;}
.perm-deny{padding:12px 18px;border-radius:10px;border:1px solid var(--border-2);background:transparent;color:var(--text-sub);font-family:inherit;font-size:14px;cursor:pointer;}

/* TOAST */
.toast{position:fixed;bottom:96px;left:50%;transform:translateX(-50%) translateY(10px);background:rgba(22,27,34,.92);backdrop-filter:blur(12px);color:var(--text);padding:10px 20px;border-radius:10px;font-size:13px;font-weight:500;border:1px solid var(--border-2);opacity:0;transition:opacity .25s,transform .25s;pointer-events:none;white-space:nowrap;z-index:500;}
.toast.show{opacity:1;transform:translateX(-50%) translateY(0);}
</style>
</head>
<body>
<!-- PERMISSION MODAL -->
<div class="perm-overlay" id="permOverlay">
  <div class="perm-card">
    <div class="perm-icon"><i class="fa-solid fa-graduation-cap"></i></div>
    <div class="perm-title">Rejoindre le cours</div>
    <div class="perm-desc">
      <strong>{{ $cour->titre }}</strong><br>
      Professeur : {{ $cour->professeur->name }}<br><br>
      Autoriser l'accès à votre <strong>caméra</strong> et <strong>microphone</strong> ?
    </div>
    <div class="perm-actions">
      <button class="perm-allow" onclick="startCamera()"><i class="fa-solid fa-video"></i>&nbsp; Rejoindre avec vidéo</button>
      <button class="perm-deny" onclick="joinWithoutCam()">Sans caméra</button>
    </div>
  </div>
</div>

<!-- TOPBAR -->
<header class="topbar">
  <a href="{{ route('cours.index') }}" class="logo">
    <div class="logo-mark"><i class="fa-solid fa-chalkboard-user"></i></div>
    <div class="logo-name">Smart<span>Meeting</span></div>
  </a>
  <div class="divider"></div>
  @if($cour->matiere)<span class="cours-matiere">{{ $cour->matiere }}</span>@endif
  <div class="cours-title">{{ $cour->titre }}</div>
  <div class="live-badge"><div class="live-dot"></div> EN DIRECT</div>
  <div class="topbar-timer" id="topTimer">00:00</div>
  <div class="topbar-right">
    <button class="tb-btn" onclick="togglePanel('participants')">
      <i class="fa-solid fa-users"></i> {{ $cour->participants->count() }} étudiants
    </button>
    @if(Auth::user()->isProfesseur() && $cour->professeur_id === Auth::id())
    <form method="POST" action="{{ route('cours.end', $cour->id) }}" style="display:inline;" onsubmit="return confirm('Terminer le cours ?')">
      @csrf @method('PATCH')
      <button type="submit" class="end-btn"><i class="fa-solid fa-stop-circle"></i> Terminer le cours</button>
    </form>
    @else
    <a href="{{ route('cours.index') }}" class="end-btn" onclick="return confirm('Quitter le cours ?')">
      <i class="fa-solid fa-right-from-bracket"></i> Quitter
    </a>
    @endif
  </div>
</header>

<!-- ROOM -->
<div class="room">
  <div class="video-area">
    <div class="screen-banner" id="screenBanner">
      <i class="fa-solid fa-display"></i> Partage d'écran actif
      <button class="stop-share" onclick="stopScreen()">Arrêter</button>
    </div>

    @php
      $isProfesseur = Auth::user()->isProfesseur();
      $count = max(1, $cour->participants->count() + 1);
      $gridClass = $count <= 1 ? 'grid-1' : ($count === 2 ? 'grid-2' : ($count <= 4 ? 'grid-3' : 'grid-4'));
      $colors = ['#7C3AED','#16A34A','#0A7EA4','#D97706','#DC2626','#0891B2'];
    @endphp

    <div class="video-grid {{ $gridClass }}" id="videoGrid">
      <!-- MOI -->
      <div class="vcell you" id="myCell">
        <video id="myVideo" autoplay muted playsinline></video>
        <div class="cam-off-overlay" id="myCamOff">
          <div class="cam-off-av">{{ strtoupper(substr(Auth::user()->name,0,2)) }}</div>
          <p style="font-size:12px;color:#8B949E;">Caméra désactivée</p>
        </div>
        @if($isProfesseur)
          <div class="you-tag prof-tag"><i class="fa-solid fa-chalkboard-user"></i> Professeur</div>
        @else
          <div class="you-tag">Vous</div>
        @endif
        <div class="nametag">{{ Auth::user()->name }}</div>
      </div>

      <!-- AUTRES -->
      @if($isProfesseur)
        @foreach($cour->participants->take(3) as $i => $p)
        <div class="vcell">
          <div class="cam-placeholder">
            <div class="big-avatar" style="background:{{ $colors[($i+1)%count($colors)] }};">{{ strtoupper(substr($p->user->name??'?',0,2)) }}</div>
            <p style="font-size:12px;color:#8B949E;">{{ $p->user->name ?? 'Étudiant' }}</p>
          </div>
          <div class="nametag">{{ $p->user->name ?? 'Étudiant' }}</div>
        </div>
        @endforeach
      @else
        <!-- Professeur principal -->
        <div class="vcell speaking">
          <div class="cam-placeholder">
            <div class="big-avatar av-professeur" style="background:linear-gradient(135deg,#7C3AED,#A855F7);">
              {{ strtoupper(substr($cour->professeur->name??'P',0,2)) }}
            </div>
            <p style="font-size:12px;color:#8B949E;">{{ $cour->professeur->name }}</p>
          </div>
          <div class="you-tag prof-tag"><i class="fa-solid fa-chalkboard-user"></i> Professeur</div>
          <div class="nametag">{{ $cour->professeur->name }}</div>
        </div>
      @endif
    </div>

    <!-- CONTROLS -->
    <div class="controls">
      <div class="ctrl" onclick="toggleMic()">
        <button class="ctrl-circle on" id="micCircle"><i class="fa-solid fa-microphone" id="micIcon"></i></button>
        <span class="ctrl-label" id="micLabel">Micro</span>
      </div>
      <div class="ctrl" onclick="toggleCam()">
        <button class="ctrl-circle on" id="camCircle"><i class="fa-solid fa-video" id="camIcon"></i></button>
        <span class="ctrl-label" id="camLabel">Caméra</span>
      </div>
      <div class="ctrl" onclick="toggleScreen()">
        <button class="ctrl-circle neutral" id="screenCircle"><i class="fa-solid fa-display" id="screenIcon"></i></button>
        <span class="ctrl-label" id="screenLabel">Partager</span>
      </div>
      <div class="sep-v"></div>
      <div class="ctrl" onclick="togglePanel('participants')">
        <button class="ctrl-circle neutral"><i class="fa-solid fa-users"></i></button>
        <span class="ctrl-label">Étudiants</span>
      </div>
      <div class="ctrl" onclick="togglePanel('notes')">
        <button class="ctrl-circle neutral"><i class="fa-solid fa-note-sticky"></i></button>
        <span class="ctrl-label">Notes</span>
      </div>
      <div class="sep-v"></div>
      <div class="ctrl" onclick="confirmEnd()">
        <button class="ctrl-circle end"><i class="fa-solid fa-{{ Auth::user()->isProfesseur() ? 'stop-circle' : 'right-from-bracket' }}"></i></button>
        <span class="ctrl-label" style="color:var(--danger);">{{ Auth::user()->isProfesseur() ? 'Terminer' : 'Quitter' }}</span>
      </div>
    </div>
  </div>

  <!-- SIDE PANEL -->
  <aside class="side-panel hidden" id="sidePanel">
    <div class="ptabs">
      <div class="ptab" id="ptab-participants" onclick="showTab('participants')"><i class="fa-solid fa-users"></i> Participants</div>
      <div class="ptab" id="ptab-fichiers" onclick="showTab('fichiers')"><i class="fa-solid fa-folder-open"></i> Supports <span id="fichiersBadge" style="background:#7C3AED;color:#fff;font-size:9px;padding:1px 5px;border-radius:100px;margin-left:2px;{{ $cour->fichiers->count() > 0 ? '' : 'display:none;' }}">{{ $cour->fichiers->count() }}</span></div>
      <div class="ptab" id="ptab-notes" onclick="showTab('notes')"><i class="fa-solid fa-note-sticky"></i> Notes</div>
    </div>

    <div class="tab-body" id="tab-participants" style="display:none;">
      <div class="p-count-label">Participants · {{ $cour->participants->count() + 1 }}</div>
      <!-- Professeur -->
      <div class="pitem">
        <div class="pav" style="background:linear-gradient(135deg,#7C3AED,#A855F7);">{{ strtoupper(substr($cour->professeur->name??'P',0,2)) }}</div>
        <div style="flex:1;">
          <div class="pname">{{ $cour->professeur->name ?? 'Professeur' }}
            @if($cour->professeur_id === Auth::id())<span class="you-label">Vous</span>@endif
          </div>
          <span class="prole-tag prole-prof">Professeur</span>
        </div>
        <div class="picons">
          <i class="fa-solid fa-microphone" style="color:#6EE7B7;"></i>
          <i class="fa-solid fa-video" style="color:#6EE7B7;"></i>
        </div>
      </div>
      @foreach($cour->participants as $i => $p)
      <div class="pitem">
        <div class="pav" style="background:linear-gradient(135deg,#16A34A,#22C55E);">{{ strtoupper(substr($p->user->name??'?',0,2)) }}</div>
        <div style="flex:1;">
          <div class="pname">{{ $p->user->name ?? 'Étudiant' }}
            @if($p->user_id === Auth::id())<span class="you-label">Vous</span>@endif
          </div>
          <span class="prole-tag prole-etud">Étudiant</span>
        </div>
        <div class="picons">
          <i class="fa-solid fa-{{ $i===0?'microphone':'microphone-slash' }}" style="color:{{ $i===0?'#6EE7B7':'var(--danger)' }};"></i>
          <i class="fa-solid fa-video" style="color:#6EE7B7;"></i>
        </div>
      </div>
      @endforeach
    </div>

    <div class="tab-body" id="tab-fichiers" style="display:none;">
      <div class="p-count-label">📁 Supports de cours · {{ $cour->fichiers->count() }}</div>

      @if($cour->fichiers->count() > 0)
        @foreach($cour->fichiers as $f)
        <div style="display:flex;align-items:center;gap:9px;padding:9px 10px;border-radius:9px;border:1px solid var(--border);background:var(--surface-3);margin-bottom:6px;">
          <div style="width:32px;height:32px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:14px;background:{{ $f->couleur }}18;color:{{ $f->couleur }};flex-shrink:0;">
            <i class="fa-solid {{ $f->icone }}"></i>
          </div>
          <div style="flex:1;min-width:0;">
            <div style="font-size:11px;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $f->nom_original }}">{{ $f->nom_original }}</div>
            <div style="font-size:10px;color:var(--text-hint);margin-top:2px;">{{ $f->taille_formatee }}</div>
          </div>
          <a href="{{ route('cours.fichiers.download', [$cour->id, $f->id]) }}"
             style="width:28px;height:28px;border-radius:7px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:11px;text-decoration:none;flex-shrink:0;"
             title="Télécharger">
            <i class="fa-solid fa-download"></i>
          </a>
          @if(Auth::user()->isProfesseur() && $cour->professeur_id === Auth::id())
          <form method="POST" action="{{ route('cours.fichiers.destroy', [$cour->id, $f->id]) }}"
                onsubmit="return confirm('Supprimer ce fichier ?')" style="flex-shrink:0;">
            @csrf @method('DELETE')
            <button type="submit" style="width:28px;height:28px;border-radius:7px;background:var(--danger-light);color:var(--danger);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:11px;" title="Supprimer">
              <i class="fa-solid fa-trash"></i>
            </button>
          </form>
          @endif
        </div>
        @endforeach
      @else
        <div style="text-align:center;padding:30px 10px;color:var(--text-hint);">
          <i class="fa-solid fa-folder-open" style="font-size:32px;display:block;margin-bottom:10px;opacity:.2;"></i>
          <p style="font-size:12px;">Aucun support partagé.</p>
        </div>
      @endif

      {{-- Upload rapide (professeur propriétaire seulement) --}}
      @if(Auth::user()->isProfesseur() && $cour->professeur_id === Auth::id())
      <div style="margin-top:12px;border-top:1px solid var(--border);padding-top:12px;">
        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#A78BFA;display:flex;align-items:center;gap:5px;margin-bottom:8px;">
          <i class="fa-solid fa-arrow-up-from-bracket"></i> Ajouter un support
        </div>
        <form method="POST" action="{{ route('cours.fichiers.store', $cour->id) }}"
              enctype="multipart/form-data" id="roomUploadForm">
          @csrf
          <label style="display:block;border:2px dashed rgba(124,58,237,.4);border-radius:9px;padding:12px;text-align:center;cursor:pointer;background:rgba(124,58,237,.04);font-size:11px;color:var(--text-sub);">
            <input type="file" name="fichier" id="roomFileInput"
                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.jpg,.jpeg,.png,.gif"
                   style="display:none;" onchange="roomFilePick(this)"/>
            <i class="fa-solid fa-cloud-arrow-up" style="font-size:20px;color:#A78BFA;display:block;margin-bottom:5px;"></i>
            <strong style="color:#A78BFA;">Cliquez</strong> pour choisir un fichier<br>
            <span style="font-size:10px;color:var(--text-hint);">PDF · Word · Excel · PPT — max 50 Mo</span>
          </label>
          <div id="roomPreview" style="display:none;margin-top:8px;padding:7px 10px;border-radius:8px;background:rgba(124,58,237,.15);border:1px solid rgba(124,58,237,.2);font-size:11px;font-weight:600;color:#A78BFA;">
            <i class="fa-solid fa-file-circle-check"></i>
            <span id="roomFileName"></span>
          </div>
          <button type="submit" id="roomSendBtn" disabled
                  style="width:100%;margin-top:8px;padding:8px;border-radius:8px;border:none;background:linear-gradient(135deg,#7C3AED,#A855F7);color:#fff;font-family:inherit;font-size:12px;font-weight:700;cursor:pointer;opacity:.4;"
                  onclick="roomSend(this)">
            <i class="fa-solid fa-arrow-up-from-bracket"></i> Envoyer
          </button>
        </form>
      </div>
      @endif
    </div>

    <div class="tab-body" id="tab-notes" style="display:none;">
      <div class="p-count-label">📝 Notes de cours</div>
      <div class="notes-area">
        <textarea class="notes-textarea" id="notesText" placeholder="Prenez vos notes ici...
Elles seront sauvegardées localement."></textarea>
        <button class="save-notes-btn" onclick="saveNotes()"><i class="fa-solid fa-floppy-disk"></i> Sauvegarder les notes</button>
      </div>
      <div style="margin-top:16px;">
        <div class="p-count-label">📋 Informations du cours</div>
        <div style="font-size:12px;color:var(--text-sub);line-height:1.8;">
          <div>🎓 <strong style="color:var(--text);">{{ $cour->titre }}</strong></div>
          @if($cour->matiere)<div>📚 Matière : {{ $cour->matiere }}</div>@endif
          @if($cour->niveau)<div>🏫 Niveau : {{ $cour->niveau }}</div>@endif
          <div>⏱️ Durée : {{ $cour->duree }} minutes</div>
          @if($cour->description)<div style="margin-top:6px;font-style:italic;">{{ $cour->description }}</div>@endif
        </div>
      </div>
    </div>
  </aside>
</div>

<div class="toast" id="toast"></div>

<script>
let micOn=true,camOn=true,screenOn=false,panelOpen=false,activeTab='';
let stream=null,screenStream=null,timerSec=0,timerInterval;

// Load notes from localStorage
const notesKey='cours_notes_{{ $cour->id }}';
document.addEventListener('DOMContentLoaded',()=>{
  const saved = localStorage.getItem(notesKey);
  if(saved) document.getElementById('notesText').value = saved;
});

function saveNotes(){
  localStorage.setItem(notesKey, document.getElementById('notesText').value);
  toast('📝 Notes sauvegardées !');
}

function startTimer(){
  timerInterval=setInterval(()=>{
    timerSec++;
    const m=String(Math.floor(timerSec/60)).padStart(2,'0');
    const s=String(timerSec%60).padStart(2,'0');
    document.getElementById('topTimer').textContent=m+':'+s;
  },1000);
}
async function startCamera(){
  document.getElementById('permOverlay').style.display='none';
  try{
    stream=await navigator.mediaDevices.getUserMedia({video:true,audio:true});
    document.getElementById('myVideo').srcObject=stream;
    toast('📹 Caméra et microphone activés');
  }catch(e){joinWithoutCam();return;}
  startTimer();
}
function joinWithoutCam(){
  document.getElementById('permOverlay').style.display='none';
  camOn=false;
  document.getElementById('myCamOff').classList.add('show');
  updateCamUI();
  toast('🎙️ Connecté en mode audio');
  startTimer();
  navigator.mediaDevices.getUserMedia({audio:true}).then(s=>{stream=s;}).catch(()=>{});
}
function toggleMic(){
  micOn=!micOn;
  if(stream)stream.getAudioTracks().forEach(t=>t.enabled=micOn);
  updateMicUI();
  toast(micOn?'🎙️ Microphone activé':'🔇 Microphone désactivé');
}
function updateMicUI(){
  document.getElementById('micCircle').className='ctrl-circle '+(micOn?'on':'off');
  document.getElementById('micIcon').className=micOn?'fa-solid fa-microphone':'fa-solid fa-microphone-slash';
  document.getElementById('micLabel').textContent=micOn?'Micro':'Muet';
}
function toggleCam(){
  camOn=!camOn;
  if(stream)stream.getVideoTracks().forEach(t=>t.enabled=camOn);
  document.getElementById('myCamOff').classList.toggle('show',!camOn);
  updateCamUI();
  toast(camOn?'📹 Caméra activée':'📷 Caméra désactivée');
}
function updateCamUI(){
  document.getElementById('camCircle').className='ctrl-circle '+(camOn?'on':'off');
  document.getElementById('camIcon').className=camOn?'fa-solid fa-video':'fa-solid fa-video-slash';
  document.getElementById('camLabel').textContent=camOn?'Caméra':'Cam. off';
}
async function toggleScreen(){
  if(!screenOn){
    try{
      screenStream=await navigator.mediaDevices.getDisplayMedia({video:{cursor:'always'},audio:false});
      const v=document.getElementById('myVideo');
      v.srcObject=screenStream;v.classList.add('screen');
      screenOn=true;
      document.getElementById('screenCircle').className='ctrl-circle screen-on';
      document.getElementById('screenLabel').textContent='Arrêter';
      document.getElementById('screenBanner').classList.add('show');
      toast('🖥️ Partage d\'écran activé');
      screenStream.getVideoTracks()[0].onended=()=>stopScreen();
    }catch(e){toast('❌ Partage annulé');}
  }else{stopScreen();}
}
function stopScreen(){
  if(screenStream){screenStream.getTracks().forEach(t=>t.stop());screenStream=null;}
  const v=document.getElementById('myVideo');
  v.classList.remove('screen');
  if(stream&&camOn)v.srcObject=stream;else v.srcObject=null;
  screenOn=false;
  document.getElementById('screenCircle').className='ctrl-circle neutral';
  document.getElementById('screenLabel').textContent='Partager';
  document.getElementById('screenBanner').classList.remove('show');
  toast('🖥️ Partage arrêté');
}
function togglePanel(tab){
  if(panelOpen&&activeTab===tab){
    document.getElementById('sidePanel').classList.add('hidden');
    panelOpen=false;activeTab='';
  }else{
    document.getElementById('sidePanel').classList.remove('hidden');
    panelOpen=true;showTab(tab);
  }
}
function showTab(name){
  activeTab=name;
  ['participants','fichiers','notes'].forEach(t=>{
    document.getElementById('tab-'+t).style.display='none';
    document.getElementById('ptab-'+t).classList.remove('active');
  });
  document.getElementById('tab-'+name).style.display='block';
  document.getElementById('ptab-'+name).classList.add('active');
  if(!panelOpen){document.getElementById('sidePanel').classList.remove('hidden');panelOpen=true;}
}
function roomFilePick(input){
  const f=input.files[0]; if(!f)return;
  document.getElementById('roomFileName').textContent=f.name;
  document.getElementById('roomPreview').style.display='block';
  const btn=document.getElementById('roomSendBtn');
  btn.disabled=false; btn.style.opacity='1';
}
function roomSend(btn){
  btn.disabled=true; btn.style.opacity='.5';
  btn.innerHTML='<i class="fa-solid fa-spinner fa-spin"></i> Envoi…';
}
function confirmEnd(){
  const isProfesseur = {{ Auth::user()->isProfesseur() ? 'true' : 'false' }};
  const msg = isProfesseur ? 'Terminer le cours pour tous les participants ?' : 'Quitter le cours ?';
  if(confirm(msg)){
    clearInterval(timerInterval);
    if(stream)stream.getTracks().forEach(t=>t.stop());
    if(screenStream)screenStream.getTracks().forEach(t=>t.stop());
    @if(Auth::user()->isProfesseur() && $cour->professeur_id === Auth::id())
    document.querySelector('form[action*="end"]')?.submit();
    @else
    window.location='{{ route("cours.index") }}';
    @endif
  }
}
let toastTimer;
function toast(msg){
  const el=document.getElementById('toast');
  el.textContent=msg;el.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer=setTimeout(()=>el.classList.remove('show'),2800);
}
document.addEventListener('keydown',e=>{
  if(e.target.tagName==='INPUT'||e.target.tagName==='TEXTAREA')return;
  if(e.key==='m'||e.key==='M')toggleMic();
  if(e.key==='v'||e.key==='V')toggleCam();
  if(e.key==='s'||e.key==='S')toggleScreen();
});
</script>
</body>
</html>
