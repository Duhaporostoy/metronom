<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Библиотека — DH641</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent}
:root{
  --bg:#0a0a0a;--s1:#111;--s2:#161616;--bd:#1e1e1e;
  --tx:#f0f0f0;--mu:#444;
  --gold:#FBBF24;--or:#EA580C;--orm:#C2410C;
}
html,body{min-height:100%;background:var(--bg);color:var(--tx);
  font-family:'Helvetica Neue',Helvetica,Arial,sans-serif}

/* HEADER */
header{height:52px;padding:0 1.5rem;border-bottom:1px solid var(--bd);
  display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;
  background:var(--bg);z-index:10}
.logo{font-size:.68rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase;
  color:var(--tx);text-decoration:none}
.hdr-r{display:flex;gap:.4rem;align-items:center}
.hbtn{background:none;border:1px solid var(--bd);color:var(--mu);cursor:pointer;
  padding:.3rem .55rem;font-size:.58rem;letter-spacing:.12em;text-transform:uppercase;
  font-family:inherit;transition:all .18s;text-decoration:none;display:inline-flex;align-items:center}
.hbtn:hover{color:var(--tx);border-color:#2d2d2d}
.hbtn.primary{background:var(--or);border-color:var(--or);color:#fff}
.hbtn.primary:hover{background:var(--orm);border-color:var(--orm)}

/* LAYOUT */
.layout{display:grid;grid-template-columns:1fr 380px;min-height:calc(100vh - 52px)}
@media(max-width:900px){.layout{grid-template-columns:1fr;}}

/* LEFT — LIBRARY */
.lib-col{border-right:1px solid var(--bd);display:flex;flex-direction:column}
.col-head{padding:.8rem 1.2rem;border-bottom:1px solid var(--bd);
  display:flex;align-items:center;gap:.6rem;flex-wrap:wrap}
.col-title{font-size:.6rem;letter-spacing:.22em;text-transform:uppercase;color:var(--mu);flex-shrink:0}
.search-wrap{flex:1;min-width:120px}
.search-wrap input{width:100%;background:var(--s1);border:1px solid var(--bd);color:var(--tx);
  font-size:.62rem;letter-spacing:.07em;padding:.32rem .5rem;font-family:inherit;outline:none}
.search-wrap input::placeholder{color:var(--mu)}
.search-wrap input:focus{border-color:#262626}
.col-acts{display:flex;gap:.35rem;flex-shrink:0}
.csm{background:none;border:1px solid var(--bd);color:var(--mu);cursor:pointer;
  padding:.22rem .45rem;font-size:.56rem;letter-spacing:.1em;text-transform:uppercase;
  font-family:inherit;transition:all .14s;white-space:nowrap}
.csm:hover{color:var(--tx);border-color:#2a2a2a}
.csm.accent{border-color:var(--or);color:var(--or)}
.csm.accent:hover{background:var(--or);color:#fff}

.song-table{flex:1;overflow-y:auto}
.song-table::-webkit-scrollbar{width:3px}
.song-table::-webkit-scrollbar-thumb{background:#1e1e1e}

.st-row{display:grid;grid-template-columns:1fr 70px 80px 90px auto;
  align-items:center;gap:.5rem;
  padding:.45rem 1.2rem;border-bottom:1px solid #0f0f0f;
  transition:background .1s;cursor:default}
.st-row:hover{background:var(--s1)}
.st-row.header-row{border-bottom:1px solid var(--bd);cursor:default}
.st-row.header-row:hover{background:transparent}
.st-row .c{font-size:.56rem;letter-spacing:.12em;text-transform:uppercase;color:var(--mu)}
.st-row .name{font-size:.65rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--tx)}
.st-row .bpm{font-size:.62rem;letter-spacing:.1em;color:var(--tx);font-weight:600}
.st-row .sound{font-size:.55rem;letter-spacing:.1em;text-transform:uppercase;color:var(--mu)}
.st-row .beats{font-size:.55rem;letter-spacing:.1em;color:var(--mu)}
.row-acts{display:flex;gap:0;opacity:0;transition:opacity .1s}
.st-row:hover .row-acts{opacity:1}
.ract{background:none;border:none;color:var(--mu);cursor:pointer;
  padding:.15rem .28rem;font-size:.56rem;letter-spacing:.07em;text-transform:uppercase;font-family:inherit;transition:color .1s}
.ract:hover{color:var(--tx)}
.ract.add-act{color:var(--or)}
.ract.add-act:hover{color:var(--gold)}
.ract.del-act:hover{color:#ef4444}

/* inline edit */
.ie{background:var(--bg);border:1px solid var(--bd);color:var(--tx);
  font-size:.62rem;letter-spacing:.06em;padding:.18rem .3rem;font-family:inherit;
  outline:none;width:100%}
.ie:focus{border-color:#2a2a2a}

/* RIGHT — AI PANEL */
.ai-col{display:flex;flex-direction:column;background:var(--bg)}
.ai-head{padding:.8rem 1.2rem;border-bottom:1px solid var(--bd);flex-shrink:0}
.ai-title{font-size:.6rem;letter-spacing:.22em;text-transform:uppercase;color:var(--mu);margin-bottom:.5rem}
.ai-sub{font-size:.56rem;letter-spacing:.08em;color:#333;line-height:1.5}

.ai-body{flex:1;display:flex;flex-direction:column;padding:1rem 1.2rem;gap:.8rem;overflow-y:auto}
.ai-body::-webkit-scrollbar{width:3px}
.ai-body::-webkit-scrollbar-thumb{background:#1e1e1e}

.ai-label{font-size:.52rem;letter-spacing:.2em;text-transform:uppercase;color:var(--mu);margin-bottom:.3rem}
textarea.ai-input{
  width:100%;min-height:130px;background:var(--s1);border:1px solid var(--bd);
  color:var(--tx);font-size:.64rem;letter-spacing:.04em;line-height:1.55;
  padding:.55rem .65rem;font-family:inherit;outline:none;resize:vertical;
}
textarea.ai-input::placeholder{color:#2a2a2a;font-size:.6rem}
textarea.ai-input:focus{border-color:#242424}

.ai-parse-btn{
  width:100%;background:var(--or);border:none;color:#fff;
  padding:.5rem;font-size:.6rem;letter-spacing:.15em;text-transform:uppercase;
  font-family:inherit;cursor:pointer;transition:background .12s;
}
.ai-parse-btn:hover{background:var(--orm)}
.ai-parse-btn:disabled{background:#2a2a2a;color:var(--mu);cursor:not-allowed}

/* STATUS */
.status{font-size:.56rem;letter-spacing:.1em;color:var(--mu);min-height:1.2rem}
.status.loading{color:var(--gold)}
.status.ok{color:#4ade80}
.status.err{color:#f87171}

/* RESULT LIST */
.result-list{display:flex;flex-direction:column;gap:.3rem}
.res-item{
  display:flex;align-items:center;gap:.5rem;
  padding:.45rem .6rem;background:var(--s1);border:1px solid var(--bd);
  transition:border-color .12s;
}
.res-item.matched{border-left:2px solid var(--or)}
.res-item.unmatched{border-left:2px solid #333;opacity:.6}
.res-item.spacer-item{border-left:2px solid #1e1e1e;opacity:.35}
.ri-num{font-size:.5rem;letter-spacing:.12em;color:var(--mu);min-width:16px}
.ri-info{flex:1;min-width:0}
.ri-name{font-size:.62rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;
  color:var(--tx);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ri-meta{font-size:.5rem;letter-spacing:.12em;text-transform:uppercase;color:var(--mu);margin-top:1px}
.ri-badge{font-size:.45rem;letter-spacing:.15em;text-transform:uppercase;padding:.12rem .3rem;
  border:1px solid;white-space:nowrap;flex-shrink:0}
.ri-badge.found{color:var(--or);border-color:var(--or)}
.ri-badge.notfound{color:#555;border-color:#2a2a2a}
.ri-badge.pause{color:#2a2a2a;border-color:#1e1e1e}
.ri-remove{background:none;border:none;color:#2a2a2a;cursor:pointer;font-size:.9rem;padding:.1rem .2rem;transition:color .1s;flex-shrink:0}
.ri-remove:hover{color:#ef4444}

.ai-send-btn{
  width:100%;background:none;border:1px solid var(--gold);color:var(--gold);
  padding:.45rem;font-size:.6rem;letter-spacing:.15em;text-transform:uppercase;
  font-family:inherit;cursor:pointer;transition:all .12s;
}
.ai-send-btn:hover{background:var(--gold);color:#000}
.ai-send-btn:disabled{border-color:#2a2a2a;color:#2a2a2a;cursor:not-allowed}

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
  font-size:.56rem;letter-spacing:.1em;text-transform:uppercase;font-family:inherit;cursor:pointer}
.mno{flex:1;background:none;border:1px solid var(--bd);color:var(--mu);padding:.42rem;
  font-size:.56rem;letter-spacing:.1em;text-transform:uppercase;font-family:inherit;cursor:pointer}
.mno:hover{color:var(--tx)}

.empty{padding:2rem;text-align:center;font-size:.58rem;letter-spacing:.15em;text-transform:uppercase;color:#222}
.lib-status{font-size:.52rem;letter-spacing:.14em;text-transform:uppercase;color:var(--mu);transition:color .2s}
.lib-status.ok{color:#4ade80}
.lib-status.err{color:#f87171}
.lib-status.loading{color:var(--gold)}

@media(max-width:900px){
  .lib-col{border-right:none;border-bottom:1px solid var(--bd)}
  .ai-col{min-height:600px}
}
</style>
</head>
<body>

<header>
  <a href="/" class="logo">DH641 / Библиотека</a>
  <div class="hdr-r">
    <a href="metronom.html" class="hbtn">← Метроном</a>
  </div>
</header>

<div class="layout">

  <!-- LEFT: LIBRARY -->
  <div class="lib-col">
    <div class="col-head">
      <span class="col-title">Все песни</span>
      <div class="search-wrap"><input type="text" id="lib-search" placeholder="Поиск по названию..."></div>
      <span id="lib-status" class="lib-status"></span>
      <div class="col-acts">
        <button class="csm accent" id="btn-new-song">+ Добавить</button>
        <button class="csm" id="btn-export">Экспорт JSON</button>
      </div>
    </div>

    <div class="song-table" id="song-table">
      <div class="st-row header-row">
        <span class="c">Название</span>
        <span class="c">BPM</span>
        <span class="c">Звук</span>
        <span class="c">Доли</span>
        <span></span>
      </div>
      <div id="song-rows"></div>
    </div>
  </div>

  <!-- RIGHT: AI PARSER -->
  <div class="ai-col">
    <div class="ai-head">
      <div class="ai-title">AI-парсер плана службы</div>
      <div class="ai-sub">Вставь план службы — Claude найдёт песни в библиотеке и соберёт сетлист. Текст приветствий и заметок превратится в паузы между песнями.</div>
    </div>
    <div class="ai-body">
      <div>
        <div class="ai-label">План службы</div>
        <textarea class="ai-input" id="ai-text" placeholder="Пример:
1) Бог всемогущий
2) Стою
3) Океаны
Приветствие, молитва
4) Бог сильный
5) Славы Он достоин"></textarea>
      </div>

      <button class="ai-parse-btn" id="ai-parse-btn">Распознать песни →</button>
      <div class="status" id="ai-status"></div>

      <div id="result-wrap" style="display:none">
        <div class="ai-label" style="margin-bottom:.5rem">Результат — проверь и скорректируй</div>
        <div class="result-list" id="result-list"></div>
      </div>

      <button class="ai-send-btn" id="ai-send-btn" style="display:none" disabled>
        Загрузить в метроном →
      </button>
    </div>
  </div>

</div>

<!-- MODAL: new/edit song -->
<div class="ov" id="mod" style="display:none">
  <div class="mod">
    <div class="modttl" id="modttl">Новая песня</div>
    <div class="fg"><label class="fl">Название</label><input class="fi" type="text" id="mn" placeholder="Осанна"></div>
    <div class="fg"><label class="fl">BPM</label><input class="fi" type="number" id="mb" min="30" max="300" value="120"></div>
    <div class="fg"><label class="fl">Доли в такте</label><input class="fi" type="number" id="mbd" min="1" max="12" value="4"></div>
    <div class="fg"><label class="fl">Звук</label>
      <select class="fi" id="ms" style="cursor:pointer">
        <option value="metronome">Метроном</option><option value="click">Click</option>
        <option value="beep">Beep</option><option value="drum">Drum</option>
        <option value="wood">Wood</option><option value="bell">Bell</option>
      </select>
    </div>
    <div class="fg"><label class="fl">Громкость (0–1)</label><input class="fi" type="number" id="mv" min="0" max="1" step=".05" value=".8"></div>
    <div class="ma">
      <button class="mno" id="mno">Отмена</button>
      <button class="mok" id="mok">Сохранить</button>
    </div>
  </div>
</div>

<script>
/* ── STATE ── */
let library = [];
let editIdx = null;
let parsedResult = [];
const API = 'save.php';

/* ── DEFAULT LIBRARY ── */
const DEFAULT_LIBRARY = [
  {name:"Всем сердцем",bpm:126,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Наш бог всемогущий бог",bpm:120,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Бог сильный",bpm:140,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Святый вовеки",bpm:144,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Как ты велик",bpm:130,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Бог всемогущий",bpm:112,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Стою",bpm:152,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Изнутри",bpm:130,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Ты моя надежда ты",bpm:140,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Спаситель",bpm:140,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Любовь бесконечна",bpm:122,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Отче наш",bpm:138,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Будь со мной",bpm:115,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Снова здесь",bpm:136,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Пастырь",bpm:145,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Славь",bpm:128,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Лев",bpm:168,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Песня иосифа",bpm:156,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Иисус тебе нет равных",bpm:150,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Океаны",bpm:137,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Орлы",bpm:144,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Приди же",bpm:140,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Необъятная любовь",bpm:164,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Прикосновение небес",bpm:135,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Сила воскресенья",bpm:116,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Ты благой",bpm:136,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Ты царь в сердце моём",bpm:136,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Самый великий",bpm:108,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"В царстве Бога",bpm:114,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Сад из развалин",bpm:150,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Наш бог так велик",bpm:152,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Прекрасна милость",bpm:129,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Славы он достоин",bpm:158,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"После трудных дней",bpm:100,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Центр",bpm:66,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Держу",bpm:145,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Пою аллилуйя",bpm:170,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Благодарны мы",bpm:100,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Буду славить",bpm:120,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"В реке",bpm:116,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Велика среди народов",bpm:118,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Верю я",bpm:128,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Во всех поколениях",bpm:160,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Воспой",bpm:142,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Воспрянь христов народ",bpm:104,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Всемогущий Бог",bpm:142,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Главная заповедь",bpm:208,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Если кто нибудь счастлив",bpm:106,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Господь наш Бог",bpm:134,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Да будет Отцу",bpm:104,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Да восхвалят Тебя",bpm:118,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Дитя царя",bpm:172,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Как воздух",bpm:130,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Когда я поднимаю взор",bpm:144,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Льётся ангельская песня",bpm:109,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Милость Его пребудет вечно",bpm:112,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Мой Господь дорогой",bpm:192,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Мой дом на небесах",bpm:100,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Муж скорбей",bpm:144,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"НБВБ",bpm:130,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Надежда",bpm:140,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Новая аллилуйя",bpm:106,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Осанна",bpm:152,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"По вере",bpm:165,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Покой",bpm:137,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Посмотри на небеса",bpm:130,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Приготовь меня",bpm:126,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Прославляем",bpm:68,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Решил идти я",bpm:106,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Свято Твоё имя",bpm:116,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Слава Иисусу",bpm:134,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Слава Тебе",bpm:172,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Слава слава аллилуйя",bpm:108,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Славит душа моя Господа",bpm:104,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Следуй за мной",bpm:124,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Тихая ночь",bpm:114,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Только ты святой",bpm:130,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Ты святой Бог",bpm:110,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"У подножья креста",bpm:72,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Целый мир",bpm:110,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Я люблю церковь",bpm:119,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Я рад",bpm:120,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Славьте господа",bpm:100,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Здравствуй Господь",bpm:200,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]},
  {name:"Лишь Христос",bpm:150,beatsPerBar:4,sound:"metronome",volume:0.8,beats:[3,1,2,1]}
];

/* ── STATUS ── */
function setStatus(msg, type) {
  const el = document.getElementById('lib-status');
  if (!el) return;
  el.textContent = msg;
  el.className = 'lib-status ' + (type||'');
  if (type === 'ok') setTimeout(() => { el.textContent = ''; el.className = 'lib-status'; }, 2500);
}

/* ── SAVE/LOAD ── */
let libSaveTimer = null;
function saveLibrary() {
  localStorage.setItem('dh641-library', JSON.stringify(library));
  clearTimeout(libSaveTimer);
  libSaveTimer = setTimeout(() => {
    fetch(API + '?action=save_library', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify(library)
    }).then(r => { if(r.ok) setStatus('✓ сохранено', 'ok'); })
      .catch(() => setStatus('нет связи', 'err'));
  }, 600);
}

async function loadLibrary() {
  setStatus('загрузка...', 'loading');
  // 1. server
  try {
    const r = await fetch(API + '?action=get_library');
    if (r.ok) {
      const text = await r.text();
      const data = JSON.parse(text);
      if (Array.isArray(data) && data.length) {
        library = data;
        localStorage.setItem('dh641-library', JSON.stringify(library));
        renderTable();
        setStatus('', '');
        return;
      }
    }
  } catch(e) { console.log('server load failed:', e); }
  // 2. localStorage
  try {
    const saved = localStorage.getItem('dh641-library');
    if (saved) {
      const parsed = JSON.parse(saved);
      if (Array.isArray(parsed) && parsed.length) {
        library = parsed;
        renderTable();
        setStatus('', '');
        return;
      }
    }
  } catch(e) {}
  // 3. built-in defaults
  library = DEFAULT_LIBRARY.map(s => ({...s}));
  saveLibrary();
  renderTable();
  setStatus('', '');
}

/* ── RENDER TABLE ── */
function renderTable() {
  const q = (document.getElementById('lib-search').value || '').toLowerCase();
  const rows = document.getElementById('song-rows');
  rows.innerHTML = '';
  const filtered = library.filter(s => !q || s.name.toLowerCase().includes(q));
  if (!filtered.length) {
    rows.innerHTML = '<div class="empty">Нет песен</div>';
    return;
  }
  filtered.forEach(s => {
    const realIdx = library.indexOf(s);
    const row = document.createElement('div');
    row.className = 'st-row';
    row.innerHTML = `
      <span class="name">${s.name}</span>
      <span class="bpm">${s.bpm}</span>
      <span class="sound">${s.sound || 'metro'}</span>
      <span class="beats">${s.beatsPerBar || 4}/4</span>
      <div class="row-acts">
        <button class="ract add-act" title="Добавить в сетлист">+ сетлист</button>
        <button class="ract" data-edit>ред.</button>
        <button class="ract del-act" data-del>×</button>
      </div>`;
    row.querySelector('[data-edit]').addEventListener('click', () => openEdit(realIdx));
    row.querySelector('[data-del]').addEventListener('click', () => delSong(realIdx));
    row.querySelector('.add-act').addEventListener('click', () => addToResult(realIdx));
    rows.appendChild(row);
  });
}

/* ── ADD TO RESULT ── */
function addToResult(idx) {
  const s = library[idx];
  parsedResult.push({ type: 'song', matched: true, song: {...s, id: Date.now().toString()} });
  showResult();
}

/* ── MODAL ── */
function openAdd() {
  editIdx = null;
  document.getElementById('modttl').textContent = 'Новая песня';
  document.getElementById('mn').value = '';
  document.getElementById('mb').value = 120;
  document.getElementById('mbd').value = 4;
  document.getElementById('ms').value = 'metronome';
  document.getElementById('mv').value = 0.8;
  document.getElementById('mod').style.display = 'flex';
  setTimeout(() => document.getElementById('mn').focus(), 50);
}
function openEdit(idx) {
  editIdx = idx;
  const s = library[idx];
  document.getElementById('modttl').textContent = 'Изменить: ' + s.name;
  document.getElementById('mn').value = s.name;
  document.getElementById('mb').value = s.bpm;
  document.getElementById('mbd').value = s.beatsPerBar || 4;
  document.getElementById('ms').value = s.sound || 'metronome';
  document.getElementById('mv').value = s.volume || 0.8;
  document.getElementById('mod').style.display = 'flex';
}
function closeModal() { document.getElementById('mod').style.display = 'none'; }
function saveModal() {
  const name = document.getElementById('mn').value.trim();
  if (!name) { document.getElementById('mn').focus(); return; }
  const bpm = Math.max(30, Math.min(300, parseInt(document.getElementById('mb').value) || 120));
  const bp = Math.max(1, Math.min(12, parseInt(document.getElementById('mbd').value) || 4));
  const snd = document.getElementById('ms').value;
  const vol = Math.max(0, Math.min(1, parseFloat(document.getElementById('mv').value) || 0.8));
  const beats = Array(bp).fill(3); beats[0] = 3;
  const entry = {name, bpm, beatsPerBar: bp, sound: snd, volume: vol, beats};
  if (editIdx !== null) {
    library[editIdx] = {...library[editIdx], ...entry};
  } else {
    library.push(entry);
  }
  saveLibrary();
  renderTable();
  closeModal();
}
function delSong(idx) {
  if (!confirm('Удалить «' + library[idx].name + '»?')) return;
  library.splice(idx, 1);
  saveLibrary();
  renderTable();
}

/* ── FUZZY MATCH ── */
function normalize(s) {
  return s.toLowerCase().replace(/ё/g,'е').replace(/й/g,'и')
    .replace(/[^а-яa-z0-9]/g,' ').replace(/\s+/g,' ').trim();
}
function similarity(a, b) {
  a = normalize(a); b = normalize(b);
  if (a === b) return 1;
  if (b.includes(a) || a.includes(b)) return 0.9;
  const wa = a.split(' '), wb = b.split(' ');
  let hits = 0;
  for (const w of wa) if (w.length > 2 && wb.some(x => x.startsWith(w) || w.startsWith(x))) hits++;
  return hits / Math.max(wa.length, wb.length);
}

/* ── AI PARSE ── */
async function parseServicePlan() {
  const text = document.getElementById('ai-text').value.trim();
  if (!text) return;
  const btn = document.getElementById('ai-parse-btn');
  const status = document.getElementById('ai-status');
  btn.disabled = true;
  status.className = 'status loading';
  status.textContent = 'Claude анализирует план...';
  document.getElementById('result-wrap').style.display = 'none';
  document.getElementById('ai-send-btn').style.display = 'none';

  const libSummary = library.map(s => s.name + ' (' + s.bpm + ' BPM)').join(', ');
  const prompt = `Ты помощник барабанщика в церкви. Разбери план богослужения и верни JSON-массив.

БИБЛИОТЕКА: ${libSummary}

ПЛАН: ${text}

Правила:
1. Песни → {"type":"song","matched":true,"name":"Имя из библиотеки","bpm":128}
2. Не-песенные элементы → {"type":"spacer","label":"краткое описание"}
3. Песня не найдена → {"type":"song","matched":false,"name":"Имя из плана","bpm":0}
4. Порядок как в плане.

Верни ТОЛЬКО JSON-массив без пояснений:`;

  try {
    // ⚠️ ВСТАВЬ СВОЙ КЛЮЧ: получи на https://console.anthropic.com/
    const ANTHROPIC_API_KEY = 'YOUR_API_KEY_HERE';

    const resp = await fetch('https://api.anthropic.com/v1/messages', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'x-api-key': ANTHROPIC_API_KEY,
        'anthropic-version': '2023-06-01',
        'anthropic-dangerous-direct-browser-access': 'true'
      },
      body: JSON.stringify({
        model: 'claude-sonnet-4-6',
        max_tokens: 1000,
        messages: [{role:'user', content: prompt}]
      })
    });
    const data = await resp.json();
    const raw = (data.content?.find(c => c.type==='text')?.text || '').replace(/```json|```/gi,'').trim();
    const parsed = JSON.parse(raw);
    parsedResult = parsed.map(item => {
      if (item.type === 'spacer') return {type:'spacer', label: item.label||'Пауза'};
      const libSong = library.reduce((best, s) => {
        const sc = similarity(item.name, s.name);
        return (!best || sc > similarity(item.name, best.name)) ? s : best;
      }, null);
      const song = (item.matched && libSong)
        ? {...libSong, id: Date.now().toString()+Math.random()}
        : {id: Date.now().toString()+Math.random(), name:item.name, bpm:item.bpm||120,
           beatsPerBar:4, sound:'metronome', volume:0.8, beats:[3,1,2,1]};
      return {type:'song', matched: item.matched, song};
    });
    const found = parsedResult.filter(r=>r.type==='song'&&r.matched).length;
    const notFound = parsedResult.filter(r=>r.type==='song'&&!r.matched).length;
    status.className = 'status ok';
    status.textContent = `Готово — найдено: ${found}, не найдено: ${notFound}`;
    showResult();
  } catch(e) {
    status.className = 'status err';
    status.textContent = 'Ошибка: ' + e.message;
  }
  btn.disabled = false;
}

/* ── SHOW RESULT ── */
function showResult() {
  document.getElementById('result-wrap').style.display = 'block';
  const list = document.getElementById('result-list');
  list.innerHTML = '';
  parsedResult.forEach((item, i) => {
    const div = document.createElement('div');
    if (item.type === 'spacer') {
      div.className = 'res-item spacer-item';
      div.innerHTML = `<span class="ri-num">${i+1}</span>
        <div class="ri-info"><div class="ri-name" style="color:var(--mu)">${item.label}</div></div>
        <span class="ri-badge pause">Пауза</span>
        <button class="ri-remove">×</button>`;
    } else {
      const s = item.song;
      div.className = 'res-item ' + (item.matched ? 'matched' : 'unmatched');
      div.innerHTML = `<span class="ri-num">${i+1}</span>
        <div class="ri-info">
          <div class="ri-name">${s.name}</div>
          <div class="ri-meta">${s.bpm>0?s.bpm+' BPM · ':''}${s.beatsPerBar||4}/4</div>
        </div>
        <span class="ri-badge ${item.matched?'found':'notfound'}">${item.matched?'Найдена':'Не найдена'}</span>
        <button class="ri-remove">×</button>`;
    }
    div.querySelector('.ri-remove').addEventListener('click', () => {
      parsedResult.splice(i, 1); showResult();
    });
    list.appendChild(div);
  });
  // add spacer button
  const addSp = document.createElement('button');
  addSp.style.cssText = 'width:100%;background:none;border:1px dashed var(--bd);color:var(--mu);cursor:pointer;padding:.3rem;font-size:.52rem;letter-spacing:.12em;text-transform:uppercase;font-family:inherit;margin-top:.3rem';
  addSp.textContent = '+ добавить паузу';
  addSp.addEventListener('click', () => { parsedResult.push({type:'spacer',label:'Пауза'}); showResult(); });
  list.appendChild(addSp);
  const sendBtn = document.getElementById('ai-send-btn');
  sendBtn.style.display = 'block';
  sendBtn.disabled = !parsedResult.some(r => r.type==='song');
}

/* ── SEND TO METRONOME ── */
async function sendToMetronome() {
  const setlist = parsedResult.map(item => {
    if (item.type === 'spacer') return {type:'sp', id: Date.now().toString()+Math.random()};
    const s = item.song;
    const beats = s.beats || Array(s.beatsPerBar||4).fill(3); beats[0]=3;
    return {id: s.id||Date.now().toString(), name:s.name, bpm:s.bpm||120,
      beatsPerBar:s.beatsPerBar||4, sound:s.sound||'metronome', volume:s.volume||0.8, beats};
  });
  try {
    await fetch(API + '?action=save_setlist', {
      method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(setlist)
    });
  } catch(e) {}
  localStorage.setItem('dh641-v2', JSON.stringify(setlist));
  document.getElementById('ai-status').className = 'status ok';
  document.getElementById('ai-status').textContent = 'Сетлист сохранён! Открываю метроном...';
  setTimeout(() => window.open('metronom.html', '_blank'), 600);
}

/* ── EXPORT ── */
function exportJSON() {
  const blob = new Blob([JSON.stringify(library, null, 2)], {type:'application/json'});
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = 'songs-library.json';
  a.click();
}

/* ── EVENTS ── */
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('lib-search').addEventListener('input', renderTable);
  document.getElementById('btn-new-song').addEventListener('click', openAdd);
  document.getElementById('btn-export').addEventListener('click', exportJSON);
  document.getElementById('mno').addEventListener('click', closeModal);
  document.getElementById('mok').addEventListener('click', saveModal);
  document.getElementById('mod').addEventListener('click', e => { if(e.target===document.getElementById('mod')) closeModal(); });
  document.getElementById('ai-parse-btn').addEventListener('click', parseServicePlan);
  document.getElementById('ai-send-btn').addEventListener('click', sendToMetronome);
  document.getElementById('btn-add-song2').addEventListener('click', openAdd);
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeModal();
    if (e.key === 'Enter' && document.getElementById('mod').style.display !== 'none') {
      if (document.activeElement.tagName !== 'TEXTAREA') saveModal();
    }
  });
  loadLibrary();
});
</script>
</body>
</html>
