<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Compte rendu — {{ $meeting->titre }}</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Segoe UI', Arial, sans-serif;
    font-size: 13px;
    color: #1a1a2e;
    background: #fff;
    padding: 0;
  }

  /* ── PAGE LAYOUT ── */
  .page {
    max-width: 794px;
    margin: 0 auto;
    padding: 40px 48px;
    background: #fff;
  }

  /* ── HEADER ── */
  .header {
    background: linear-gradient(135deg, #0A2540, #0A7EA4);
    border-radius: 12px;
    padding: 28px 32px;
    margin-bottom: 28px;
    color: #fff;
  }
  .header-label {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: rgba(255,255,255,.6);
    margin-bottom: 6px;
  }
  .header-title {
    font-size: 22px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 6px;
    line-height: 1.2;
  }
  .header-meta {
    font-size: 12px;
    color: rgba(255,255,255,.75);
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
  }
  .header-meta span { display: flex; align-items: center; gap: 5px; }

  /* ── LOGO ── */
  .logo-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 14px;
    border-bottom: 2px solid #E2E8F0;
  }
  .logo-name { font-size: 18px; font-weight: 800; color: #0A2540; }
  .logo-name span { color: #0A7EA4; }
  .doc-date { font-size: 11px; color: #64748B; }

  /* ── SECTIONS ── */
  .section { margin-bottom: 24px; }
  .section-title {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .8px;
    color: #0A7EA4;
    border-bottom: 2px solid #E0F4FA;
    padding-bottom: 6px;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 7px;
  }

  /* ── INFO GRID ── */
  .info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 24px;
  }
  .info-box {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 14px 16px;
  }
  .info-box-label {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .7px;
    color: #94A3B8;
    margin-bottom: 8px;
  }
  .info-row {
    font-size: 12px;
    color: #374151;
    margin-bottom: 5px;
    display: flex;
    align-items: flex-start;
    gap: 6px;
  }
  .info-row .dot { color: #0A7EA4; font-weight: 700; }

  /* ── AGENDA ── */
  .agenda-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #F1F5F9;
  }
  .agenda-item:last-child { border-bottom: none; }
  .agenda-num {
    width: 24px;
    height: 24px;
    border-radius: 6px;
    background: #E0F4FA;
    color: #0A7EA4;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: 700;
    flex-shrink: 0;
  }
  .agenda-titre { flex: 1; font-size: 13px; color: #1E293B; }
  .agenda-duree { font-size: 11px; color: #94A3B8; white-space: nowrap; }

  /* ── DECISIONS ── */
  .decision-item {
    display: flex;
    gap: 8px;
    padding: 8px 12px;
    background: #F0FDF4;
    border: 1px solid #BBF7D0;
    border-radius: 8px;
    margin-bottom: 6px;
  }
  .decision-check { color: #16A34A; font-size: 13px; flex-shrink: 0; margin-top: 1px; }
  .decision-texte { font-size: 13px; color: #166534; line-height: 1.5; }

  /* ── TASKS ── */
  .task-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    margin-bottom: 6px;
  }
  .task-titre { flex: 1; font-size: 12px; color: #1E293B; font-weight: 600; }
  .task-resp { font-size: 11px; color: #64748B; white-space: nowrap; }
  .task-date { font-size: 11px; color: #94A3B8; white-space: nowrap; }
  .badge {
    font-size: 9px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 100px;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .badge-green  { background: #DCFCE7; color: #16A34A; }
  .badge-red    { background: #FEE2E2; color: #DC2626; }
  .badge-blue   { background: #DBEAFE; color: #2563EB; }
  .badge-gray   { background: #F1F5F9; color: #64748B; }

  /* ── NOTES ── */
  .note-box {
    background: #FFFBEB;
    border: 1px solid #FDE68A;
    border-radius: 8px;
    padding: 12px 14px;
    margin-bottom: 6px;
    font-size: 13px;
    color: #92400E;
    line-height: 1.6;
  }

  /* ── SIGNATURE ── */
  .signature-bar {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-top: 32px;
    padding-top: 20px;
    border-top: 2px solid #E2E8F0;
  }
  .sign-box { text-align: center; }
  .sign-label { font-size: 11px; color: #94A3B8; margin-bottom: 40px; text-transform: uppercase; letter-spacing: .6px; }
  .sign-line { border-top: 1px solid #CBD5E1; padding-top: 6px; font-size: 11px; color: #64748B; }

  /* ── FOOTER ── */
  .footer {
    margin-top: 28px;
    padding-top: 14px;
    border-top: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 10px;
    color: #94A3B8;
  }

  /* ── PRINT BUTTON (web only) ── */
  .print-bar {
    position: fixed;
    bottom: 24px;
    right: 24px;
    display: flex;
    gap: 10px;
    z-index: 100;
  }
  .btn-print {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, #0A7EA4, #16A34A);
    color: #fff;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(10,126,164,.35);
    transition: opacity .15s, transform .15s;
  }
  .btn-print:hover { opacity: .9; transform: translateY(-2px); }
  .btn-back {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 12px;
    border: 1px solid #E2E8F0;
    background: #fff;
    color: #475569;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,.08);
    text-decoration: none;
    transition: all .15s;
  }
  .btn-back:hover { border-color: #0A7EA4; color: #0A7EA4; }

  /* ── PRINT MEDIA ── */
  @media print {
    body { padding: 0; background: #fff; }
    .page { padding: 20px 28px; max-width: 100%; }
    .print-bar { display: none !important; }
    .header { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .decision-item { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .badge { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    @page { margin: 10mm; size: A4; }
  }
</style>
</head>
<body>

<div class="page">

  {{-- Logo bar --}}
  <div class="logo-bar">
    <div class="logo-name">Smart<span>Meeting</span></div>
    <div class="doc-date">
      Généré le {{ \Carbon\Carbon::now()->translatedFormat('d F Y à H:i') }}
    </div>
  </div>

  {{-- Header --}}
  <div class="header">
    <div class="header-label">Compte rendu officiel</div>
    <div class="header-title">{{ $meeting->titre }}</div>
    <div class="header-meta">
      <span>📅 {{ \Carbon\Carbon::parse($meeting->date_reunion)->translatedFormat('l d F Y') }}</span>
      <span>🕐 {{ \Carbon\Carbon::parse($meeting->heure_debut)->format('H:i') }}</span>
      @if($meeting->lieu)<span>📍 {{ $meeting->lieu }}</span>@endif
      <span>⏱ {{ $meeting->duree }} minutes</span>
    </div>
  </div>

  {{-- Info grid --}}
  <div class="info-grid">
    <div class="info-box">
      <div class="info-box-label">👥 Participants ({{ $meeting->participants->count() }})</div>
      @foreach($meeting->participants as $p)
      <div class="info-row">
        <span class="dot">•</span>
        <span><strong>{{ $p->user->name ?? '?' }}</strong> <span style="color:#94A3B8;">({{ $p->role_reunion }})</span></span>
      </div>
      @endforeach
    </div>
    <div class="info-box">
      <div class="info-box-label">ℹ️ Informations</div>
      <div class="info-row"><span class="dot">•</span><span>Type : <strong>{{ $meeting->type }}</strong></span></div>
      <div class="info-row"><span class="dot">•</span><span>Priorité : <strong>{{ $meeting->priorite }}</strong></span></div>
      <div class="info-row"><span class="dot">•</span><span>Statut : <strong>{{ $meeting->statut }}</strong></span></div>
      @if($meeting->lieu)<div class="info-row"><span class="dot">•</span><span>Lieu : <strong>{{ $meeting->lieu }}</strong></span></div>@endif
    </div>
  </div>

  {{-- Ordre du jour --}}
  @if($meeting->agendas->count())
  <div class="section">
    <div class="section-title">📋 Ordre du jour</div>
    @foreach($meeting->agendas->sortBy('ordre') as $a)
    <div class="agenda-item">
      <div class="agenda-num">{{ $a->ordre }}</div>
      <div class="agenda-titre">{{ $a->titre }}</div>
      <div class="agenda-duree">{{ $a->duree }} min</div>
    </div>
    @endforeach
  </div>
  @endif

  {{-- Décisions --}}
  @if($meeting->decisions->count())
  <div class="section">
    <div class="section-title">✅ Décisions prises</div>
    @foreach($meeting->decisions as $d)
    <div class="decision-item">
      <span class="decision-check">✓</span>
      <span class="decision-texte">{{ $d->texte }}</span>
    </div>
    @endforeach
  </div>
  @endif

  {{-- Tâches --}}
  @if($meeting->tasks->count())
  <div class="section">
    <div class="section-title">📌 Actions à suivre</div>
    @foreach($meeting->tasks as $t)
    @php
      $badgeClass = match($t->statut) {
        'Terminee' => 'badge-green',
        'En retard' => 'badge-red',
        default => 'badge-blue',
      };
    @endphp
    <div class="task-item">
      <span class="badge {{ $badgeClass }}">{{ $t->statut }}</span>
      <span class="task-titre">{{ $t->titre }}</span>
      @if($t->responsable)<span class="task-resp">{{ $t->responsable }}</span>@endif
      @if($t->deadline)<span class="task-date">{{ \Carbon\Carbon::parse($t->deadline)->format('d/m/Y') }}</span>@endif
    </div>
    @endforeach
  </div>
  @endif

  {{-- Notes --}}
  @if($meeting->notes->count())
  <div class="section">
    <div class="section-title">📝 Notes de séance</div>
    @foreach($meeting->notes as $n)
    <div class="note-box">{{ $n->contenu }}</div>
    @endforeach
  </div>
  @endif

  {{-- Signatures --}}
  <div class="signature-bar">
    @php $animateur = $meeting->participants->firstWhere('role_reunion','Animateur'); @endphp
    @php $rapporteur = $meeting->participants->firstWhere('role_reunion','Rapporteur'); @endphp
    <div class="sign-box">
      <div class="sign-label">Animateur de séance</div>
      <div class="sign-line">{{ $animateur?->user?->name ?? '___________________' }}</div>
    </div>
    <div class="sign-box">
      <div class="sign-label">Rapporteur</div>
      <div class="sign-line">{{ $rapporteur?->user?->name ?? '___________________' }}</div>
    </div>
  </div>

  {{-- Footer --}}
  <div class="footer">
    <span>SmartMeeting — Système de gestion des réunions</span>
    <span>Document officiel — {{ \Carbon\Carbon::now()->format('d/m/Y') }}</span>
  </div>

</div>

{{-- Boutons (cachés à l'impression) --}}
<div class="print-bar">
  <a href="{{ route('report.show', $meeting->id) }}" class="btn-back">
    ← Retour
  </a>
  <button class="btn-print" onclick="window.print()">
    🖨️ Télécharger / Imprimer PDF
  </button>
</div>

<script>
  // Auto-open print dialog after a short delay for direct PDF download
  window.addEventListener('load', function() {
    const params = new URLSearchParams(window.location.search);
    if (params.get('auto') === '1') {
      setTimeout(() => window.print(), 500);
    }
  });
</script>

</body>
</html>
