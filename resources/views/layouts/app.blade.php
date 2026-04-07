<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>SmartMeeting — @yield('title','Dashboard')</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
:root{
  --primary:#0A7EA4;--primary-h:#086B8C;--primary-light:#E0F4FA;--primary-glow:rgba(10,126,164,.15);
  --accent:#16A34A;--accent-light:#DCFCE7;
  --warn:#D97706;--warn-light:#FEF3C7;
  --danger:#DC2626;--danger-light:#FEE2E2;
  --purple:#7C3AED;--purple-light:rgba(124,58,237,.15);
  --sidebar-bg:#1E1F26;--sidebar-w:68px;--sidebar-full:240px;--topbar-h:52px;
  --bg:#F0F2F5;--surface:#FFFFFF;--surface-2:#F8FAFC;--surface-3:#F1F5F9;
  --border:#E2E8F0;--border-2:#CBD5E1;
  --text:#111827;--text-sub:#4B5563;--text-hint:#9CA3AF;
  --shadow-sm:0 1px 3px rgba(0,0,0,.08);--shadow-md:0 4px 16px rgba(0,0,0,.08);
  --r-sm:6px;--r-md:10px;--r-lg:14px;--r-xl:18px;
  font-family:'Outfit',sans-serif;
}
[data-theme="dark"]{
  --primary-light:rgba(10,126,164,.2);--accent-light:rgba(22,163,74,.2);
  --warn-light:rgba(217,119,6,.2);--danger-light:rgba(220,38,38,.2);
  --sidebar-bg:#111318;
  --bg:#1A1D24;--surface:#21252E;--surface-2:#191C23;--surface-3:#1C2029;
  --border:rgba(255,255,255,.07);--border-2:rgba(255,255,255,.12);
  --text:#F1F5F9;--text-sub:#94A3B8;--text-hint:#475569;
  --shadow-sm:0 1px 3px rgba(0,0,0,.3);--shadow-md:0 4px 16px rgba(0,0,0,.3);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html,body{height:100%;}
body{background:var(--bg);color:var(--text);display:flex;min-height:100vh;transition:background .3s,color .3s;overflow-x:hidden;}
a{text-decoration:none;color:inherit;}
button{font-family:inherit;}

/* ── SIDEBAR ── */
.sidebar{width:var(--sidebar-w);background:var(--sidebar-bg);display:flex;flex-direction:column;align-items:center;padding:10px 0;position:fixed;top:0;left:0;bottom:0;z-index:200;transition:width .25s cubic-bezier(.4,0,.2,1),transform .25s cubic-bezier(.4,0,.2,1);overflow:hidden;box-shadow:2px 0 20px rgba(0,0,0,.15);}
.sidebar:hover,.sidebar.open{width:var(--sidebar-full);}
.sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:199;backdrop-filter:blur(2px);}
.sidebar-overlay.show{display:block;}
.sb-logo{width:100%;display:flex;align-items:center;gap:12px;padding:6px 13px 12px;border-bottom:1px solid rgba(255,255,255,.06);margin-bottom:6px;white-space:nowrap;overflow:hidden;}
.sb-logo-mark{width:38px;height:38px;border-radius:10px;flex-shrink:0;background:linear-gradient(135deg,#0A7EA4,#16A34A);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(10,126,164,.4);}
.sb-logo-mark i{font-size:16px;color:#fff;}
.sb-logo-label{font-size:15px;font-weight:700;color:#fff;opacity:0;transition:opacity .2s;white-space:nowrap;}
.sb-logo-label span{color:#34D399;}
.sidebar:hover .sb-logo-label,.sidebar.open .sb-logo-label{opacity:1;}
.sb-section{font-size:9px;font-weight:600;letter-spacing:1.2px;color:rgba(255,255,255,.25);text-transform:uppercase;padding:10px 17px 3px;white-space:nowrap;width:100%;opacity:0;transition:opacity .2s;}
.sidebar:hover .sb-section,.sidebar.open .sb-section{opacity:1;}
.nav-item{display:flex;align-items:center;gap:11px;padding:8px 14px;margin:1px 6px;border-radius:var(--r-md);color:rgba(255,255,255,.5);cursor:pointer;transition:all .15s;white-space:nowrap;overflow:hidden;width:calc(100% - 12px);position:relative;}
.nav-item:hover{background:rgba(255,255,255,.08);color:rgba(255,255,255,.9);}
.nav-item.active{background:linear-gradient(135deg,rgba(10,126,164,.3),rgba(22,163,74,.15));color:#fff;border:1px solid rgba(10,126,164,.25);}
.nav-item.active::before{content:'';position:absolute;left:0;top:20%;bottom:20%;width:3px;border-radius:0 3px 3px 0;background:linear-gradient(to bottom,#0A7EA4,#16A34A);}
.nav-item.cours-active{background:linear-gradient(135deg,rgba(124,58,237,.3),rgba(124,58,237,.1));border:1px solid rgba(124,58,237,.25);}
.nav-item.cours-active::before{background:linear-gradient(to bottom,#7C3AED,#A855F7);}
.nav-icon{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;}
.nav-item.active .nav-icon{background:rgba(10,126,164,.2);color:#34D399;}
.nav-item.cours-active .nav-icon{background:rgba(124,58,237,.2);color:#A78BFA;}
.nav-label{font-size:13px;font-weight:500;opacity:0;transition:opacity .2s;flex:1;}
.sidebar:hover .nav-label,.sidebar.open .nav-label{opacity:1;}
.nav-badge{margin-left:auto;min-width:18px;height:18px;background:var(--accent);color:#fff;font-size:9px;font-weight:700;border-radius:9px;padding:0 5px;display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity .2s;flex-shrink:0;}
.sidebar:hover .nav-badge,.sidebar.open .nav-badge{opacity:1;}
.nav-badge.warn{background:var(--warn);}
.nav-badge.purple{background:#7C3AED;}
/* Role badge on sidebar */
.role-chip{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:100px;font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;flex-shrink:0;opacity:0;transition:opacity .2s;}
.sidebar:hover .role-chip,.sidebar.open .role-chip{opacity:1;}
.role-admin{background:rgba(220,38,38,.2);color:#FCA5A5;}
.role-directeur{background:rgba(217,119,6,.2);color:#FCD34D;}
.role-professeur{background:rgba(10,126,164,.2);color:#67E8F9;}
.role-etudiant{background:rgba(22,163,74,.2);color:#6EE7B7;}
.sb-bottom{margin-top:auto;width:100%;border-top:1px solid rgba(255,255,255,.06);padding:10px 6px 0;}
.user-btn{display:flex;align-items:center;gap:10px;padding:8px 9px;border-radius:var(--r-md);cursor:pointer;transition:background .15s;white-space:nowrap;overflow:hidden;}
.user-btn:hover{background:rgba(255,255,255,.07);}
.user-av{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff;flex-shrink:0;position:relative;}
.user-av::after{content:'';position:absolute;width:9px;height:9px;border-radius:50%;background:#22C55E;border:2px solid var(--sidebar-bg);bottom:0;right:0;}
.user-info{opacity:0;transition:opacity .2s;min-width:0;}
.sidebar:hover .user-info,.sidebar.open .user-info{opacity:1;}
.user-name{font-size:12px;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.user-role-text{font-size:10px;color:rgba(255,255,255,.4);text-transform:capitalize;}

/* ── BOTTOM NAV ── */
.bottom-nav{display:none;position:fixed;bottom:0;left:0;right:0;background:var(--sidebar-bg);border-top:1px solid rgba(255,255,255,.08);z-index:200;padding:6px 0 max(6px,env(safe-area-inset-bottom));}
.bn-inner{display:flex;justify-content:space-around;align-items:center;}
.bn-item{display:flex;flex-direction:column;align-items:center;gap:3px;padding:6px 10px;border-radius:10px;cursor:pointer;color:rgba(255,255,255,.45);transition:all .15s;min-width:44px;}
.bn-item.active{color:#34D399;}
.bn-item.cours-bn.active{color:#A78BFA;}
.bn-item i{font-size:17px;}
.bn-item span{font-size:9px;font-weight:600;}
.bn-fab{width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#0A7EA4,#16A34A);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;cursor:pointer;box-shadow:0 4px 16px rgba(10,126,164,.4);transition:transform .15s;border:none;}
.bn-fab:hover{transform:scale(1.07);}

/* ── MAIN ── */
.main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh;transition:margin-left .25s cubic-bezier(.4,0,.2,1);}

/* ── TOPBAR ── */
.topbar{height:var(--topbar-h);background:var(--surface);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 16px;gap:10px;position:sticky;top:0;z-index:50;transition:background .3s,border-color .3s;}
.hamburger{display:none;width:36px;height:36px;border-radius:9px;align-items:center;justify-content:center;border:none;background:transparent;color:var(--text-sub);font-size:16px;cursor:pointer;transition:background .15s;flex-shrink:0;}
.hamburger:hover{background:var(--surface-2);}
.topbar-brand{display:none;align-items:center;gap:8px;font-size:14px;font-weight:700;color:var(--text);}
.topbar-brand .tb-mark{width:28px;height:28px;border-radius:7px;background:linear-gradient(135deg,#0A7EA4,#16A34A);display:flex;align-items:center;justify-content:center;}
.topbar-brand .tb-mark i{font-size:12px;color:#fff;}
.topbar-brand span{color:#16A34A;}
.topbar-breadcrumb{display:flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:var(--text);}
.topbar-breadcrumb .sep{color:var(--text-hint);font-weight:300;}
.topbar-breadcrumb .cur{color:var(--primary);}
.search-bar{margin:0 auto;display:flex;align-items:center;gap:8px;background:var(--surface-2);border:1.5px solid var(--border);border-radius:24px;padding:6px 16px;width:300px;transition:all .2s;}
.search-bar:focus-within{border-color:var(--primary);box-shadow:0 0 0 3px var(--primary-glow);width:360px;}
.search-bar i{color:var(--text-hint);font-size:12px;}
.search-bar input{border:none;background:transparent;outline:none;font-family:inherit;font-size:13px;color:var(--text);width:100%;}
.search-bar input::placeholder{color:var(--text-hint);}
.topbar-right{display:flex;align-items:center;gap:6px;}
.tb-icon-btn{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--text-sub);font-size:13px;transition:all .15s;border:none;background:transparent;position:relative;flex-shrink:0;}
.tb-icon-btn:hover{background:var(--surface-2);color:var(--primary);}
.tb-icon-btn .ndot{width:7px;height:7px;border-radius:50%;background:var(--danger);border:2px solid var(--surface);position:absolute;top:4px;right:4px;}
.theme-toggle{width:46px;height:26px;border-radius:13px;background:var(--border-2);cursor:pointer;position:relative;transition:background .3s;border:none;flex-shrink:0;}
[data-theme="dark"] .theme-toggle{background:var(--primary);}
.theme-toggle::before{content:'';position:absolute;width:20px;height:20px;border-radius:50%;background:#fff;top:3px;left:3px;transition:transform .3s cubic-bezier(.4,0,.2,1);box-shadow:0 2px 5px rgba(0,0,0,.2);}
[data-theme="dark"] .theme-toggle::before{transform:translateX(20px);}
.btn-new{display:flex;align-items:center;gap:6px;background:linear-gradient(135deg,#0A7EA4,#16A34A);color:#fff;border:none;border-radius:8px;padding:7px 14px;font-family:inherit;font-size:12px;font-weight:600;cursor:pointer;transition:opacity .15s,transform .15s;box-shadow:0 3px 10px rgba(10,126,164,.25);white-space:nowrap;}
.btn-new:hover{opacity:.9;transform:translateY(-1px);}

/* ── CONTENT ── */
.content{padding:20px 24px;flex:1;}
.card{background:var(--surface);border-radius:var(--r-lg);border:1px solid var(--border);box-shadow:var(--shadow-sm);transition:background .3s,border-color .3s;}
.sec-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
.sec-title{font-size:14px;font-weight:700;color:var(--text);display:flex;align-items:center;gap:8px;}
.sec-link{font-size:12px;color:var(--primary);font-weight:500;}
.sec-link:hover{opacity:.7;}
.badge{font-size:10px;font-weight:600;padding:2px 9px;border-radius:100px;white-space:nowrap;}
.badge-green{background:var(--accent-light);color:var(--accent);}
.badge-blue{background:var(--primary-light);color:var(--primary);}
.badge-warn{background:var(--warn-light);color:var(--warn);}
.badge-danger{background:var(--danger-light);color:var(--danger);}
.badge-gray{background:var(--surface-2);color:var(--text-hint);border:1px solid var(--border);}
.badge-purple{background:var(--purple-light);color:var(--purple);}
.btn{display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:8px;border:none;font-family:inherit;font-size:13px;font-weight:600;cursor:pointer;transition:all .15s;}
.btn-primary{background:linear-gradient(135deg,#0A7EA4,#16A34A);color:#fff;box-shadow:0 3px 10px rgba(10,126,164,.2);}
.btn-primary:hover{opacity:.9;}
.btn-purple{background:linear-gradient(135deg,#7C3AED,#A855F7);color:#fff;box-shadow:0 3px 10px rgba(124,58,237,.2);}
.btn-purple:hover{opacity:.9;}
.btn-secondary{background:var(--surface-2);color:var(--text-sub);border:1px solid var(--border);}
.btn-secondary:hover{border-color:var(--primary);color:var(--primary);}
.btn-danger{background:var(--danger);color:#fff;}
.btn-danger:hover{opacity:.85;}
.btn-sm{padding:5px 12px;font-size:12px;}
.form-group{margin-bottom:16px;}
.form-label{display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:5px;}
.form-control{width:100%;padding:9px 12px;border:1.5px solid var(--border);border-radius:8px;background:var(--surface);color:var(--text);font-family:inherit;font-size:13px;outline:none;transition:border-color .15s,box-shadow .15s;}
.form-control:focus{border-color:var(--primary);box-shadow:0 0 0 3px var(--primary-glow);}
.form-control::placeholder{color:var(--text-hint);}
select.form-control{cursor:pointer;}
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;}
th{font-size:11px;font-weight:600;color:var(--text-sub);text-transform:uppercase;letter-spacing:.6px;padding:10px 14px;border-bottom:1px solid var(--border);text-align:left;white-space:nowrap;}
td{padding:12px 14px;border-bottom:1px solid var(--border);font-size:13px;color:var(--text);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:var(--surface-2);}
.alert{padding:12px 16px;border-radius:9px;font-size:13px;display:flex;align-items:center;gap:10px;margin-bottom:16px;}
.alert-success{background:var(--accent-light);color:var(--accent);border:1px solid rgba(22,163,74,.2);}
.alert-danger{background:var(--danger-light);color:var(--danger);border:1px solid rgba(220,38,38,.2);}
.alert-info{background:var(--primary-light);color:var(--primary);border:1px solid rgba(10,126,164,.2);}
::-webkit-scrollbar{width:4px;height:4px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:10px;}

/* ROLE COLORS for avatars */
.av-admin{background:linear-gradient(135deg,#DC2626,#F97316);}
.av-directeur{background:linear-gradient(135deg,#D97706,#EAB308);}
.av-professeur{background:linear-gradient(135deg,#0A7EA4,#0891B2);}
.av-etudiant{background:linear-gradient(135deg,#16A34A,#22C55E);}

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  .sidebar{transform:translateX(-100%);width:var(--sidebar-full) !important;}
  .sidebar.open{transform:translateX(0);}
  .sidebar:hover{width:var(--sidebar-full) !important;}
  .sidebar.open .nav-label,.sidebar.open .sb-section,.sidebar.open .nav-badge,.sidebar.open .sb-logo-label,.sidebar.open .user-info,.sidebar.open .role-chip{opacity:1 !important;}
  .hamburger{display:flex;}
  .topbar-breadcrumb{display:none;}
  .topbar-brand{display:flex;}
  .search-bar{width:200px;}
  .search-bar:focus-within{width:240px;}
  .main{margin-left:0;}
}
@media(max-width:640px){
  .sidebar{display:none;}
  .sidebar.open{display:flex;width:var(--sidebar-full) !important;transform:translateX(0);}
  .bottom-nav{display:flex;}
  .main{margin-left:0;padding-bottom:70px;}
  .content{padding:12px 14px;}
  .search-bar{display:none;}
  .btn-new{display:none;}
  .topbar{padding:0 12px;gap:8px;}
  .topbar-brand{display:flex;}
}
</style>
@yield('styles')
</head>
<body>
<div class="sidebar-overlay" id="overlay" onclick="closeSidebar()"></div>

@php
  $user = Auth::user();
  $roleClass = 'av-'.($user->role ?? 'etudiant');
  $upcomingCount = \App\Models\Meeting::where('statut','A venir')->count();
  $pendingCount  = \App\Models\Task::where('statut','En cours')->count();
  $coursCount    = \App\Models\Cours::where('statut','A venir')->count();
@endphp

<aside class="sidebar" id="sidebar">
  <div class="sb-logo">
    <div class="sb-logo-mark"><i class="fa-solid fa-calendar-check"></i></div>
    <div class="sb-logo-label">Smart<span>Meeting</span></div>
  </div>

  {{-- SECTION RÉUNIONS : admin, directeur, professeur --}}
  @if($user->canAccessReunions())
  <div class="sb-section">Réunions</div>
  <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <div class="nav-icon"><i class="fa-solid fa-house"></i></div>
    <span class="nav-label">Tableau de bord</span>
  </a>
  <a href="{{ route('meetings.index') }}" class="nav-item {{ request()->routeIs('meetings.*') && !request()->routeIs('meetings.room') ? 'active' : '' }}">
    <div class="nav-icon"><i class="fa-solid fa-calendar-days"></i></div>
    <span class="nav-label">Réunions</span>
    @if($upcomingCount > 0)<span class="nav-badge">{{ $upcomingCount }}</span>@endif
  </a>
  <a href="{{ route('calendrier.index') }}" class="nav-item {{ request()->routeIs('calendrier.*') ? 'active' : '' }}">
    <div class="nav-icon"><i class="fa-solid fa-calendar-week"></i></div>
    <span class="nav-label">Calendrier</span>
  </a>
  @endif

  {{-- SECTION COURS : professeur, etudiant, directeur --}}
  @if($user->canAccessCours())
  <div class="sb-section">Cours à distance</div>
  <a href="{{ route('cours.index') }}" class="nav-item {{ request()->routeIs('cours.*') && !request()->routeIs('cours.room') ? 'cours-active' : '' }}">
    <div class="nav-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
    <span class="nav-label">Cours à distance</span>
    @if($coursCount > 0)<span class="nav-badge purple">{{ $coursCount }}</span>@endif
  </a>
  <a href="{{ route('ressources.index') }}" class="nav-item {{ request()->routeIs('ressources.*') ? 'cours-active' : '' }}">
    <div class="nav-icon"><i class="fa-solid fa-folder-open"></i></div>
    <span class="nav-label">Ressources</span>
  </a>
  @if($user->canCreateCours())
  <a href="{{ route('cours.create') }}" class="nav-item {{ request()->routeIs('cours.create') ? 'cours-active' : '' }}">
    <div class="nav-icon"><i class="fa-solid fa-circle-plus"></i></div>
    <span class="nav-label">Créer un cours</span>
  </a>
  @endif
  @endif

  {{-- SECTION SUIVI : admin, directeur --}}
  @if($user->canAccessReunions())
  <div class="sb-section">Suivi</div>
  <a href="{{ route('tasks.index') }}" class="nav-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
    <div class="nav-icon"><i class="fa-solid fa-list-check"></i></div>
    <span class="nav-label">Tâches</span>
    @if($pendingCount > 0)<span class="nav-badge warn">{{ $pendingCount }}</span>@endif
  </a>
  <a href="{{ route('report.index') }}" class="nav-item {{ request()->routeIs('report.*') ? 'active' : '' }}">
    <div class="nav-icon"><i class="fa-solid fa-file-lines"></i></div>
    <span class="nav-label">Comptes rendus</span>
  </a>
  @if(in_array($user->role,['admin','directeur']))
  <a href="{{ route('stats.index') }}" class="nav-item {{ request()->routeIs('stats.*') ? 'active' : '' }}">
    <div class="nav-icon"><i class="fa-solid fa-chart-line"></i></div>
    <span class="nav-label">Statistiques</span>
  </a>
  <a href="{{ route('participants.index') }}" class="nav-item {{ request()->routeIs('participants.*') ? 'active' : '' }}">
    <div class="nav-icon"><i class="fa-solid fa-users"></i></div>
    <span class="nav-label">Utilisateurs</span>
  </a>
  @endif
  @endif

  <div class="sb-bottom">
    <div class="user-btn">
      <div class="user-av {{ $roleClass }}">{{ strtoupper(substr($user->name,0,2)) }}</div>
      <div class="user-info">
        <div class="user-name">{{ $user->name }}</div>
        <div style="display:flex;align-items:center;gap:5px;margin-top:2px;">
          @php
            $roleColors = ['admin'=>'role-admin','directeur'=>'role-directeur','professeur'=>'role-professeur','etudiant'=>'role-etudiant'];
            $roleIcons  = ['admin'=>'fa-shield-halved','directeur'=>'fa-briefcase','professeur'=>'fa-chalkboard-user','etudiant'=>'fa-graduation-cap'];
          @endphp
          <span class="role-chip {{ $roleColors[$user->role] ?? 'role-etudiant' }}">
            <i class="fa-solid {{ $roleIcons[$user->role] ?? 'fa-user' }}"></i>
            {{ ucfirst($user->role) }}
          </span>
        </div>
      </div>
    </div>
    <form method="POST" action="{{ route('logout') }}" style="margin-top:4px;">
      @csrf
      <button type="submit" class="nav-item" style="width:calc(100% - 12px);border:none;background:none;text-align:left;color:rgba(255,255,255,.4);">
        <div class="nav-icon"><i class="fa-solid fa-right-from-bracket"></i></div>
        <span class="nav-label">Déconnexion</span>
      </button>
    </form>
  </div>
</aside>

<div class="main">
  <header class="topbar">
    <button class="hamburger" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
    <div class="topbar-brand">
      <div class="tb-mark"><i class="fa-solid fa-calendar-check"></i></div>
      Smart<span>Meeting</span>
    </div>
    <div class="topbar-breadcrumb">
      <span>SmartMeeting</span>
      <span class="sep">/</span>
      <span class="cur">@yield('title','Dashboard')</span>
    </div>
    {{-- ── BARRE DE RECHERCHE ── --}}
    <div class="search-bar" id="searchBar" style="position:relative;">
      <i class="fa-solid fa-magnifying-glass" id="searchIcon"></i>
      <input type="text" id="searchInput" placeholder="Rechercher..." autocomplete="off"
             oninput="onSearch(this.value)" onkeydown="searchKeydown(event)"
             onfocus="if(document.getElementById('searchInput').value.length>=2) showResults()"/>
      <i class="fa-solid fa-xmark" id="searchClear" style="display:none;cursor:pointer;color:var(--text-hint);font-size:11px;" onclick="clearSearch()"></i>
      <div id="searchDropdown" style="display:none;position:absolute;top:calc(100% + 8px);left:0;right:0;background:var(--surface);border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 32px rgba(0,0,0,.15);z-index:999;overflow:hidden;min-width:360px;">
        <div id="searchLoader" style="display:none;padding:20px;text-align:center;color:var(--text-hint);font-size:12px;"><i class="fa-solid fa-spinner fa-spin" style="margin-right:6px;"></i> Recherche…</div>
        <div id="searchResults"></div>
        <div id="searchEmpty" style="display:none;padding:28px 20px;text-align:center;color:var(--text-hint);"><i class="fa-solid fa-magnifying-glass" style="font-size:26px;display:block;margin-bottom:8px;opacity:.2;"></i><p style="font-size:12px;">Aucun résultat trouvé</p></div>
      </div>
    </div>
    <div class="topbar-right">
      {{-- ── NOTIFICATIONS ── --}}
      @php
        use App\Models\Meeting; use App\Models\Task; use Carbon\Carbon;
        $authUser = Auth::user();
        $notifs = collect();
        if($authUser->canAccessReunions()){
          $reunionsAujourdhui = Meeting::whereHas('participants',fn($p)=>$p->where('user_id',$authUser->id))->whereDate('date_reunion',Carbon::today())->where('statut','A venir')->get();
          foreach($reunionsAujourdhui as $r){ $notifs->push(['icon'=>'fa-calendar-check','color'=>'#0A7EA4','titre'=>'Réunion aujourd\'hui','texte'=>$r->titre.' à '.Carbon::parse($r->heure_debut)->format('H:i'),'time'=>'Aujourd\'hui']); }
          $reunionsUrgentes = Meeting::whereHas('participants',fn($p)=>$p->where('user_id',$authUser->id))->where('priorite','Urgent')->where('statut','A venir')->whereDate('date_reunion','>=',Carbon::today())->whereDate('date_reunion','<=',Carbon::today()->addDays(3))->get();
          foreach($reunionsUrgentes as $r){ $notifs->push(['icon'=>'fa-circle-exclamation','color'=>'#DC2626','titre'=>'Réunion urgente','texte'=>$r->titre.' — '.Carbon::parse($r->date_reunion)->translatedFormat('d M'),'time'=>Carbon::parse($r->date_reunion)->diffForHumans()]); }
        }
        $tachesRetard = Task::where('statut','En retard')->where(fn($q)=>$q->where('responsable',$authUser->name)->orWhereNull('responsable'))->take(3)->get();
        foreach($tachesRetard as $t){ $notifs->push(['icon'=>'fa-triangle-exclamation','color'=>'#D97706','titre'=>'Tâche en retard','texte'=>$t->titre,'time'=>$t->deadline ? Carbon::parse($t->deadline)->diffForHumans() : '']); }
        if($authUser->canAccessCours()){
          $coursAujourdhui = \App\Models\Cours::where(function($q) use($authUser){ if($authUser->isProfesseur()) $q->where('professeur_id',$authUser->id); else $q->whereHas('participants',fn($p)=>$p->where('user_id',$authUser->id)); })->whereDate('date_cours',Carbon::today())->where('statut','A venir')->get();
          foreach($coursAujourdhui as $c){ $notifs->push(['icon'=>'fa-chalkboard-user','color'=>'#7C3AED','titre'=>'Cours aujourd\'hui','texte'=>$c->titre.' à '.Carbon::parse($c->heure_debut)->format('H:i'),'time'=>'Aujourd\'hui']); }
        }
        $notifCount = $notifs->count();
      @endphp
      <div style="position:relative;" id="notifWrapper">
        <button class="tb-icon-btn" onclick="toggleNotif()" id="notifBtn">
          <i class="fa-solid fa-bell"></i>
          @if($notifCount > 0)<div class="ndot"></div>@endif
        </button>
        <div id="notifDropdown" style="display:none;position:absolute;top:calc(100% + 10px);right:0;width:320px;background:var(--surface);border:1px solid var(--border);border-radius:14px;box-shadow:0 8px 32px rgba(0,0,0,.15);z-index:999;overflow:hidden;">
          <div style="padding:14px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
            <div style="font-size:13px;font-weight:700;color:var(--text);"><i class="fa-solid fa-bell" style="color:var(--primary);margin-right:6px;"></i>Notifications @if($notifCount > 0)<span style="background:var(--danger);color:#fff;font-size:10px;font-weight:700;padding:1px 7px;border-radius:100px;margin-left:5px;">{{ $notifCount }}</span>@endif</div>
            @if($notifCount > 0)<span style="font-size:11px;color:var(--text-hint);">Aujourd'hui</span>@endif
          </div>
          <div style="max-height:340px;overflow-y:auto;">
            @if($notifCount === 0)
              <div style="text-align:center;padding:36px 20px;color:var(--text-hint);">
                <i class="fa-solid fa-bell-slash" style="font-size:32px;display:block;margin-bottom:10px;opacity:.2;"></i>
                <p style="font-size:12px;">Aucune notification pour le moment</p>
              </div>
            @else
              @foreach($notifs as $n)
              <div style="display:flex;align-items:flex-start;gap:11px;padding:12px 16px;border-bottom:1px solid var(--border);transition:background .15s;cursor:default;" onmouseover="this.style.background='var(--surface-2)'" onmouseout="this.style.background='transparent'">
                <div style="width:36px;height:36px;border-radius:9px;background:{{ $n['color'] }}18;color:{{ $n['color'] }};display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">
                  <i class="fa-solid {{ $n['icon'] }}"></i>
                </div>
                <div style="flex:1;min-width:0;">
                  <div style="font-size:12px;font-weight:700;color:var(--text);">{{ $n['titre'] }}</div>
                  <div style="font-size:11px;color:var(--text-sub);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $n['texte'] }}</div>
                  @if($n['time'])<div style="font-size:10px;color:var(--text-hint);margin-top:3px;">{{ $n['time'] }}</div>@endif
                </div>
              </div>
              @endforeach
            @endif
          </div>
          <div style="padding:10px 16px;text-align:center;border-top:1px solid var(--border);">
            <a href="{{ route('dashboard') }}" style="font-size:12px;color:var(--primary);font-weight:600;">Voir le tableau de bord</a>
          </div>
        </div>
      </div>
      <button class="theme-toggle" onclick="toggleTheme()" title="Thème"></button>
      @if($user->canCreateReunions())
        <a href="{{ route('meetings.create') }}" class="btn-new"><i class="fa-solid fa-plus"></i> Nouvelle réunion</a>
      @elseif($user->canCreateCours())
        <a href="{{ route('cours.create') }}" class="btn-new" style="background:linear-gradient(135deg,#7C3AED,#A855F7);"><i class="fa-solid fa-plus"></i> Nouveau cours</a>
      @endif
    </div>
  </header>

  <div class="content">
    @if(session('success'))
      <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
    @endif
    @yield('content')
  </div>
</div>

<nav class="bottom-nav">
  <div class="bn-inner">
    @if($user->canAccessReunions())
    <a href="{{ route('dashboard') }}" class="bn-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <i class="fa-solid fa-house"></i><span>Accueil</span>
    </a>
    <a href="{{ route('meetings.index') }}" class="bn-item {{ request()->routeIs('meetings.*') ? 'active' : '' }}">
      <i class="fa-solid fa-calendar-days"></i><span>Réunions</span>
    </a>
    @endif
    @if($user->canCreateReunions())
    <a href="{{ route('meetings.create') }}"><button class="bn-fab"><i class="fa-solid fa-plus"></i></button></a>
    @elseif($user->canCreateCours())
    <a href="{{ route('cours.create') }}"><button class="bn-fab" style="background:linear-gradient(135deg,#7C3AED,#A855F7);"><i class="fa-solid fa-plus"></i></button></a>
    @endif
    @if($user->canAccessCours())
    <a href="{{ route('cours.index') }}" class="bn-item cours-bn {{ request()->routeIs('cours.*') ? 'active' : '' }}">
      <i class="fa-solid fa-chalkboard-user"></i><span>Cours</span>
    </a>
    @endif
    <a href="{{ route('calendrier.index') }}" class="bn-item {{ request()->routeIs('calendrier.*') ? 'active' : '' }}">
      <i class="fa-solid fa-calendar-week"></i><span>Agenda</span>
    </a>
  </div>
</nav>

<script>
const html = document.documentElement;
const saved = localStorage.getItem('sm-theme') || 'light';
html.setAttribute('data-theme', saved);
function toggleNotif(){
  const dd = document.getElementById('notifDropdown');
  const isOpen = dd.style.display === 'block';
  dd.style.display = isOpen ? 'none' : 'block';
}
document.addEventListener('click', function(e){
  const wrapper = document.getElementById('notifWrapper');
  if(wrapper && !wrapper.contains(e.target)){
    document.getElementById('notifDropdown').style.display = 'none';
  }
});
// ── SEARCH ──
let searchTimer = null;
let searchIndex = -1;

function onSearch(val) {
  document.getElementById('searchClear').style.display = val.length ? 'block' : 'none';
  clearTimeout(searchTimer);
  if (val.length < 2) { hideResults(); return; }
  document.getElementById('searchLoader').style.display = 'block';
  document.getElementById('searchResults').innerHTML = '';
  document.getElementById('searchEmpty').style.display = 'none';
  showResults();
  searchTimer = setTimeout(() => doSearch(val), 300);
}

function doSearch(q) {
  fetch(`/search?q=${encodeURIComponent(q)}`, {
    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
  })
  .then(r => r.json())
  .then(data => {
    document.getElementById('searchLoader').style.display = 'none';
    const container = document.getElementById('searchResults');
    container.innerHTML = '';
    searchIndex = -1;
    if (!data.results || data.results.length === 0) {
      document.getElementById('searchEmpty').style.display = 'block';
      return;
    }
    document.getElementById('searchEmpty').style.display = 'none';
    // Group by type
    const groups = {};
    data.results.forEach(r => { if(!groups[r.type]) groups[r.type] = []; groups[r.type].push(r); });
    Object.entries(groups).forEach(([type, items]) => {
      const label = { reunion:'Réunions', cours:'Cours', tache:'Tâches', user:'Utilisateurs' }[type] || type;
      const header = document.createElement('div');
      header.style = 'padding:8px 14px 4px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text-hint);';
      header.textContent = label;
      container.appendChild(header);
      items.forEach(item => {
        const el = document.createElement('a');
        el.href = item.url;
        el.className = 'search-result-item';
        el.style = 'display:flex;align-items:center;gap:11px;padding:9px 14px;text-decoration:none;transition:background .12s;border-bottom:1px solid var(--border);';
        el.onmouseover = () => el.style.background = 'var(--surface-2)';
        el.onmouseout  = () => el.style.background = 'transparent';
        const statutColor = item.statut === 'Terminee' || item.statut === 'Termine' ? '#9CA3AF' : (item.statut === 'En cours' ? '#16A34A' : item.color);
        el.innerHTML = `
          <div style="width:34px;height:34px;border-radius:9px;background:${item.color}18;color:${item.color};display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;">
            <i class="fa-solid ${item.icon}"></i>
          </div>
          <div style="flex:1;min-width:0;">
            <div style="font-size:12px;font-weight:700;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${item.titre}</div>
            <div style="font-size:11px;color:var(--text-hint);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${item.sub}</div>
          </div>
          ${item.statut ? `<span style="font-size:9px;font-weight:700;padding:2px 8px;border-radius:100px;background:${statutColor}18;color:${statutColor};white-space:nowrap;flex-shrink:0;">${item.statut}</span>` : ''}
        `;
        container.appendChild(el);
      });
    });
  })
  .catch(() => { document.getElementById('searchLoader').style.display = 'none'; });
}

function showResults() {
  document.getElementById('searchDropdown').style.display = 'block';
}
function hideResults() {
  document.getElementById('searchDropdown').style.display = 'none';
  document.getElementById('searchLoader').style.display = 'none';
  document.getElementById('searchEmpty').style.display = 'none';
}
function clearSearch() {
  document.getElementById('searchInput').value = '';
  document.getElementById('searchClear').style.display = 'none';
  hideResults();
  document.getElementById('searchResults').innerHTML = '';
  document.getElementById('searchInput').focus();
}
function searchKeydown(e) {
  if (e.key === 'Escape') { clearSearch(); return; }
  const items = document.querySelectorAll('.search-result-item');
  if (!items.length) return;
  if (e.key === 'ArrowDown') { e.preventDefault(); searchIndex = Math.min(searchIndex+1, items.length-1); items.forEach((el,i) => el.style.background = i===searchIndex ? 'var(--surface-2)' : 'transparent'); }
  if (e.key === 'ArrowUp')   { e.preventDefault(); searchIndex = Math.max(searchIndex-1, 0); items.forEach((el,i) => el.style.background = i===searchIndex ? 'var(--surface-2)' : 'transparent'); }
  if (e.key === 'Enter' && searchIndex >= 0) { items[searchIndex].click(); }
}
document.addEventListener('click', function(e) {
  if (!document.getElementById('searchBar').contains(e.target)) hideResults();
});

function toggleTheme(){
  const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
  html.setAttribute('data-theme', next);
  localStorage.setItem('sm-theme', next);
}
function toggleSidebar(){
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('overlay').classList.toggle('show');
}
function closeSidebar(){
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('overlay').classList.remove('show');
}
setTimeout(()=>{ document.querySelectorAll('.alert').forEach(a=>a.style.display='none'); }, 4000);
</script>
@yield('scripts')
</body>
</html>
