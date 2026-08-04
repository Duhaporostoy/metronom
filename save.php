<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>Метроном — DH641</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent;user-select:none;-webkit-user-select:none}
:root{
  --bg:#0a0a0a;--s1:#111;--s2:#161616;--bd:#1e1e1e;
  --tx:#f0f0f0;--mu:#444;
  --gold:#FBBF24;--or:#EA580C;--orm:#C2410C;
}
html,body{height:100%;overflow:hidden;background:var(--bg);color:var(--tx);
  font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;touch-action:manipulation}
body{display:flex;flex-direction:column}

/* HEADER */
header{height:52px;padding:0 1rem;flex-shrink:0;border-bottom:1px solid var(--bd);
  display:flex;justify-content:space-between;align-items:center}
.logo{font-size:.68rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:var(--tx);text-decoration:none}
.hdr-r{display:flex;gap:.4rem;align-items:center}
.hbtn{background:none;border:1px solid var(--bd);color:var(--mu);cursor:pointer;
  padding:.3rem .5rem;font-size:.58rem;letter-spacing:.12em;text-transform:uppercase;
  font-family:inherit;transition:all .18s}
.hbtn:hover{color:var(--tx);border-color:#2d2d2d}
.hbtn.on{color:var(--gold);border-color:var(--gold)}

/* MODE BAR */
.mode-bar{height:40px;flex-shrink:0;border-bottom:1px solid var(--bd);
  display:flex;align-items:center;justify-content:center}
.mode-pill{position:relative;display:flex;background:var(--s1);border:1px solid var(--bd);
  width:210px;height:26px;overflow:hidden}
.mode-thumb{position:absolute;top:0;left:0;width:50%;height:100%;background:var(--or);
  transition:transform .22s cubic-bezier(.4,0,.2,1);pointer-events:none}
.mode-thumb.r{transform:translateX(100%)}
.mlbl{flex:1;display:flex;align-items:center;justify-content:center;
  font-size:.55rem;letter-spacing:.18em;text-transform:uppercase;
  cursor:pointer;z-index:1;transition:color .22s;color:var(--mu);border:none;background:none;font-family:inherit}
.mlbl.a{color:#fff}

/* APP */
.app{display:flex;flex:1;overflow:hidden;position:relative}

/* PANEL */
.panel{width:256px;min-width:256px;flex-shrink:0;border-right:1px solid var(--bd);
  display:flex;flex-direction:column;background:var(--bg);
  transition:width .28s cubic-bezier(.4,0,.2,1),min-width .28s,opacity .28s;overflow:hidden}
.panel.col{width:0;min-width:0;border-right:none;opacity:0}
.backdrop{display:none;position:absolute;inset:0;background:rgba(0,0,0,.65);z-index:40;
  opacity:0;transition:opacity .28s;pointer-events:none}
.backdrop.show{opacity:1;pointer-events:all}
@media(max-width:620px){
  .panel{position:absolute;top:0;left:0;height:100%;z-index:50;
    width:275px;min-width:275px;transform:translateX(-100%);
    transition:transform .28s cubic-bezier(.4,0,.2,1);opacity:1}
  .panel.open{transform:translateX(0)}
  .panel.col{width:275px;min-width:275px;opacity:1;border-right:1px solid var(--bd)}
  .backdrop{display:block}
}

.ph{padding:.65rem .85rem;border-bottom:1px solid var(--bd);
  display:flex;justify-content:space-between;align-items:center;flex-shrink:0}
.pt{font-size:.56rem;letter-spacing:.22em;text-transform:uppercase;color:var(--mu)}
.pa{display:flex;gap:.35rem}
.psm{background:none;border:1px solid var(--bd);color:var(--mu);cursor:pointer;
  padding:.18rem .38rem;font-size:.56rem;letter-spacing:.1em;text-transform:uppercase;
  font-family:inherit;transition:all .14s;white-space:nowrap}
.psm:hover{color:var(--tx);border-color:#2a2a2a}

.psrch{padding:.45rem .85rem;border-bottom:1px solid var(--bd);flex-shrink:0}
.psrch input{width:100%;background:var(--s1);border:1px solid var(--bd);color:var(--tx);
  font-size:.6rem;letter-spacing:.07em;padding:.32rem .48rem;font-family:inherit;outline:none}
.psrch input::placeholder{color:var(--mu)}
.psrch input:focus{border-color:#262626}

.slist{flex:1;overflow-y:auto;padding:.35rem 0}
.slist::-webkit-scrollbar{width:2px}
.slist::-webkit-scrollbar-thumb{background:#1e1e1e}

/* song row */
.sr{padding:.5rem .85rem;cursor:pointer;transition:background .1s;position:relative;
  border-left:2px solid transparent;display:flex;align-items:center;gap:.55rem}
.sr:hover{background:var(--s1)}
.sr.cur{background:var(--s1);border-left-color:var(--or)}
.sr-grab{display:flex;flex-direction:column;gap:3px;padding:3px;cursor:grab;color:#282828;flex-shrink:0}
.sr-grab span{display:block;width:10px;height:1px;background:currentColor}
.sr:hover .sr-grab{color:var(--mu)}
.sr.dragging-src{opacity:.35}
.sr.drop-before{box-shadow:0 -2px 0 var(--or)}
.sr-info{flex:1;min-width:0}
.srn{font-size:.66rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;
  color:var(--tx);margin-bottom:.12rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.srm{font-size:.52rem;letter-spacing:.12em;text-transform:uppercase;color:var(--mu)}
.sr-btns{display:flex;opacity:0;transition:opacity .12s;flex-shrink:0}
.sr:hover .sr-btns{opacity:1}
.srbtn{background:none;border:none;color:var(--mu);cursor:pointer;padding:.15rem .28rem;
  font-size:.58rem;letter-spacing:.07em;text-transform:uppercase;font-family:inherit;transition:color .1s}
.srbtn:hover{color:var(--tx)}
.srbtn.del:hover{color:#ef4444}

.sp-row{padding:.3rem .85rem;font-size:.5rem;letter-spacing:.18em;text-transform:uppercase;
  color:#333;display:flex;align-items:center;gap:.4rem;cursor:grab;border-left:2px solid transparent}
.sp-row:hover{color:#555;background:var(--s1)}
.sp-row.drop-before{box-shadow:0 -2px 0 var(--or)}
.sp-del{background:none;border:1px solid #2a2a2a;color:#444;cursor:pointer;
  margin-left:auto;padding:.12rem .35rem;font-size:.65rem;line-height:1;
  transition:all .12s;flex-shrink:0;opacity:0}
.sp-row:hover .sp-del{opacity:1}
.sp-del:hover{color:#ef4444;border-color:#ef4444}

.pfoot{padding:.55rem .85rem;border-top:1px solid var(--bd);flex-shrink:0}
.pfoot button{width:100%;background:none;border:1px solid var(--bd);color:var(--mu);
  cursor:pointer;padding:.32rem;font-size:.56rem;letter-spacing:.12em;text-transform:uppercase;
  font-family:inherit;transition:all .14s}
.pfoot button:hover{color:var(--tx);border-color:#262626}

/* MAIN */
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;min-width:0}

/* ── METRO VIEW ── */
.mv{flex:1;display:flex;flex-direction:column;overflow:hidden}
.bwrap{flex:1;display:flex;align-items:flex-end;justify-content:center;
  padding:1.5rem 1.5rem 1rem;gap:4px;position:relative;min-height:80px}
.bbar{flex:1;max-width:50px;min-width:12px;border-radius:2px;cursor:pointer;
  transition:height .06s ease-out,background .06s,box-shadow .06s;border:1px solid var(--bd)}
.bbar.l0{background:transparent;border-color:#141414;opacity:.35}
.bbar.l1{background:#181818;border-color:#1f1f1f}
.bbar.l2{background:#222;border-color:#272727}
.bbar.l3{background:#2a2a2a;border-color:#2f2f2f}
.bbar.lit{background:linear-gradient(to top,var(--or),var(--gold));border-color:transparent;
  box-shadow:0 0 14px rgba(234,88,12,.35)}
.csl{position:absolute;top:.7rem;left:50%;transform:translateX(-50%);
  font-size:.5rem;letter-spacing:.28em;text-transform:uppercase;color:#252525;white-space:nowrap;pointer-events:none}

/* CONTROLS */
.ctrls{border-top:1px solid var(--bd);padding:.9rem 1.4rem;flex-shrink:0;
  display:grid;grid-template-columns:1fr auto auto 1fr;gap:.7rem;align-items:center}
.bcol{display:flex;flex-direction:column;align-items:center;gap:.38rem}
.brow{display:flex;align-items:baseline;gap:.35rem}
.bnum{font-size:3rem;font-weight:700;letter-spacing:-.03em;line-height:1;color:var(--tx)}
.bunit{font-size:.5rem;letter-spacing:.28em;text-transform:uppercase;color:var(--mu)}
.badj{display:flex;align-items:center;gap:.55rem}
.ab{background:none;border:1px solid var(--bd);color:var(--mu);cursor:pointer;
  width:26px;height:26px;font-size:.95rem;display:flex;align-items:center;justify-content:center;
  transition:all .1s;font-family:inherit}
.ab:hover{color:var(--tx);border-color:#272727}
input[type=range]{-webkit-appearance:none;appearance:none;background:transparent;cursor:pointer;width:100%}
input[type=range]::-webkit-slider-runnable-track{height:2px;background:var(--bd)}
input[type=range].bsl::-webkit-slider-runnable-track{
  background:linear-gradient(to right,var(--or) 0%,var(--or) var(--p,45%),var(--bd) var(--p,45%),var(--bd) 100%)}
input[type=range]::-webkit-slider-thumb{-webkit-appearance:none;width:12px;height:12px;
  border-radius:50%;background:var(--gold);margin-top:-5px;cursor:pointer}
input[type=range]::-moz-range-track{height:2px;background:var(--bd)}
input[type=range]::-moz-range-thumb{width:12px;height:12px;border-radius:50%;background:var(--gold);border:none}
.tw{font-size:.5rem;letter-spacing:.2em;text-transform:uppercase;color:var(--mu)}

.pbtn{width:60px;height:60px;border-radius:50%;background:var(--or);border:none;color:#fff;
  cursor:pointer;display:flex;align-items:center;justify-content:center;
  transition:background .12s,transform .07s;flex-shrink:0}
.pbtn:hover{background:var(--orm)}
.pbtn:active{transform:scale(.92)}
.nbtn{width:60px;height:60px;border-radius:50%;background:none;border:1px solid var(--bd);color:var(--mu);
  cursor:pointer;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1px;
  transition:all .12s;flex-shrink:0}
.nbtn:hover{color:var(--gold);border-color:var(--gold)}
.nbtn:active{transform:scale(.92)}
.nbtn .ni{font-size:.95rem;line-height:1}
.nbtn .nt{font-size:.4rem;letter-spacing:.18em;text-transform:uppercase}

.rcol{display:flex;flex-direction:column;gap:.55rem}
.crow{display:flex;align-items:center;gap:.45rem}
.clbl{font-size:.5rem;letter-spacing:.18em;text-transform:uppercase;color:var(--mu);white-space:nowrap;min-width:44px}
.bb{background:none;border:1px solid var(--bd);color:var(--mu);cursor:pointer;
  width:20px;height:20px;font-size:.8rem;display:flex;align-items:center;justify-content:center;transition:all .1s}
.bb:hover{color:var(--tx);border-color:#272727}
.bv{font-size:.72rem;font-weight:700;color:var(--tx);min-width:14px;text-align:center}
.ssel{background:var(--s1);border:1px solid var(--bd);color:var(--tx);
  font-size:.56rem;letter-spacing:.07em;text-transform:uppercase;font-family:inherit;
  padding:.18rem .32rem;cursor:pointer;outline:none;flex:1}

/* QUICK STRIP */
.qs{border-top:1px solid var(--bd);padding:.35rem .85rem;
  display:flex;align-items:center;gap:.35rem;overflow-x:auto;flex-shrink:0;scrollbar-width:none}
.qs::-webkit-scrollbar{display:none}
.qc{flex-shrink:0;padding:.18rem .45rem;border:1px solid var(--bd);color:var(--mu);
  cursor:pointer;font-size:.48rem;letter-spacing:.1em;text-transform:uppercase;transition:all .1s;white-space:nowrap}
.qc:hover{color:var(--tx);border-color:#272727}
.qc.cur{color:var(--gold);border-color:var(--gold)}
.qc.sp{opacity:.22;cursor:default;border-style:dashed}

/* ── TRACK VIEW ── */
.tv{flex:1;display:flex;flex-direction:column;overflow:hidden}
.tvh{padding:.55rem 1rem;border-bottom:1px solid var(--bd);display:flex;align-items:center;gap:.7rem;flex-shrink:0}
.tvht{font-size:.52rem;letter-spacing:.2em;text-transform:uppercase;color:var(--mu)}
.tzoom{display:flex;gap:.3rem;margin-left:auto}
.zb{background:none;border:1px solid var(--bd);color:var(--mu);cursor:pointer;
  padding:.18rem .45rem;font-size:.58rem;font-family:inherit;transition:all .1s}
.zb:hover{color:var(--tx)}
.tcw{flex:1;overflow:auto;position:relative;cursor:default}
.tcw::-webkit-scrollbar{height:5px;width:5px}
.tcw::-webkit-scrollbar-track{background:var(--bg)}
.tcw::-webkit-scrollbar-thumb{background:#1e1e1e}
.tlane{position:relative;min-height:100%;padding:1.5rem 1.8rem;
  display:flex;align-items:center;gap:0;min-width:max-content}

/* Track blocks */
.tb{height:72px;min-width:90px;border:1px solid #272727;background:var(--s1);
  position:relative;cursor:pointer;display:flex;flex-direction:column;justify-content:center;
  padding:0 .65rem;flex-shrink:0;border-radius:2px;overflow:hidden;
  transition:border-color .12s,box-shadow .12s}
.tb::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;
  background:var(--or);opacity:.5;transition:opacity .12s}
.tb:hover{border-color:#333}
.tb:hover::before{opacity:.85}
.tb.active-tb{border-color:var(--or);box-shadow:0 0 0 1px rgba(234,88,12,.18)}
.tb.active-tb::before{opacity:1;background:var(--gold)}
/* drag states */
.tb.dg-ghost{opacity:.0;pointer-events:none}
.tb.dg-over-l{box-shadow:-3px 0 0 var(--gold),0 0 0 1px transparent}
.tb.dg-over-r{box-shadow:3px 0 0 var(--gold),0 0 0 1px transparent}

.tbn{font-size:.6rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;
  color:var(--tx);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.tbb{font-size:.48rem;letter-spacing:.14em;text-transform:uppercase;color:var(--mu);margin-top:2px}
.tbdots{display:flex;gap:3px;margin-top:5px;flex-wrap:wrap}
.dot{width:7px;height:7px;border-radius:1px;background:var(--bd);transition:background .06s}
.dot.d-active{background:var(--or)}
.dot.d-lit{background:var(--gold);box-shadow:0 0 4px rgba(251,191,36,.5)}
.tb-drag-handle{position:absolute;right:0;top:0;bottom:0;width:18px;cursor:grab;
  display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;color:#242424}
.tb-drag-handle:hover{color:#303030}
.tb-drag-handle span{display:block;width:7px;height:1px;background:currentColor}

/* Drag ghost (floating clone) */
#drag-ghost{position:fixed;pointer-events:none;z-index:999;opacity:.9;
  border:1px solid var(--gold);background:var(--s2);border-radius:2px;
  padding:0 .65rem;display:flex;flex-direction:column;justify-content:center;
  box-shadow:0 8px 32px rgba(0,0,0,.6);transition:none}

.tsp{width:36px;height:72px;flex-shrink:0;display:flex;align-items:center;justify-content:center;cursor:grab}
.tsp::after{content:'';display:block;width:1px;height:20px;background:#181818}
.tsp:hover::after{background:#252525}
.tsp.dg-over-l{box-shadow:-3px 0 0 var(--gold)}

.tadd{height:72px;width:36px;flex-shrink:0;display:flex;align-items:center;justify-content:center;
  color:#222;cursor:pointer;font-size:1.1rem;transition:color .1s;border:1px dashed #181818;
  border-radius:2px;margin-left:.5rem}
.tadd:hover{color:#2d2d2d;border-color:#222}

.tc-ctrls{border-top:1px solid var(--bd);padding:.75rem 1.4rem;flex-shrink:0;
  display:flex;align-items:center;justify-content:center;gap:.9rem}

/* MODAL */
.ov{position:fixed;inset:0;background:rgba(0,0,0,.78);z-index:100;
  display:flex;align-items:center;justify-content:center;padding:1rem}
.mod{background:var(--s1);border:1px solid var(--bd);width:100%;max-width:330px;padding:1.2rem}
.modttl{font-size:.62rem;letter-spacing:.2em;text-transform:uppercase;color:var(--tx);
  font-weight:700;margin-bottom:.9rem}
.fg{margin-bottom:.65rem}
.fl{display:block;font-size:.5rem;letter-spacing:.16em;text-transform:uppercase;color:var(--mu);margin-bottom:.28rem}
.fi{width:100%;background:var(--bg);border:1px solid var(--bd);color:var(--tx);
  font-size:.66rem;letter-spacing:.05em;padding:.38rem .48rem;font-family:inherit;outline:none}
.fi:focus{border-color:#252525}
.ma{display:flex;gap:.45rem;margin-top:.9rem}
.mok{flex:1;background:var(--or);border:none;color:#fff;padding:.42rem;
  font-size:.56rem;letter-spacing:.1em;text-transform:uppercase;font-family:inherit;cursor:pointer;transition:background .1s}
.mok:hover{background:var(--orm)}
.mno{flex:1;background:none;border:1px solid var(--bd);color:var(--mu);padding:.42rem;
  font-size:.56rem;letter-spacing:.1em;text-transform:uppercase;font-family:inherit;cursor:pointer}
.mno:hover{color:var(--tx)}

@media(max-width:500px){
  .ctrls{grid-template-columns:1fr auto auto;grid-template-rows:auto auto}
  .rcol{grid-column:1/-1}
  .bnum{font-size:2.4rem}
  .pbtn,.nbtn{width:52px;height:52px}
}
</style>
</head>
<body>

<header>
  <a href="/" class="logo">DH641 / Metro</a>
  <div class="hdr-r">
    <button class="hbtn" id="btn-tap">Tap</button>
    <button class="hbtn" id="btn-lib">Библиотека</button>
    <button class="hbtn on" id="btn-panel">☰</button>
  </div>
</header>

<div class="mode-bar">
  <div class="mode-pill">
    <div class="mode-thumb" id="mthumb"></div>
    <button class="mlbl a" id="ml-m">Метроном</button>
    <button class="mlbl" id="ml-t">Дорожка</button>
  </div>
</div>

<div class="app">
  <div class="backdrop" id="bd"></div>

  <!-- PANEL -->
  <div class="panel" id="panel">
    <div class="ph">
      <span class="pt">Сетлист</span>
      <div class="pa">
        <button class="psm" id="btn-sp">+ Пауза</button>
        <button class="psm" id="btn-add">+ Песня</button>
      </div>
    </div>
    <div class="psrch"><input type="text" id="srch" placeholder="Поиск..."></div>
    <div class="slist" id="slist"></div>
    <div class="pfoot"><button id="btn-add2">＋ Добавить песню</button></div>
  </div>

  <!-- MAIN -->
  <div class="main">

    <!-- METRO VIEW -->
    <div class="mv" id="mv">
      <div class="bwrap" id="bwrap">
        <span class="csl" id="csl"></span>
      </div>
      <div class="qs" id="qs"></div>
      <div class="ctrls">
        <div class="bcol">
          <div class="brow"><span class="bnum" id="bn">120</span><span class="bunit">BPM</span></div>
          <div class="badj">
            <button class="ab" id="bm">−</button>
            <input type="range" class="bsl" id="bsl" min="30" max="300" value="120" style="width:95px">
            <button class="ab" id="bp">+</button>
          </div>
          <span class="tw" id="tw">Moderato</span>
        </div>
        <button class="pbtn" id="pbtn"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></button>
        <button class="nbtn" id="nbtn"><span class="ni">↗</span><span class="nt">Далее</span></button>
        <div class="rcol">
          <div class="crow">
            <span class="clbl">Доли</span>
            <button class="bb" id="bts-m">−</button>
            <span class="bv" id="bts-v">4</span>
            <button class="bb" id="bts-p">+</button>
          </div>
          <div class="crow">
            <span class="clbl">Звук</span>
            <select class="ssel" id="snd">
              <option value="metronome">Метроном</option>
              <option value="click">Click</option>
              <option value="beep">Beep</option>
              <option value="drum">Drum</option>
              <option value="wood">Wood</option>
              <option value="bell">Bell</option>
            </select>
          </div>
          <div class="crow">
            <span class="clbl">Громкость</span>
            <input type="range" id="vol" min="0" max="1" step=".05" value=".7" style="flex:1">
          </div>
        </div>
      </div>
    </div>

    <!-- TRACK VIEW -->
    <div class="tv" id="tv" style="display:none">
      <div class="tvh">
        <span class="tvht">Дорожка — тяни блоки для переупорядочивания</span>
        <div class="tzoom">
          <button class="zb" id="zo">−</button>
          <button class="zb" id="zi">+</button>
        </div>
      </div>
      <div class="tcw" id="tcw"><div class="tlane" id="tlane"></div></div>
      <div class="tc-ctrls">
        <button class="pbtn" id="pbtn-t"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></button>
        <button class="nbtn" id="nbtn-t"><span class="ni">↗</span><span class="nt">Далее</span></button>
      </div>
    </div>
  </div>
</div>

<!-- floating drag ghost -->
<div id="drag-ghost" style="display:none;height:72px;width:140px"></div>

<!-- MODAL -->
<div class="ov" id="mod" style="display:none">
  <div class="mod">
    <div class="modttl" id="modttl">Новая песня</div>
    <div class="fg"><label class="fl">Название</label><input class="fi" type="text" id="mn" placeholder="Hosanna"></div>
    <div class="fg"><label class="fl">BPM</label><input class="fi" type="number" id="mb" min="30" max="300" value="120"></div>
    <div class="fg"><label class="fl">Доли в такте</label><input class="fi" type="number" id="mbd" min="1" max="12" value="4"></div>
    <div class="fg"><label class="fl">Звук</label>
      <select class="fi ssel" id="ms">
        <option value="metronome">Метроном</option><option value="click">Click</option>
        <option value="beep">Beep</option><option value="drum">Drum</option>
        <option value="wood">Wood</option><option value="bell">Bell</option>
      </select>
    </div>
    <div class="fg"><label class="fl">Громкость (0–1)</label><input class="fi" type="number" id="mv" min="0" max="1" step=".05" value=".7"></div>
    <div class="ma"><button class="mno" id="mno">Отмена</button><button class="mok" id="mok">Сохранить</button></div>
  </div>
</div>

<script>
/* ── SOUNDS ── */
const SND={
  metronome:{f:800,t:'sine'},click:{f:1000,t:'sine'},beep:{f:800,t:'square'},
  drum:{f:150,t:'triangle'},wood:{f:600,t:'sine'},bell:{f:1200,t:'sine'}
};
const TEMPO=[[30,'Grave'],[60,'Largo'],[76,'Adagio'],[108,'Andante'],[120,'Moderato'],[168,'Allegro'],[200,'Presto']];
function tname(b){let n='Grave';for(const[t,nm]of TEMPO)if(b>=t)n=nm;return n;}

/* ── STATE ── */
let songs=[];
let ci=0;           // current song index
let beats=[];       // beat pattern for current song
let playing=false;
let cb=0;           // current beat index
let tapTs=[];
let editId=null;
let mode='metro';
let zoom=1;

/* ── AUDIO ── */
// Single reliable approach for iOS:
// 1. HTMLAudioElement pool created on first user gesture (works on silent mode too)
// 2. Web Audio as bonus for desktop/Android
let actx = null;

// WAV generator
function makeWav(freq, vol, dur) {
  dur = dur || 0.1;
  const sr = 22050;
  const n = Math.floor(sr * dur);
  const buf = new ArrayBuffer(44 + n * 2);
  const dv = new DataView(buf);
  const ws = (o, s) => { for(let i=0;i<s.length;i++) dv.setUint8(o+i,s.charCodeAt(i)); };
  ws(0,'RIFF'); dv.setUint32(4,36+n*2,true);
  ws(8,'WAVE'); ws(12,'fmt ');
  dv.setUint32(16,16,true); dv.setUint16(20,1,true); dv.setUint16(22,1,true);
  dv.setUint32(24,sr,true); dv.setUint32(28,sr*2,true);
  dv.setUint16(32,2,true); dv.setUint16(34,16,true);
  ws(36,'data'); dv.setUint32(40,n*2,true);
  for(let i=0;i<n;i++){
    const t=i/sr;
    const env=t<0.004?t/0.004:Math.exp(-(t-0.004)*20);
    dv.setInt16(44+i*2,Math.max(-32767,Math.min(32767,Math.sin(2*Math.PI*freq*t)*env*vol*32767)),true);
  }
  return URL.createObjectURL(new Blob([buf],{type:'audio/wav'}));
}

// Pool of HTMLAudioElements — must be created inside user gesture on iOS
const POOL = 8;
const pool = [];
let pIdx = 0;
let poolReady = false;

function buildPool() {
  if (poolReady) return;
  poolReady = true;
  // Create each element and play silence to unlock it
  for (let i = 0; i < POOL; i++) {
    const a = new Audio(makeWav(440, 0.001, 0.05));
    a.play().catch(()=>{});
    pool.push(a);
  }
  // Also try Web Audio
  try {
    actx = new(window.AudioContext||window.webkitAudioContext)();
    actx.resume().catch(()=>{});
  } catch(e) {}
}

function unlockAudio() {
  buildPool();
  if (actx && actx.state === 'suspended') actx.resume().catch(()=>{});
}

// Pre-generate WAV URLs for common frequencies
const wavCache = {};
function getWav(freq, vol) {
  const k = Math.round(freq) + '_' + Math.round(vol * 10);
  if (!wavCache[k]) wavCache[k] = makeWav(freq, Math.min(1, vol), 0.1);
  return wavCache[k];
}

function tone(freq, type, vol) {
  if (!poolReady) return;
  // Try Web Audio first (better quality)
  if (actx && actx.state === 'running') {
    try {
      const o = actx.createOscillator(), g = actx.createGain();
      o.type = type; o.frequency.value = freq;
      g.gain.setValueAtTime(Math.max(0.001, vol), actx.currentTime);
      g.gain.exponentialRampToValueAtTime(0.001, actx.currentTime + 0.1);
      o.connect(g); g.connect(actx.destination);
      o.start(actx.currentTime);
      o.stop(actx.currentTime + 0.11);
      return;
    } catch(e) {}
  }
  // HTMLAudio fallback (iOS silent mode)
  try {
    const a = pool[pIdx % POOL]; pIdx++;
    a.pause(); a.currentTime = 0;
    a.src = getWav(freq, vol);
    a.volume = Math.min(1, vol);
    a.play().catch(()=>{});
  } catch(e) {}
}
function playBeat(lv){
  if(lv===0) return;
  const s=songs[ci];if(!s||s.type==='sp') return;
  const cfg=SND[s.sound]||SND.metronome;
  const vm=[0,.45,.72,1][lv]*(s.volume||.7);
  const fm=[0,.8,1,1.2][lv];
  tone(cfg.f*fm,cfg.t,vm);
}

/* ── METRONOME ── */
let ivl=null;
function startM(){
  stopM();
  const s=songs[ci];if(!s||s.type==='sp') return;
  cb=0;
  flashAll(cb);playBeat(beats[cb]||3);
  ivl=setInterval(()=>{
    cb=(cb+1)%beats.length;
    flashAll(cb);playBeat(beats[cb]||3);
  },60000/s.bpm);
}
function stopM(){clearInterval(ivl);ivl=null;cb=-1;}

/* ── FLASH (metro bars + track dots) ── */
function flashAll(i){
  // metro bars
  document.querySelectorAll('.bbar').forEach((b,j)=>{
    const lv=beats[j]??0;
    b.className='bbar';
    if(j===i) b.classList.add('lit');
    else if(lv===0) b.classList.add('l0');
    else if(lv===1) b.classList.add('l1');
    else if(lv===2) b.classList.add('l2');
    else b.classList.add('l3');
  });
  updateBH();
  // track dots — only for current active block
  const activeTb=document.querySelector('.tb.active-tb');
  if(activeTb){
    activeTb.querySelectorAll('.dot').forEach((d,j)=>{
      d.className='dot';
      if(j===i) d.classList.add('d-lit');
      else if(j<beats.length) d.classList.add('d-active');
    });
  }
}

/* ── LOAD SONG ── */
function loadSong(idx,wp){
  const s=songs[idx];if(!s) return;
  const keep=wp!==undefined?wp:playing;
  ci=idx;
  if(s.type==='sp'){
    stopM();playing=false;setPI(false);
    beats=[];rebuildBars();updateCtrl();renderList();renderQS();renderTrack();return;
  }
  const wasPlaying=playing;
  if(wasPlaying) stopM();
  beats=s.beats?[...s.beats]:Array(s.beatsPerBar||4).fill(3);
  updateCtrl();rebuildBars();renderList();renderQS();renderTrack();
  if(keep&&!wasPlaying){playing=true;setPI(true);startM();}
  else if(keep&&wasPlaying){startM();}
}

/* ── CONTROLS ── */
function updateCtrl(){
  const s=songs[ci];
  if(!s||s.type==='sp'){
    document.getElementById('bn').textContent='—';
    document.getElementById('tw').textContent='';
    document.getElementById('csl').textContent='';
    document.getElementById('bts-v').textContent='—';
    return;
  }
  document.getElementById('bn').textContent=s.bpm;
  const sl=document.getElementById('bsl');sl.value=s.bpm;
  sl.style.setProperty('--p',((s.bpm-30)/270*100)+'%');
  document.getElementById('tw').textContent=tname(s.bpm);
  document.getElementById('csl').textContent=s.bpm+' BPM — '+s.name;
  document.getElementById('bts-v').textContent=beats.length;
  document.getElementById('snd').value=s.sound||'metronome';
  document.getElementById('vol').value=s.volume||.7;
}

/* ── BEAT BARS ── */
function rebuildBars(){
  const w=document.getElementById('bwrap');
  w.querySelectorAll('.bbar').forEach(b=>b.remove());
  // append in correct order so visual position matches beats[] index
  const label=document.getElementById('csl');
  beats.forEach((_,i)=>{
    const d=document.createElement('div');d.className='bbar l3';
    d.addEventListener('click',()=>cycleBeat(i));
    w.insertBefore(d,label); // insert before label, maintaining order
  });
  renderBars();updateBH();
}
function renderBars(){
  document.querySelectorAll('.bbar').forEach((b,i)=>{
    const lv=beats[i]??0;b.className='bbar';
    if(lv===0) b.classList.add('l0');
    else if(lv===1) b.classList.add('l1');
    else if(lv===2) b.classList.add('l2');
    else b.classList.add('l3');
  });
}
function updateBH(){
  const w=document.getElementById('bwrap');
  const h=Math.max(60,w.clientHeight-28);
  w.querySelectorAll('.bbar').forEach((b,i)=>{
    const lv=beats[i]??0;
    const frac=[0,.22,.55,.88][lv]||0;
    const isLit=playing&&i===cb;
    let px=Math.round(h*frac);
    if(isLit) px=Math.min(h,px+26);
    if(lv===0) px=16;
    b.style.height=px+'px';
    if(isLit){b.className='bbar lit';b.style.height=px+'px';}
  });
}
function cycleBeat(i){
  beats[i]=(beats[i]+1)%4;
  const s=songs[ci];if(s&&s.type!=='sp'){s.beats=[...beats];save();}
  rebuildBars();updateBH();
}

/* ── SETLIST RENDER ── */
function renderList(){
  const q=document.getElementById('srch').value.toLowerCase();
  const sl=document.getElementById('slist');sl.innerHTML='';
  songs.forEach((s,i)=>{
    if(q&&(s.type==='sp'||!s.name.toLowerCase().includes(q))) return;
    const row=document.createElement('div');
    if(s.type==='sp'){
      row.className='sp-row';row.dataset.idx=i;
      row.innerHTML='<span style="opacity:.25">⋮⋮</span><span>— пауза —</span><button class="sp-del" title="Удалить паузу">×</button>';row.querySelector('.sp-del').addEventListener('click',ev=>{ev.stopPropagation();delSong(i);});
      setupListDrag(row,i);sl.appendChild(row);return;
    }
    row.className='sr'+(i===ci?' cur':'');row.dataset.idx=i;
    row.innerHTML=`
      <div class="sr-grab"><span></span><span></span><span></span></div>
      <div class="sr-info">
        <div class="srn">${s.name}</div>
        <div class="srm">${s.bpm} BPM · ${s.beatsPerBar||4}/4 · ${s.sound||'metro'}</div>
      </div>
      <div class="sr-btns">
        <button class="srbtn" data-e="${i}">ред.</button>
        <button class="srbtn del" data-d="${i}">×</button>
      </div>`;
    row.querySelector('[data-e]').addEventListener('click',ev=>{ev.stopPropagation();openEdit(i);});
    row.querySelector('[data-d]').addEventListener('click',ev=>{ev.stopPropagation();delSong(i);});
    row.addEventListener('click',ev=>{
      if(ev.target.closest('.srbtn')||ev.target.closest('.sr-grab')) return;
      loadSong(i,playing);
      if(window.innerWidth<=620) closePanel();
    });
    setupListDrag(row,i);sl.appendChild(row);
  });
}

/* ── LIST DRAG ── */
let lds=-1,ldo=-1;
function setupListDrag(row,idx){
  const handle=row.querySelector('.sr-grab')||row;
  function down(e){
    lds=idx;
    document.addEventListener('mousemove',lmove);document.addEventListener('mouseup',lup);
    document.addEventListener('touchmove',lmove,{passive:false});document.addEventListener('touchend',lup);
    row.classList.add('dragging-src');
  }
  function lmove(e){
    if(e.touches) e.preventDefault();
    const y=e.touches?e.touches[0].clientY:e.clientY;
    const el=document.elementFromPoint(60,y);
    const tr=el&&el.closest('[data-idx]');
    if(tr){
      const oi=parseInt(tr.dataset.idx);
      if(oi!==ldo){
        document.querySelectorAll('.drop-before').forEach(r=>r.classList.remove('drop-before'));
        ldo=oi;tr.classList.add('drop-before');
      }
    }
  }
  function lup(){
    row.classList.remove('dragging-src');
    document.querySelectorAll('.drop-before').forEach(r=>r.classList.remove('drop-before'));
    document.removeEventListener('mousemove',lmove);document.removeEventListener('mouseup',lup);
    document.removeEventListener('touchmove',lmove);document.removeEventListener('touchend',lup);
    if(ldo>=0&&ldo!==lds){
      const item=songs.splice(lds,1)[0];
      let t=lds<ldo?ldo-1:ldo;
      songs.splice(t,0,item);
      if(ci===lds) ci=t;
      else if(ci>lds&&ci<=t) ci--;
      else if(ci<lds&&ci>=t) ci++;
      save();renderList();renderQS();renderTrack();
    }
    lds=-1;ldo=-1;
  }
  handle.addEventListener('mousedown',down);
  handle.addEventListener('touchstart',down,{passive:true});
}

/* ── QUICK STRIP ── */
function renderQS(){
  const qs=document.getElementById('qs');qs.innerHTML='';
  songs.forEach((s,i)=>{
    const c=document.createElement('div');
    c.className='qc'+(i===ci?' cur':'')+(s.type==='sp'?' sp':'');
    c.textContent=s.type==='sp'?'·':(s.name.length>11?s.name.slice(0,11)+'…':s.name);
    if(s.type!=='sp') c.addEventListener('click',()=>loadSong(i,playing));
    qs.appendChild(c);
  });
}

/* ── TRACK VIEW ── */
function renderTrack(){
  const lane=document.getElementById('tlane');lane.innerHTML='';
  const bw=Math.round(120*zoom);
  songs.forEach((s,i)=>{
    if(s.type==='sp'){
      const el=document.createElement('div');el.className='tsp';el.dataset.tidx=i;
      setupTrackDrag(el,i);lane.appendChild(el);return;
    }
    const el=document.createElement('div');
    el.className='tb'+(i===ci?' active-tb':'');
    el.style.width=bw+'px';el.dataset.tidx=i;

    // dots: use song's own beats array for count, not current beats
    const songBeats=s.beats||Array(s.beatsPerBar||4).fill(3);
    const numDots=Math.min(songBeats.length,12);
    const dots=Array(numDots).fill(0).map((_,j)=>{
      // if this is the active song, color dots based on current beat position
      let cls='dot';
      if(i===ci){
        if(playing&&j===cb) cls='dot d-lit';
        else cls='dot d-active';
      }
      return `<div class="${cls}"></div>`;
    }).join('');

    el.innerHTML=`
      <div class="tbn">${s.name}</div>
      <div class="tbb">${s.bpm} BPM · ${s.beatsPerBar||4}/4</div>
      <div class="tbdots">${dots}</div>
      <div class="tb-drag-handle"><span></span><span></span><span></span></div>`;
    el.addEventListener('click',ev=>{
      if(ev.target.closest('.tb-drag-handle')) return;
      loadSong(i,playing);
    });
    setupTrackDrag(el,i);
    lane.appendChild(el);
  });
  const add=document.createElement('div');add.className='tadd';add.textContent='+';
  add.addEventListener('click',openAdd);lane.appendChild(add);
}

/* ── TRACK DRAG (ghost clone, "sticky" feel) ── */
let tds=-1,tdo=-1,tGhost=null;
function setupTrackDrag(el,idx){
  const handle=el.querySelector('.tb-drag-handle')||el;

  function start(e){
    if(e.touches&&e.touches.length>1) return;
    tds=idx;
    // build ghost
    const ghost=document.getElementById('drag-ghost');
    const s=songs[idx];
    ghost.style.display='flex';
    ghost.style.width=(el.offsetWidth||140)+'px';
    ghost.innerHTML=s.type==='sp'?'<span style="color:#333;font-size:.6rem;letter-spacing:.15em">— пауза —</span>':
      `<div class="tbn">${s.name}</div><div class="tbb">${s.bpm} BPM</div>`;
    tGhost=ghost;
    const cx=e.touches?e.touches[0].clientX:e.clientX;
    const cy=e.touches?e.touches[0].clientY:e.clientY;
    posGhost(cx,cy);
    el.classList.add('dg-ghost');
    document.addEventListener('mousemove',tmove);document.addEventListener('mouseup',tend);
    document.addEventListener('touchmove',tmove,{passive:false});document.addEventListener('touchend',tend);
  }
  function posGhost(x,y){
    if(!tGhost) return;
    tGhost.style.left=(x-tGhost.offsetWidth/2)+'px';
    tGhost.style.top=(y-tGhost.offsetHeight/2)+'px';
  }
  function tmove(e){
    if(e.touches) e.preventDefault();
    const x=e.touches?e.touches[0].clientX:e.clientX;
    const y=e.touches?e.touches[0].clientY:e.clientY;
    posGhost(x,y);
    const target=document.elementFromPoint(x,y);
    const tb=target&&target.closest('[data-tidx]');
    document.querySelectorAll('.dg-over-l,.dg-over-r').forEach(b=>{b.classList.remove('dg-over-l','dg-over-r');});
    if(tb){
      const oi=parseInt(tb.dataset.tidx);
      if(oi!==tds){
        tdo=oi;
        const rect=tb.getBoundingClientRect();
        if(x<rect.left+rect.width/2) tb.classList.add('dg-over-l');
        else tb.classList.add('dg-over-r');
      }
    } else tdo=-1;
  }
  function tend(){
    el.classList.remove('dg-ghost');
    if(tGhost){tGhost.style.display='none';tGhost=null;}
    document.querySelectorAll('.dg-over-l,.dg-over-r').forEach(b=>{b.classList.remove('dg-over-l','dg-over-r');});
    document.removeEventListener('mousemove',tmove);document.removeEventListener('mouseup',tend);
    document.removeEventListener('touchmove',tmove);document.removeEventListener('touchend',tend);
    if(tdo>=0&&tdo!==tds){
      const item=songs.splice(tds,1)[0];
      let t=tds<tdo?tdo-1:tdo;
      songs.splice(t,0,item);
      if(ci===tds) ci=t;
      else if(ci>tds&&ci<=t) ci--;
      else if(ci<tds&&ci>=t) ci++;
      save();renderList();renderQS();renderTrack();
    }
    tds=-1;tdo=-1;
  }
  handle.addEventListener('mousedown',start);
  handle.addEventListener('touchstart',start,{passive:true});
}

/* ── PERSIST ── */
const API='save.php';
let saveTimer=null;

function save(){
  // optimistic local cache
  localStorage.setItem('dh641-v2',JSON.stringify(songs));
  // debounce server save 600ms
  clearTimeout(saveTimer);
  saveTimer=setTimeout(()=>{
    fetch(API+'?action=save_setlist',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(songs)})
      .catch(()=>{});// silent fail, local cache is backup
  },600);
}

async function load(){
  // try server first
  try{
    const r=await fetch(API+'?action=get_setlist');
    if(r.ok){
      const data=await r.json();
      if(Array.isArray(data)&&data.length){songs=data;return;}
    }
  }catch(e){}
  // fallback to localStorage
  const d=localStorage.getItem('dh641-v2')||localStorage.getItem('dh641-set');
  if(d){try{songs=JSON.parse(d);}catch(e){songs=[];}}
  if(!songs.length) songs=[
    {id:'1',name:'Hosanna',bpm:128,beatsPerBar:4,sound:'metronome',volume:.7,beats:[3,1,2,1]},
    {id:'2',name:'Amazing Grace',bpm:72,beatsPerBar:3,sound:'bell',volume:.8,beats:[3,1,1]},
    {type:'sp',id:'s1'},
    {id:'3',name:'Way Maker',bpm:105,beatsPerBar:4,sound:'click',volume:.7,beats:[3,1,2,1]},
  ];
}

/* ── MODAL ── */
function openAdd(){
  editId=null;document.getElementById('modttl').textContent='Новая песня';
  document.getElementById('mn').value='';document.getElementById('mb').value=120;
  document.getElementById('mbd').value=4;document.getElementById('ms').value='metronome';
  document.getElementById('mv').value=.7;
  document.getElementById('mod').style.display='flex';
  setTimeout(()=>document.getElementById('mn').focus(),50);
}
function openEdit(idx){
  const s=songs[idx];editId=idx;
  document.getElementById('modttl').textContent='Изменить: '+s.name;
  document.getElementById('mn').value=s.name;document.getElementById('mb').value=s.bpm;
  document.getElementById('mbd').value=s.beatsPerBar||4;
  document.getElementById('ms').value=s.sound||'metronome';
  document.getElementById('mv').value=s.volume||.7;
  document.getElementById('mod').style.display='flex';
}
function closeModal(){document.getElementById('mod').style.display='none';}
function saveModal(){
  const name=document.getElementById('mn').value.trim();if(!name) return;
  const bpm=Math.max(30,Math.min(300,parseInt(document.getElementById('mb').value)||120));
  const bp=Math.max(1,Math.min(12,parseInt(document.getElementById('mbd').value)||4));
  const snd=document.getElementById('ms').value;
  const vol=Math.max(0,Math.min(1,parseFloat(document.getElementById('mv').value)||.7));
  if(editId!==null){
    const s=songs[editId];
    s.name=name;s.bpm=bpm;s.beatsPerBar=bp;s.sound=snd;s.volume=vol;
    if(!s.beats||s.beats.length!==bp){s.beats=Array(bp).fill(3);s.beats[0]=3;}
    if(editId===ci){beats=[...s.beats];rebuildBars();updateCtrl();if(playing){stopM();startM();}}
  } else {
    const b=Array(bp).fill(3);b[0]=3;
    songs.push({id:Date.now().toString(),name,bpm,beatsPerBar:bp,sound:snd,volume:vol,beats:b});
  }
  save();renderList();renderQS();renderTrack();closeModal();
}
function delSong(idx){
  songs.splice(idx,1);if(ci>=songs.length) ci=Math.max(0,songs.length-1);
  save();loadSong(ci,false);
}

/* ── PANEL ── */
function openPanel(){
  const p=document.getElementById('panel'),bd=document.getElementById('bd');
  if(window.innerWidth<=620){p.classList.add('open');bd.classList.add('show');}
  else p.classList.remove('col');
  document.getElementById('btn-panel').classList.add('on');
}
function closePanel(){
  const p=document.getElementById('panel'),bd=document.getElementById('bd');
  if(window.innerWidth<=620){p.classList.remove('open');bd.classList.remove('show');}
  else p.classList.add('col');
  document.getElementById('btn-panel').classList.remove('on');
}
function togglePanel(){
  const p=document.getElementById('panel');
  const isOpen=window.innerWidth<=620?p.classList.contains('open'):!p.classList.contains('col');
  isOpen?closePanel():openPanel();
}

/* ── MODE ── */
function setMode(m){
  mode=m;
  const th=document.getElementById('mthumb');
  if(m==='metro'){
    th.classList.remove('r');
    document.getElementById('ml-m').classList.add('a');document.getElementById('ml-t').classList.remove('a');
    document.getElementById('mv').style.display='flex';document.getElementById('tv').style.display='none';
  } else {
    th.classList.add('r');
    document.getElementById('ml-t').classList.add('a');document.getElementById('ml-m').classList.remove('a');
    document.getElementById('mv').style.display='none';document.getElementById('tv').style.display='flex';
    renderTrack();
  }
}

/* ── PLAY / NEXT ── */
const SVG_PLAY='<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>';
const SVG_PAUSE='<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/></svg>';
function setPI(on){
  ['pbtn','pbtn-t'].forEach(id=>{
    const el=document.getElementById(id);
    if(el) el.innerHTML=on?SVG_PAUSE:SVG_PLAY;
  });
  if(on) requestWakeLock && requestWakeLock();
  else releaseWakeLock && releaseWakeLock();
}
function togglePlay(){
  const s=songs[ci];if(!s||s.type==='sp') return;
  unlockAudio();
  if(playing){stopM();playing=false;setPI(false);}
  else{playing=true;setPI(true);startM();}
}
function goNext(){
  let n=(ci+1)%songs.length;
  loadSong(n,playing);
  if(playing&&songs[n]&&songs[n].type==='sp'){stopM();playing=false;setPI(false);}
}

/* ── EVENTS ── */
// iOS: also listen on touchstart for play buttons to unlock audio ASAP
['pbtn','pbtn-t'].forEach(id=>{
  const el=document.getElementById(id);
  el.addEventListener('touchstart',()=>unlockAudio(),{passive:true});
  el.addEventListener('click',togglePlay);
});
document.getElementById('nbtn').addEventListener('click',goNext);
document.getElementById('nbtn-t').addEventListener('click',goNext);
document.getElementById('btn-panel').addEventListener('click',togglePanel);
document.getElementById('bd').addEventListener('click',closePanel);
document.getElementById('ml-m').addEventListener('click',()=>setMode('metro'));
document.getElementById('ml-t').addEventListener('click',()=>setMode('track'));
document.getElementById('btn-add').addEventListener('click',openAdd);
document.getElementById('btn-add2').addEventListener('click',openAdd);
document.getElementById('btn-sp').addEventListener('click',()=>{
  songs.push({type:'sp',id:Date.now().toString()});save();renderList();renderQS();renderTrack();
});
document.getElementById('btn-lib').addEventListener('click',()=>window.open('library.html','_blank'));
document.getElementById('mno').addEventListener('click',closeModal);
document.getElementById('mok').addEventListener('click',saveModal);
document.getElementById('mod').addEventListener('click',e=>{if(e.target===document.getElementById('mod')) closeModal();});
document.getElementById('srch').addEventListener('input',renderList);

document.getElementById('bsl').addEventListener('input',e=>{
  const b=parseInt(e.target.value);const s=songs[ci];
  if(s&&s.type!=='sp'){s.bpm=b;save();updateCtrl();if(playing){stopM();startM();}}
});
document.getElementById('bm').addEventListener('click',()=>{const s=songs[ci];if(s&&s.type!=='sp'){s.bpm=Math.max(30,s.bpm-1);save();updateCtrl();if(playing){stopM();startM();}}});
document.getElementById('bp').addEventListener('click',()=>{const s=songs[ci];if(s&&s.type!=='sp'){s.bpm=Math.min(300,s.bpm+1);save();updateCtrl();if(playing){stopM();startM();}}});
document.getElementById('bts-m').addEventListener('click',()=>{
  if(beats.length<=1) return;beats.pop();
  const s=songs[ci];if(s&&s.type!=='sp'){s.beats=[...beats];s.beatsPerBar=beats.length;save();}
  document.getElementById('bts-v').textContent=beats.length;rebuildBars();if(playing){stopM();startM();}
});
document.getElementById('bts-p').addEventListener('click',()=>{
  if(beats.length>=12) return;beats.push(2);
  const s=songs[ci];if(s&&s.type!=='sp'){s.beats=[...beats];s.beatsPerBar=beats.length;save();}
  document.getElementById('bts-v').textContent=beats.length;rebuildBars();if(playing){stopM();startM();}
});
document.getElementById('snd').addEventListener('change',e=>{const s=songs[ci];if(s&&s.type!=='sp'){s.sound=e.target.value;save();}});
document.getElementById('vol').addEventListener('input',e=>{const s=songs[ci];if(s&&s.type!=='sp'){s.volume=parseFloat(e.target.value);save();}});
document.getElementById('btn-tap').addEventListener('click',()=>{
  unlockAudio();
  getCtx();
  const now=Date.now();
  tapTs=[...tapTs,now].filter(t=>now-t<4000).slice(-6);
  if(tapTs.length>=2){
    const ds=[];for(let i=1;i<tapTs.length;i++) ds.push(tapTs[i]-tapTs[i-1]);
    const b=Math.round(60000/(ds.reduce((a,c)=>a+c)/ds.length));
    if(b>=30&&b<=300){const s=songs[ci];if(s&&s.type!=='sp'){s.bpm=b;save();updateCtrl();if(playing){stopM();startM();}}}
  }
});
document.getElementById('zo').addEventListener('click',()=>{zoom=Math.max(.5,zoom-.25);renderTrack();});
document.getElementById('zi').addEventListener('click',()=>{zoom=Math.min(3,zoom+.25);renderTrack();});
document.addEventListener('keydown',e=>{
  if(e.target.tagName==='INPUT'||e.target.tagName==='SELECT') return;
  if(e.code==='Space'){e.preventDefault();togglePlay();}
  if(e.code==='ArrowRight') goNext();
  if(e.code==='KeyT') document.getElementById('btn-tap').click();
});
window.addEventListener('resize',()=>{
  updateBH();
  if(window.innerWidth>620) document.getElementById('bd').classList.remove('show');
});

/* ── IMPORT FROM LIBRARY ── */
window.addEventListener('storage',e=>{
  if(e.key==='dh641-import'){
    try{
      const data=JSON.parse(e.newValue);
      if(data&&data.setlist){
        songs=data.setlist;save();
        const fi=songs.findIndex(s=>s.type!=='sp');
        ci=fi>=0?fi:0;
        const cs=songs[ci];
        beats=cs&&cs.type!=='sp'?(cs.beats?[...cs.beats]:Array(cs.beatsPerBar||4).fill(3)):[];
        rebuildBars();updateCtrl();renderList();renderQS();renderTrack();
        if(playing){stopM();playing=false;setPI(false);}
      }
    }catch(err){}
    localStorage.removeItem('dh641-import');
  }
});


/* ── WAKE LOCK ── */
let wakeLock = null;
async function requestWakeLock() {
  if (!('wakeLock' in navigator)) return;
  try { wakeLock = await navigator.wakeLock.request('screen'); } catch(e) {}
}
async function releaseWakeLock() {
  if (wakeLock) { try { await wakeLock.release(); } catch(e) {} wakeLock = null; }
}

/* ── CLEANUP ── */
let appReady = false;
function fullStop() {
  if (!appReady) return;
  stopM(); playing = false;
  try { setPI(false); } catch(e) {}
  if (actx && actx.state === 'running') actx.suspend().catch(()=>{});
  releaseWakeLock();
}
window.addEventListener('beforeunload', fullStop);
window.addEventListener('pagehide', fullStop);
document.addEventListener('visibilitychange', () => {
  if (document.hidden) {
    fullStop();
  } else {
    // page visible again — resume audio context if was playing
    if (actx && actx.state === 'suspended') actx.resume().catch(()=>{});
    if (playing && !wakeLock) requestWakeLock();
  }
});

/* ── SYNC STATUS ── */
function showSync(msg,ok){
  let el=document.getElementById('sync-dot');
  if(!el){
    el=document.createElement('span');el.id='sync-dot';
    el.style.cssText='font-size:.48rem;letter-spacing:.1em;text-transform:uppercase;margin-left:.4rem;transition:color .3s';
    document.querySelector('.hdr-r').prepend(el);
  }
  el.textContent=msg;
  el.style.color=ok?'#4ade80':'var(--mu)';
}

/* ── INIT ── */
(async()=>{
  showSync('загрузка...',false);
  await load();
  const fi=songs.findIndex(s=>s.type!=='sp');
  ci=fi>=0?fi:0;
  const cs=songs[ci];
  beats=cs&&cs.type!=='sp'?(cs.beats?[...cs.beats]:Array(cs.beatsPerBar||4).fill(3)):[];
  rebuildBars();updateCtrl();renderList();renderQS();
  if(window.innerWidth>620) openPanel(); else closePanel();
  appReady=true;
  showSync('✓ синхронизировано',true);
  setTimeout(()=>{const e=document.getElementById('sync-dot');if(e)e.textContent='';},3000);
})();
</script>
</body>
</html>
