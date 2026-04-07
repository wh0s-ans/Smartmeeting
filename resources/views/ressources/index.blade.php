@extends('layouts.app')
@section('title','Ressources partagées')
@section('styles')
<style>
/* reuse some styles from cours/show for file list */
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
</style>
@endsection

@section('content')
@php
  $isProf = $user->isProfesseur();
@endphp

<h1 style="font-size:22px;font-weight:800;color:var(--text);margin-bottom:14px;">📚 Ressources partagées</h1>
<p style="font-size:13px;color:var(--text-sub);margin-bottom:18px;">Tous les professeurs peuvent déposer des documents (PDF, Word, PPT, etc.). Les étudiants peuvent les consulter et les télécharger à tout moment.</p>

@if(session('success'))
  <div class="alert alert-success">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
  </div>
@endif
@if(session('error'))
  <div class="alert alert-danger">
    <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
  </div>
@endif

<div class="card" style="padding:20px;">
  @if($ressources->count() > 0)
    <div class="f-list">
      @foreach($ressources as $r)
        <div class="f-item">
          <div class="f-ico" style="background:{{ $r->couleur }}18;color:{{ $r->couleur }};">
            <i class="fa-solid {{ $r->icone }}"></i>
          </div>
          <div class="f-info">
            <div class="f-nom" title="{{ $r->nom_original }}">{{ $r->nom_original }}</div>
            <div class="f-meta">
              <span><i class="fa-solid fa-weight-hanging"></i> {{ $r->taille_formatee }}</span>
              <span><i class="fa-solid fa-clock"></i> {{ $r->created_at->diffForHumans() }}</span>
              @if($r->uploader)
              <span><i class="fa-solid fa-user"></i> {{ $r->uploader->name }}</span>
              @endif
            </div>
          </div>
          <div class="f-actions">
            <a href="{{ route('ressources.download', $r->id) }}" class="f-btn f-btn-dl" title="Télécharger">
              <i class="fa-solid fa-download"></i> Télécharger
            </a>
            @if($isProf)
            <form method="POST" action="{{ route('ressources.destroy', $r->id) }}" onsubmit="return confirm('Supprimer ce fichier ?')">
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

    <div style="margin-top:14px;">{{ $ressources->links() }}</div>
  @else
    <div class="f-empty" style="padding:30px;">
      <i class="fa-solid fa-folder-open"></i>
      <p style="margin-top:10px;">Aucune ressource partagée pour le moment.</p>
    </div>
  @endif

  @if($isProf)
  <div class="upload-section">
    <div class="upload-label"><i class="fa-solid fa-arrow-up-from-bracket"></i> Déposer un nouveau fichier</div>

    <div id="uploadMessage"></div>

    <form method="POST" action="{{ route('ressources.store') }}" enctype="multipart/form-data" id="uploadForm" onsubmit="uploadResource(event)">
      @csrf

      <div class="drop-zone" id="dropZone" ondragover="dzOver(event)" ondragleave="dzLeave()" ondrop="dzDrop(event)">
        <input type="file" name="fichier" id="fileInput" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip,.rar,.jpg,.jpeg,.png,.gif" onchange="onPick(this)"/>
        <i class="fa-solid fa-cloud-arrow-up dz-icon"></i>
        <p class="dz-text">Glissez votre fichier ici<br>ou <strong>cliquez pour parcourir</strong></p>
        <p class="dz-formats">PDF · Word · Excel · PowerPoint · Images · ZIP — max 50 Mo</p>
      </div>

      <div class="sel-preview" id="selPreview">
        <i class="fa-solid fa-file-circle-check"></i>
        <span class="sp-name" id="spName">—</span>
        <span class="sp-size" id="spSize"></span>
      </div>

      <div class="prog-wrap" id="progWrap">
        <div class="prog-inner" id="progBar"></div>
      </div>

      <button type="submit" class="send-btn" id="sendBtn" disabled>
        <i class="fa-solid fa-arrow-up-from-bracket"></i> Envoyer le fichier
      </button>
    </form>
  </div>
  @endif
</div>
@endsection

@section('scripts')
<script>
function onPick(input) {
  const f = input.files[0]; if (!f) return;
  showPreview(f.name, f.size);
}
function dzOver(e) { e.preventDefault(); document.getElementById('dropZone').classList.add('drag-over'); }
function dzLeave() { document.getElementById('dropZone').classList.remove('drag-over'); }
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

function uploadResource(event) {
  event.preventDefault();

  const form = document.getElementById('uploadForm');
  const btn = document.getElementById('sendBtn');
  const pw = document.getElementById('progWrap');
  const pb = document.getElementById('progBar');
  const message = document.getElementById('uploadMessage');

  const fileInput = document.getElementById('fileInput');
  if (!fileInput.files.length) return;

  const fd = new FormData(form);
  const xhr = new XMLHttpRequest();

  xhr.open('POST', form.action, true);
  xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

  xhr.upload.addEventListener('progress', (e) => {
    if (e.lengthComputable) {
      const pct = Math.round((e.loaded / e.total) * 100);
      pb.style.width = pct + '%';
    }
  });

  xhr.addEventListener('loadstart', () => {
    pw.style.display = 'block';
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Envoi en cours…';
    message.innerHTML = '';
  });

  xhr.addEventListener('load', () => {
    pw.style.display = 'none';
    btn.disabled = false;
    btn.innerHTML = '<i class="fa-solid fa-arrow-up-from-bracket"></i> Envoyer le fichier';

    if (xhr.status >= 200 && xhr.status < 300) {
      message.innerHTML = '<div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Fichier uploadé avec succès.</div>';
      // Reload the page to see the new file in the list
      setTimeout(() => window.location.reload(), 700);
    } else {
      message.innerHTML = '<div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> Erreur lors de l\'upload. Veuillez réessayer.</div>';
    }
  });

  xhr.addEventListener('error', () => {
    pw.style.display = 'none';
    btn.disabled = false;
    btn.innerHTML = '<i class="fa-solid fa-arrow-up-from-bracket"></i> Envoyer le fichier';
    message.innerHTML = '<div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation"></i> Erreur réseau lors de l\'upload.</div>';
  });

  xhr.send(fd);
}

function fmtSize(b) {
  if (b < 1024)    return b + ' o';
  if (b < 1048576) return (b / 1024).toFixed(1) + ' Ko';
  return (b / 1048576).toFixed(1) + ' Mo';
}
</script>
@endsection
