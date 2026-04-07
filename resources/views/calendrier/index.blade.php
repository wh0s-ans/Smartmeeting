@extends('layouts.app')
@section('title','Calendrier')
@section('styles')
<style>
:root{--cal-cell-h:100px;}
.cal-wrap{background:var(--surface);border-radius:var(--r-xl);border:1px solid var(--border);overflow:hidden;box-shadow:var(--shadow-md);}

/* HEADER */
.cal-header{display:flex;align-items:center;gap:12px;padding:16px 20px;border-bottom:1px solid var(--border);flex-wrap:wrap;gap:10px;}
.cal-title{font-size:18px;font-weight:800;color:var(--text);min-width:180px;}
.cal-title span{color:var(--primary);}
.cal-nav-group{display:flex;align-items:center;gap:6px;}
.cal-nav-btn{width:32px;height:32px;border-radius:8px;border:1.5px solid var(--border);background:var(--surface-2);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:12px;color:var(--text-sub);transition:all .15s;}
.cal-nav-btn:hover{border-color:var(--primary);color:var(--primary);}
.today-btn{padding:6px 14px;border-radius:8px;border:1.5px solid var(--primary);background:var(--primary-light);color:var(--primary);font-family:inherit;font-size:12px;font-weight:600;cursor:pointer;transition:all .15s;}
.today-btn:hover{background:var(--primary);color:#fff;}
.view-tabs{display:flex;background:var(--surface-2);border-radius:9px;padding:3px;border:1px solid var(--border);gap:2px;margin-left:auto;}
.view-tab{padding:5px 14px;border-radius:7px;font-size:12px;font-weight:500;color:var(--text-sub);cursor:pointer;transition:all .15s;border:none;background:transparent;font-family:inherit;}
.view-tab.active{background:var(--surface);color:var(--text);font-weight:600;box-shadow:var(--shadow-sm);}
.legend{display:flex;align-items:center;gap:14px;margin-left:10px;}
.legend-item{display:flex;align-items:center;gap:5px;font-size:11px;color:var(--text-sub);}
.legend-dot{width:8px;height:8px;border-radius:50%;}

/* GRID VIEW */
.dow-row{display:grid;grid-template-columns:repeat(7,1fr);border-bottom:1px solid var(--border);}
.dow-cell{padding:8px 10px;font-size:11px;font-weight:700;color:var(--text-hint);text-transform:uppercase;letter-spacing:.6px;text-align:center;}

.month-grid{display:grid;grid-template-columns:repeat(7,1fr);}
.day-cell{min-height:var(--cal-cell-h);border-right:1px solid var(--border);border-bottom:1px solid var(--border);padding:6px;position:relative;transition:background .15s;overflow:hidden;}
.day-cell:nth-child(7n){border-right:none;}
.day-cell:hover{background:var(--surface-2);}
.day-cell.other-month{background:var(--surface-2);opacity:.6;}
.day-cell.today{background:var(--primary-light);}
[data-theme="dark"] .day-cell.today{background:rgba(10,126,164,.08);}
.day-num{width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:var(--text-sub);margin-bottom:3px;}
.day-cell.today .day-num{background:linear-gradient(135deg,#0A7EA4,#16A34A);color:#fff;font-weight:700;}

.event{padding:3px 7px;border-radius:5px;font-size:10px;font-weight:600;margin-bottom:2px;cursor:pointer;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;transition:opacity .15s;display:flex;align-items:center;gap:4px;text-decoration:none;}
.event:hover{opacity:.85;}
.event-reunion{background:rgba(10,126,164,.2);color:var(--primary);border-left:3px solid var(--primary);}
.event-cours{background:rgba(124,58,237,.2);color:var(--purple);border-left:3px solid var(--purple);}
.event-urgent{background:rgba(220,38,38,.15);color:var(--danger);border-left:3px solid var(--danger);}
.event-today{background:rgba(22,163,74,.15);color:var(--accent);border-left:3px solid var(--accent);}
.event-done{background:var(--surface-3);color:var(--text-hint);border-left:3px solid var(--border-2);}
.more-events{font-size:10px;color:var(--text-hint);font-weight:500;padding:2px 6px;cursor:pointer;}
.more-events:hover{color:var(--primary);}

/* WEEK VIEW */
.week-view{overflow-x:auto;}
.week-grid{display:grid;grid-template-columns:52px repeat(7,1fr);min-width:700px;}
.time-col{border-right:1px solid var(--border);}
.time-slot{height:60px;padding:4px 8px;font-size:10px;color:var(--text-hint);border-bottom:1px solid var(--border);display:flex;align-items:flex-start;}
.week-day-col{border-right:1px solid var(--border);position:relative;}
.week-day-col:last-child{border-right:none;}
.week-day-head{padding:8px 6px;border-bottom:1px solid var(--border);text-align:center;position:sticky;top:0;background:var(--surface);z-index:5;}
.wdh-dow{font-size:10px;font-weight:600;color:var(--text-hint);text-transform:uppercase;}
.wdh-num{font-size:18px;font-weight:700;color:var(--text-sub);line-height:1.2;}
.wdh-today .wdh-num{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#0A7EA4,#16A34A);color:#fff;font-size:16px;display:flex;align-items:center;justify-content:center;margin:0 auto;}
.week-slot{height:60px;border-bottom:1px solid var(--border);position:relative;}
.week-slot.current-time{background:rgba(10,126,164,.04);}
.week-event{position:absolute;left:2px;right:2px;border-radius:5px;padding:3px 6px;font-size:10px;font-weight:600;cursor:pointer;overflow:hidden;transition:opacity .15s;text-decoration:none;z-index:2;}
.week-event:hover{opacity:.85;z-index:3;}
.we-reunion{background:rgba(10,126,164,.25);color:var(--primary);border:1px solid rgba(10,126,164,.3);}
.we-cours{background:rgba(124,58,237,.25);color:var(--purple);border:1px solid rgba(124,58,237,.3);}

/* LIST VIEW */
.list-section{margin-bottom:20px;}
.list-date-head{font-size:12px;font-weight:700;color:var(--text-hint);text-transform:uppercase;letter-spacing:.6px;padding:10px 16px;background:var(--surface-2);border-bottom:1px solid var(--border);border-top:1px solid var(--border);}
.list-item{display:flex;align-items:center;gap:14px;padding:12px 16px;border-bottom:1px solid var(--border);cursor:pointer;transition:background .15s;text-decoration:none;}
.list-item:hover{background:var(--surface-2);}
.list-item:last-child{border-bottom:none;}
.list-time-col{width:52px;text-align:right;flex-shrink:0;}
.list-time{font-size:12px;font-weight:700;color:var(--text);}
.list-dur{font-size:10px;color:var(--text-hint);}
.list-bar{width:3px;height:36px;border-radius:3px;flex-shrink:0;}
.list-body{flex:1;min-width:0;}
.list-title{font-size:13px;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.list-sub{font-size:11px;color:var(--text-hint);margin-top:2px;display:flex;align-items:center;gap:8px;}
.list-sub span{display:flex;align-items:center;gap:3px;}
.list-status{flex-shrink:0;}

/* EMPTY */
.cal-empty{text-align:center;padding:48px 20px;color:var(--text-hint);}
.cal-empty i{font-size:40px;display:block;margin-bottom:12px;color:var(--border-2);}

@media(max-width:768px){--cal-cell-h:70px;.event{display:none;}.day-cell{padding:4px;}.legend{display:none;}.view-tabs .view-tab:not(.active){display:none;}.cal-title{font-size:15px;}}
@media(max-width:480px){.dow-cell{font-size:9px;letter-spacing:0;}.day-num{font-size:11px;width:22px;height:22px;}}
</style>
@endsection
@section('content')

@php
  $eventsJson = $events->map(fn($e) => [
    'id'       => $e['id'],
    'title'    => $e['title'],
    'date'     => $e['date'],
    'time'     => substr($e['time'], 0, 5),
    'duree'    => $e['duree'],
    'type'     => $e['type'],
    'statut'   => $e['statut'],
    'lieu'     => $e['lieu'],
    'priorite' => $e['priorite'],
    'url'      => $e['url'],
  ])->values()->toJson();
  $today = now()->toDateString();
  $user = Auth::user();
@endphp

<div x-data="calendar({{ $eventsJson }})" x-init="init()">

  <div class="cal-wrap">
    <!-- HEADER -->
    <div class="cal-header">
      <div class="cal-title">📅 <span x-text="headerTitle"></span></div>
      <div class="cal-nav-group">
        <button class="cal-nav-btn" @click="prev()"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="today-btn" @click="goToday()">Aujourd'hui</button>
        <button class="cal-nav-btn" @click="next()"><i class="fa-solid fa-chevron-right"></i></button>
      </div>
      <div class="view-tabs">
        <button class="view-tab" :class="{active:view==='month'}" @click="view='month'">Mois</button>
        <button class="view-tab" :class="{active:view==='week'}" @click="view='week'">Semaine</button>
        <button class="view-tab" :class="{active:view==='list'}" @click="view='list'">Liste</button>
      </div>
      <div class="legend">
        @if($user->canAccessReunions())
        <div class="legend-item"><div class="legend-dot" style="background:var(--primary);"></div> Réunions</div>
        @endif
        @if($user->canAccessCours())
        <div class="legend-item"><div class="legend-dot" style="background:var(--purple);"></div> Cours</div>
        @endif
      </div>
    </div>

    <!-- MONTH VIEW -->
    <div x-show="view==='month'" x-transition>
      <div class="dow-row">
        <template x-for="d in ['Lun','Mar','Mer','Jeu','Ven','Sam','Dim']" :key="d">
          <div class="dow-cell" x-text="d"></div>
        </template>
      </div>
      <div class="month-grid">
        <template x-for="cell in monthCells" :key="cell.key">
          <div class="day-cell"
            :class="{'other-month':!cell.inMonth,'today':cell.date==='{{ $today }}'}"
            @click="dayClick(cell)">
            <div class="day-num" x-text="cell.day"></div>
            <template x-for="(ev,i) in cell.events.slice(0,3)" :key="ev.id">
              <a :href="ev.url" class="event"
                :class="getEventClass(ev)"
                @click.stop>
                <span x-text="ev.time+' '+ev.title"></span>
              </a>
            </template>
            <div class="more-events"
              x-show="cell.events.length > 3"
              @click.stop="dayClick(cell)"
              x-text="'+ '+(cell.events.length-3)+' de plus'">
            </div>
          </div>
        </template>
      </div>
    </div>

    <!-- WEEK VIEW -->
    <div x-show="view==='week'" x-transition>
      <div class="week-view">
        <div class="week-grid">
          <!-- Time column -->
          <div class="time-col">
            <div class="week-day-head" style="border-bottom:1px solid var(--border);height:62px;"></div>
            <template x-for="h in hours" :key="h">
              <div class="time-slot" x-text="String(h).padStart(2,'0')+':00'"></div>
            </template>
          </div>
          <!-- Day columns -->
          <template x-for="day in weekDays" :key="day.date">
            <div class="week-day-col">
              <div class="week-day-head" :class="{'wdh-today':day.date==='{{ $today }}'}">
                <div class="wdh-dow" x-text="day.dow"></div>
                <div class="wdh-num" x-text="day.num"></div>
              </div>
              <template x-for="h in hours" :key="h">
                <div class="week-slot" :class="{'current-time':isCurrentHour(day.date,h)}">
                  <template x-for="ev in getEventsForSlot(day.date,h)" :key="ev.id">
                    <a :href="ev.url" class="week-event"
                      :class="ev.type==='cours'?'we-cours':'we-reunion'"
                      :style="'height:'+getEventHeight(ev)+'px;top:'+getEventTop(ev)+'px;'"
                      @click.stop>
                      <div x-text="ev.time+' '+ev.title"></div>
                    </a>
                  </template>
                </div>
              </template>
            </div>
          </template>
        </div>
      </div>
    </div>

    <!-- LIST VIEW -->
    <div x-show="view==='list'" x-transition>
      <template x-if="listGroups.length === 0">
        <div class="cal-empty">
          <i class="fa-solid fa-calendar-xmark"></i>
          <p>Aucun événement à afficher</p>
        </div>
      </template>
      <template x-for="group in listGroups" :key="group.date">
        <div class="list-section">
          <div class="list-date-head" x-text="group.label"></div>
          <template x-for="ev in group.events" :key="ev.id">
            <a :href="ev.url" class="list-item">
              <div class="list-time-col">
                <div class="list-time" x-text="ev.time"></div>
                <div class="list-dur" x-text="ev.duree+'min'"></div>
              </div>
              <div class="list-bar" :style="'background:'+(ev.type==='cours'?'var(--purple)':'var(--primary)')"></div>
              <div class="list-body">
                <div class="list-title" x-text="ev.title"></div>
                <div class="list-sub">
                  <span><i :class="ev.type==='cours'?'fa-solid fa-graduation-cap':'fa-solid fa-calendar-days'"></i>
                    <span x-text="ev.type==='cours'?'Cours à distance':'Réunion'"></span>
                  </span>
                  <span x-show="ev.lieu"><i class="fa-solid fa-location-dot"></i> <span x-text="ev.lieu"></span></span>
                </div>
              </div>
              <div class="list-status">
                <span class="badge"
                  :class="ev.statut==='Terminee'||ev.statut==='Termine'?'badge-gray':(ev.type==='cours'?'badge-purple':'badge-blue')"
                  x-text="ev.statut==='Terminee'||ev.statut==='Termine'?'Terminé':(ev.statut==='En cours'?'En cours':'À venir')">
                </span>
              </div>
            </a>
          </template>
        </div>
      </template>
    </div>
  </div>

  <!-- DAY POPUP -->
  <div x-show="dayPopup" x-transition style="position:fixed;inset:0;z-index:500;display:flex;align-items:center;justify-content:center;" @click.self="dayPopup=null">
    <div style="background:var(--surface);border-radius:var(--r-xl);border:1px solid var(--border);padding:20px;max-width:400px;width:90%;box-shadow:var(--shadow-lg);max-height:80vh;overflow-y:auto;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
        <div style="font-size:14px;font-weight:700;color:var(--text);" x-text="dayPopup?.label"></div>
        <button @click="dayPopup=null" style="background:none;border:none;color:var(--text-hint);cursor:pointer;font-size:16px;"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <template x-if="dayPopup?.events?.length === 0">
        <div style="text-align:center;padding:20px;color:var(--text-hint);font-size:13px;">Aucun événement ce jour</div>
      </template>
      <template x-for="ev in dayPopup?.events" :key="ev.id">
        <a :href="ev.url" style="display:flex;align-items:center;gap:12px;padding:10px;border-radius:9px;border:1px solid var(--border);margin-bottom:7px;text-decoration:none;transition:background .15s;" onmouseover="this.style.background='var(--surface-2)'" onmouseout="this.style.background=''">
          <div style="width:3px;height:36px;border-radius:3px;" :style="'background:'+(ev.type==='cours'?'var(--purple)':'var(--primary)')"></div>
          <div>
            <div style="font-size:13px;font-weight:600;color:var(--text);" x-text="ev.title"></div>
            <div style="font-size:11px;color:var(--text-hint);" x-text="ev.time+' · '+ev.duree+'min · '+(ev.lieu||'')"></div>
          </div>
          <span class="badge" :class="ev.type==='cours'?'badge-purple':'badge-blue'" style="margin-left:auto;" x-text="ev.type==='cours'?'Cours':'Réunion'"></span>
        </a>
      </template>
    </div>
  </div>

</div>
@endsection
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.0/cdn.min.js" defer></script>
<script>
function calendar(events) {
  return {
    events, view:'month', current:new Date(), dayPopup:null,
    hours:[7,8,9,10,11,12,13,14,15,16,17,18,19,20],
    frMonths:['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'],
    frDows:['Dim','Lun','Mar','Mer','Jeu','Ven','Sam'],
    frDowsFull:['dimanche','lundi','mardi','mercredi','jeudi','vendredi','samedi'],

    init(){},
    get headerTitle(){
      const m = this.frMonths[this.current.getMonth()];
      const y = this.current.getFullYear();
      if(this.view==='month') return m+' '+y;
      if(this.view==='week'){
        const w = this.weekDays;
        return w[0]?.date.slice(8)+' – '+w[6]?.date.slice(8)+' '+m+' '+y;
      }
      return m+' '+y;
    },
    prev(){
      const d = new Date(this.current);
      if(this.view==='month'){d.setMonth(d.getMonth()-1);}
      else if(this.view==='week'){d.setDate(d.getDate()-7);}
      else {d.setMonth(d.getMonth()-1);}
      this.current=d;
    },
    next(){
      const d = new Date(this.current);
      if(this.view==='month'){d.setMonth(d.getMonth()+1);}
      else if(this.view==='week'){d.setDate(d.getDate()+7);}
      else {d.setMonth(d.getMonth()+1);}
      this.current=d;
    },
    goToday(){ this.current = new Date(); },
    fmt(d){ return d.toISOString().slice(0,10); },
    getEventsForDate(date){ return this.events.filter(e=>e.date===date); },
    getEventClass(ev){
      if(ev.statut==='Terminee'||ev.statut==='Termine') return 'event event-done';
      if(ev.date==='{{ $today }}') return 'event event-today';
      if(ev.type==='cours') return 'event event-cours';
      if(ev.priorite==='Urgent') return 'event event-urgent';
      return 'event event-reunion';
    },
    get monthCells(){
      const y=this.current.getFullYear(), m=this.current.getMonth();
      const first=new Date(y,m,1), last=new Date(y,m+1,0);
      let cells=[];
      // Mon=1…Sun=7 ISO
      let dow=(first.getDay()||7)-1;
      for(let i=dow-1;i>=0;i--){
        const d=new Date(y,m,-i);
        cells.push({key:'p'+i,day:d.getDate(),date:this.fmt(d),inMonth:false,events:[]});
      }
      for(let d=1;d<=last.getDate();d++){
        const date=this.fmt(new Date(y,m,d));
        cells.push({key:'c'+d,day:d,date,inMonth:true,events:this.getEventsForDate(date)});
      }
      const trailing=42-cells.length;
      for(let i=1;i<=trailing;i++){
        const d=new Date(y,m+1,i);
        cells.push({key:'n'+i,day:d.getDate(),date:this.fmt(d),inMonth:false,events:[]});
      }
      return cells;
    },
    get weekDays(){
      const d=new Date(this.current);
      const dow=(d.getDay()||7)-1;
      d.setDate(d.getDate()-dow);
      const days=[];
      for(let i=0;i<7;i++){
        const dd=new Date(d);
        dd.setDate(d.getDate()+i);
        days.push({date:this.fmt(dd),dow:['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'][i],num:dd.getDate()});
      }
      return days;
    },
    get listGroups(){
      const sorted=[...this.events].sort((a,b)=>a.date<b.date?-1:a.date>b.date?1:a.time<b.time?-1:1);
      const map={};
      sorted.forEach(ev=>{
        if(!map[ev.date]) map[ev.date]=[];
        map[ev.date].push(ev);
      });
      return Object.keys(map).sort().map(date=>{
        const d=new Date(date+'T12:00:00');
        const isToday=date==='{{ $today }}';
        const label=isToday?'Aujourd\'hui — '+d.getDate()+' '+this.frMonths[d.getMonth()] :
          this.frDowsFull[d.getDay()]+' '+d.getDate()+' '+this.frMonths[d.getMonth()]+' '+d.getFullYear();
        return {date,label,events:map[date]};
      });
    },
    getEventsForSlot(date,hour){
      return this.events.filter(ev=>{
        if(ev.date!==date) return false;
        const h=parseInt(ev.time.split(':')[0]);
        return h===hour;
      });
    },
    getEventHeight(ev){ return Math.max(20, (ev.duree/60)*60-4); },
    getEventTop(ev){ const m=parseInt((ev.time||'0:0').split(':')[1]||0); return (m/60)*60; },
    isCurrentHour(date,h){
      const now=new Date();
      return date==='{{ $today }}' && now.getHours()===h;
    },
    dayClick(cell){
      const d=new Date(cell.date+'T12:00:00');
      const label=d.getDate()+' '+this.frMonths[d.getMonth()]+' '+d.getFullYear();
      this.dayPopup={label,events:cell.events};
    }
  }
}
</script>
@endsection
