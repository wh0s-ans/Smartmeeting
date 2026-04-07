@extends('layouts.app')
@section('title','Utilisateurs')
@section('content')
@php
$roleColors = ['admin'=>['bg'=>'var(--danger-light)','color'=>'var(--danger)','icon'=>'fa-shield-halved'],'directeur'=>['bg'=>'var(--warn-light)','color'=>'var(--warn)','icon'=>'fa-briefcase'],'professeur'=>['bg'=>'var(--primary-light)','color'=>'var(--primary)','icon'=>'fa-chalkboard-user'],'etudiant'=>['bg'=>'var(--accent-light)','color'=>'var(--accent)','icon'=>'fa-graduation-cap']];
$avColors = ['admin'=>'av-admin','directeur'=>'av-directeur','professeur'=>'av-professeur','etudiant'=>'av-etudiant'];
@endphp
<div style="font-size:20px;font-weight:800;color:var(--text);margin-bottom:20px;">👥 <span style="color:var(--primary);">Utilisateurs</span></div>

{{-- Stats by role --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px;">
  @foreach(['admin','directeur','professeur','etudiant'] as $role)
  @php $rc = $roleColors[$role]; @endphp
  <div class="card" style="padding:14px;display:flex;align-items:center;gap:12px;">
    <div style="width:38px;height:38px;border-radius:9px;background:{{ $rc['bg'] }};color:{{ $rc['color'] }};display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">
      <i class="fa-solid {{ $rc['icon'] }}"></i>
    </div>
    <div>
      <div style="font-size:20px;font-weight:800;color:var(--text);">{{ $users->where('role',$role)->count() }}</div>
      <div style="font-size:11px;color:var(--text-sub);text-transform:capitalize;">{{ $role === 'admin' ? 'Administrateur(s)' : ucfirst($role).'(s)' }}</div>
    </div>
  </div>
  @endforeach
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:14px;">
  @foreach($users as $user)
  @php $rc = $roleColors[$user->role] ?? $roleColors['etudiant']; @endphp
  <div class="card" style="padding:18px;text-align:center;transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
    <div style="width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:700;color:#fff;margin:0 auto 12px;" class="{{ $avColors[$user->role] ?? 'av-etudiant' }}">
      {{ strtoupper(substr($user->name,0,2)) }}
    </div>
    <div style="font-size:14px;font-weight:600;color:var(--text);">{{ $user->name }}</div>
    <div style="font-size:12px;color:var(--text-hint);margin-top:2px;">{{ $user->email }}</div>
    <div style="margin-top:10px;">
      <span style="padding:3px 12px;border-radius:100px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;background:{{ $rc['bg'] }};color:{{ $rc['color'] }};">
        <i class="fa-solid {{ $rc['icon'] }}"></i> {{ ucfirst($user->role) }}
      </span>
    </div>
    <div style="margin-top:12px;display:flex;gap:8px;justify-content:center;font-size:11px;color:var(--text-sub);">
      @if(in_array($user->role,['admin','directeur','professeur']))
      <span><i class="fa-solid fa-calendar-days" style="color:var(--primary);"></i> {{ $user->participants->count() }} réunion(s)</span>
      @endif
      @if(in_array($user->role,['professeur']))
      <span><i class="fa-solid fa-chalkboard-user" style="color:var(--purple);"></i> {{ $user->coursCreated->count() }} cours</span>
      @endif
      @if(in_array($user->role,['etudiant']))
      <span><i class="fa-solid fa-graduation-cap" style="color:var(--accent);"></i> {{ $user->coursInscrits->count() }} cours</span>
      @endif
    </div>
  </div>
  @endforeach
</div>
@endsection
