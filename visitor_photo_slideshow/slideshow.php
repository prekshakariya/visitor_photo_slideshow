<?php require __DIR__ . '/config.php'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>GatherFrame — Live Display</title><link rel="stylesheet" href="assets/style.css"></head><body class="screen-body">
<div class="screen-top"><a class="brand" href="index.php"><span class="brand-mark">G</span> GatherFrame</a><div><span class="live-dot"></span> LIVE DISPLAY</div><a class="screen-exit" href="index.php">Back to upload ↗</a></div>
<main class="screen-stage"><div id="empty" class="empty-state"><div class="empty-icon">✦</div><div class="eyebrow">THE MEMORY WALL</div><h1>Waiting for the<br><em>first memory.</em></h1><p>Newly shared photos will appear here automatically.</p></div><div id="slide" class="slide hidden"><img id="photo" alt="Visitor shared memory"><div class="slide-shade"></div><div class="slide-caption"><div class="eyebrow">A MOMENT SHARED</div><h2 id="visitor">A visitor</h2><p id="slide-date"></p></div><div class="counter" id="counter"></div></div></main>
<div class="screen-footer"><span>GATHERFRAME · EVERY VISIT HAS A STORY</span><span>Each memory stays on screen for <?=SLIDE_DURATION_SECONDS?> seconds</span></div>
<script>
const duration=<?=SLIDE_DURATION_SECONDS?>*1000;let photos=[],index=0,lastSignature='',timer=null;
async function refresh(){
 try{
  const r=await fetch('api/photos.php',{cache:'no-store'});if(!r.ok)return;
  const data=await r.json();const signature=data.map(x=>x.id).join(',');
  if(signature!==lastSignature){lastSignature=signature;photos=data;index=0;showCurrent();}
 }catch(e){}
}
function showCurrent(){
 const empty=document.getElementById('empty'),slide=document.getElementById('slide');
 if(!photos.length){empty.classList.remove('hidden');slide.classList.add('hidden');return;}
 empty.classList.add('hidden');slide.classList.remove('hidden');
 const p=photos[index%photos.length];document.getElementById('photo').src=p.url;
 document.getElementById('visitor').textContent=p.name;
 document.getElementById('slide-date').textContent=new Date(p.created_at.replace(' ','T')).toLocaleString();
 document.getElementById('counter').textContent=String(index%photos.length+1).padStart(2,'0')+' / '+String(photos.length).padStart(2,'0');
}
setInterval(()=>{if(photos.length){index=(index+1)%photos.length;showCurrent();}},duration);
setInterval(refresh,5000);refresh();
</script></body></html>