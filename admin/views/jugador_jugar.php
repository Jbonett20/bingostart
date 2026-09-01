<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>BingoStart - Jugar #<?= $bingo['id_bingo'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        html,body{height:100%;overflow:hidden;background:#f0f2f5;font-family:"Nunito",sans-serif}
        .app{height:100vh;display:flex;flex-direction:column;padding:4px 6px;gap:4px;overflow:hidden}
        .banner{flex-shrink:0;background:linear-gradient(135deg,#28a745,#20c997);color:#fff;border-radius:8px;padding:6px 10px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:2px 8px;font-size:clamp(0.65rem,1vw,0.85rem)}
        .banner .title{font-weight:800;font-size:clamp(0.8rem,1.3vw,1.1rem)}
        .banner .badge{background:rgba(255,255,255,0.2);color:#fff;padding:2px 8px;border-radius:20px;font-size:clamp(0.55rem,0.7vw,0.7rem)}
        .banner .stats{display:flex;gap:4px}
        .banner .stat{background:rgba(255,255,255,0.15);border-radius:6px;padding:2px 8px;text-align:center;min-width:45px}
        .banner .stat .n{font-weight:800;font-size:clamp(0.75rem,1.1vw,1rem);line-height:1.1}
        .banner .stat .l{font-size:clamp(0.45rem,0.6vw,0.6rem);opacity:.85}
        .banner .btn-salir{color:#fff;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);border-radius:20px;padding:3px 10px;text-decoration:none;font-weight:600;font-size:clamp(0.6rem,0.8vw,0.75rem);white-space:nowrap}
        .banner .btn-salir:hover{background:rgba(255,255,255,0.3);color:#fff}
        .body{flex:1;display:flex;gap:4px;min-height:0}
        .left{flex:1;display:flex;flex-direction:column;gap:4px;min-height:0}
        .num-row{flex-shrink:0;display:flex;align-items:center;gap:6px;background:#fff;border-radius:8px;padding:4px 10px;box-shadow:0 1px 4px rgba(0,0,0,0.06)}
        .num-row .big{font-size:clamp(2.5rem,5.5vw,4.5rem);font-weight:900;color:#28a745;line-height:1;min-width:80px;text-align:center;transition:color .3s}
        .num-row .big.opuesto{color:#dc3545}
        .num-row .label{font-size:clamp(0.55rem,0.75vw,0.7rem);color:#6c757d;flex:1}
        .num-row .btns{display:flex;gap:3px}
        .num-row .btns .btn{border-radius:50px;font-weight:700;font-size:clamp(0.5rem,0.7vw,0.65rem);padding:3px 10px;white-space:nowrap}
        .tablero-wrap{flex:1;min-height:0;background:#fff;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,0.06);padding:4px;display:flex;align-items:center;justify-content:center}
        .grid{display:grid;grid-template-columns:repeat(10,1fr);gap:3px;width:100%;height:100%}
                .grid .c{display:flex;align-items:center;justify-content:center;font-weight:800;border-radius:4px;background:#dee2e6;color:#212529;border:1.5px solid #adb5bd;font-size:clamp(0.7rem,1.25vw,1rem);transition:all .2s;text-shadow:0 0 2px rgba(0,0,0,0.1)}
        .grid .c.s{background:#28a745;color:#fff;border-color:#1e7e34;box-shadow:inset 0 0 6px rgba(0,0,0,0.15)}
        .grid .c.so{background:#dc3545;color:#fff;border-color:#a71d2a;box-shadow:inset 0 0 6px rgba(0,0,0,0.15)}
        .grid .c.u{animation:pulse .5s ease;box-shadow:0 0 10px rgba(40,167,69,0.6);z-index:2}
        @keyframes pulse{0%{transform:scale(1.2);box-shadow:0 0 12px rgba(40,167,69,0.8)}50%{transform:scale(1.1);box-shadow:0 0 8px rgba(40,167,69,0.5)}100%{transform:scale(1);box-shadow:0 0 10px rgba(40,167,69,0.6)}}
        .right{flex-shrink:0;width:140px;background:#fff;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,0.06);padding:6px;display:flex;flex-direction:column;overflow:hidden}
        .right h6{font-size:clamp(0.6rem,0.75vw,0.75rem);font-weight:700;margin-bottom:4px;flex-shrink:0}
        .right .list{flex:1;overflow-y:auto;display:flex;flex-wrap:wrap;align-content:flex-start;gap:2px}
        .right .list .ni{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:4px;font-weight:700;font-size:clamp(0.5rem,0.65vw,0.65rem);background:#e9ecef;flex-shrink:0}
        .right .list .ni.n{background:#28a745;color:#fff}
        .right .list .ni.o{background:#dc3545;color:#fff}
        .overlay{position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.8);display:flex;align-items:center;justify-content:center;z-index:9999}
        .overlay .num{font-size:15rem;font-weight:900;color:#fff;animation:cp 1s ease}
        @keyframes cp{0%{transform:scale(2);opacity:0}50%{transform:scale(1);opacity:1}100%{transform:scale(.8);opacity:.8}}
        .overlayGrande{position:fixed;top:0;left:0;right:0;bottom:0;background:radial-gradient(circle,rgba(0,0,0,0.85),rgba(0,0,0,0.97));display:flex;align-items:center;justify-content:center;z-index:9998;pointer-events:none;overflow:hidden}
        .overlayGrande .num{font-size:clamp(12rem,45vw,40rem);font-weight:900;line-height:1;color:#ffe45c;background:linear-gradient(180deg,#fff 0%,#ffe98a 35%,#ffd54f 55%,#ffb300 78%,#fff 100%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;filter:drop-shadow(0 0 18px rgba(255,215,0,0.9)) drop-shadow(0 0 70px rgba(255,170,0,0.55));animation:cpGrande 2s ease}
        .overlayGrande .num.opuesto{background:linear-gradient(180deg,#fff 0%,#ff9a8a 35%,#ff6b6b 55%,#e3342f 80%,#fff 100%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;filter:drop-shadow(0 0 18px rgba(255,70,70,0.9)) drop-shadow(0 0 70px rgba(220,40,40,0.55))}
        .overlayGrande .spark{position:absolute;color:#ffdf6b;text-shadow:0 0 12px #ffc400,0 0 30px #ff9d00;opacity:0;animation:twinkle 1.6s ease-in-out infinite;pointer-events:none}
        @keyframes twinkle{0%{transform:scale(0) rotate(0deg);opacity:0}30%{transform:scale(1.15) rotate(30deg);opacity:1}70%{transform:scale(1) rotate(15deg);opacity:.85}100%{transform:scale(0) rotate(45deg);opacity:0}}
        @keyframes cpGrande{0%{transform:scale(2.4);opacity:0}12%{transform:scale(1);opacity:1}78%{transform:scale(1);opacity:1}100%{transform:scale(.6);opacity:0}}
        @media(max-width:768px){.right{width:100px}.right .list .ni{width:24px;height:24px}}
        @media(max-width:600px){.right{display:none}.grid .c{font-size:clamp(0.45rem,2vw,0.6rem)}}
    </style>
</head>
<body>
<div class="app">
    <div class="banner">
        <div style="display:flex;align-items:center;gap:4px;">
            <i class="fas fa-dice-d6" style="font-size:clamp(0.9rem,1.3vw,1.1rem)"></i>
            <span class="title">Bingo #<?= $bingo['id_bingo'] ?></span>
            <span class="badge"><?= ucfirst($bingo['nombre_tipo']) ?></span>
            <?php if ($bingo['lleva_lineas']): ?>
                <span class="badge"><i class="fas fa-grip-lines me-1"></i><?= $bingo['cantidad_lineas'] ?>L</span>
            <?php endif; ?>
            <?php if ($bingo['lleva_cuatro_esquinas']): ?>
                <span class="badge"><i class="fas fa-border-all me-1"></i>4E</span>
            <?php endif; ?>
        </div>
        <div class="stats">
            <div class="stat"><div class="n" id="totalS">0</div><div class="l">Sorteo</div></div>
            <div class="stat"><div class="n" id="restan">90</div><div class="l">Restan</div></div>
            <div class="stat"><div class="n" id="premioDisplay">$<?= number_format($bingo['premio_bingo'],0) ?></div><div class="l">Premio</div></div>
        </div>
        <a href="<?= baseUrlAdmin() ?>?action=bingos" class="btn-salir"><i class="fas fa-arrow-left me-1"></i>Salir</a>
    </div>
    <div class="body">
        <div class="left">
            <div class="num-row">
                <div class="big" id="numActual">--</div>
                <div class="label" id="statusLabel">Esperando...</div>
                <div class="btns">
                    <button class="btn btn-success" id="btnPlay"><i class="fas fa-play me-1"></i>Iniciar</button>
                    <button class="btn btn-warning d-none" id="btnPausa"><i class="fas fa-pause me-1"></i>Pausa</button>
                    <button class="btn btn-danger" id="btnDetener"><i class="fas fa-stop me-1"></i>Fin</button>
                </div>
            </div>
            <div class="tablero-wrap"><div class="grid" id="grid"></div></div>
        </div>
        <div class="right">
            <h6><i class="fas fa-history me-1"></i>Ultimos</h6>
            <div class="list" id="ultimosList"><p class="text-muted" style="font-size:0.65rem">Sin numeros</p></div>
        </div>
    </div>
</div>
<div class="overlay d-none" id="overlay"><div class="num" id="overlayNum">3</div></div>
<div class="overlayGrande d-none" id="overlayGrande"><div class="num" id="overlayGrandeNum">0</div><span class="spark" style="top:12%;left:16%;font-size:4rem;animation-delay:0s">✦</span><span class="spark" style="top:18%;right:12%;font-size:3rem;animation-delay:0.3s">✧</span><span class="spark" style="bottom:16%;left:20%;font-size:3.4rem;animation-delay:0.6s">✦</span><span class="spark" style="bottom:22%;right:18%;font-size:4.2rem;animation-delay:0.9s">✧</span><span class="spark" style="top:36%;right:7%;font-size:2.4rem;animation-delay:0.15s">✦</span><span class="spark" style="top:40%;left:7%;font-size:2.6rem;animation-delay:0.45s">✦</span><span class="spark" style="top:7%;left:44%;font-size:2.8rem;animation-delay:0.75s">✧</span><span class="spark" style="bottom:9%;left:46%;font-size:2.2rem;animation-delay:1.05s">✦</span></div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
const BINGO_ID=<?= $bingo['id_bingo'] ?>,TIPO='<?= strtolower($bingo['nombre_tipo']) ?>',ES_LOCO=(TIPO==='loco'),VEL=<?= $bingo['velocidad_segundos']*1000 ?>,BASE_URL=window.location.href.split('?')[0];let ESTADO_INI=<?= $bingo['estado'] ?>;
let disponibles=[],sorteados=[],banco=[],timer=null,enCurso=false,pausado=false,procesando=false;
function initGrid(){var g=document.getElementById("grid");g.innerHTML="";for(var i=1;i<=90;i++){var c=document.createElement("div");c.className="c";c.dataset.numero=i;c.textContent=i;g.appendChild(c)}}
function initArr(b,s){banco=b||[];sorteados=s||[];disponibles=[];b.forEach(function(it){if(sorteados.indexOf(it.numero)===-1)disponibles.push({numero:it.numero,opuesto:it.opuesto})})}
function sortear(){if(disponibles.length===0)return null;var idx=Math.floor(Math.random()*disponibles.length),el=disponibles[idx];disponibles.splice(idx,1);var r=[{numero:el.numero,opuesto:null}];if(ES_LOCO&&el.opuesto!==null&&el.opuesto!==undefined){var ov=parseInt(el.opuesto),io=disponibles.findIndex(function(x){return x.numero===ov});if(io!==-1){disponibles.splice(io,1);r.push({numero:ov,opuesto:null})}}return r}
function ciclo(){
    if(pausado||!enCurso||procesando)return;
    if(disponibles.length===0){
        enCurso=false;
        $("#btnPlay").removeClass("d-none").prop("disabled",false).html("<i class=\"fas fa-play me-2\"></i>Iniciar");
        $("#btnPausa").addClass("d-none");$("#statusLabel").text("Completado");return}
        procesando=true;
        var r=sortear();
        if(!r){procesando=false;return}
guardarBD(r).done(function(resp){
    if(resp.success){
        mostrarSec(r,function(){
            procesando=false;timer=setTimeout(ciclo,VEL)
        })}else{
            procesando=false;timer=setTimeout(ciclo,2000)}})
            .fail(function(){
                procesando=false;timer=setTimeout(ciclo,2000)})}
function mostrarSec(nums,cb){var idx=0,total=nums.length;function sig(){if(idx>=total){if(cb)cb();return}var item=nums[idx],num=item.numero,esOp=(ES_LOCO&&idx>0);mostrarNum(num,esOp?"opuesto":"normal");var c=document.querySelector('.c[data-numero="'+num+'"]');if(c){c.classList.add("u");c.classList.add(esOp?"so":"s")}sorteados.push(num);document.getElementById("totalS").textContent=sorteados.length;document.getElementById("restan").textContent=disponibles.length;reproducirGrande(num,esOp,function(){var l=document.getElementById("ultimosList");l.querySelector("p")&&(l.innerHTML="");var s=document.createElement("span");s.className="ni "+(esOp?"o":"n");s.textContent=num;l.insertBefore(s,l.firstChild);if(l.children.length>50)l.removeChild(l.lastChild);idx++;setTimeout(sig,2000)})}sig()}
function mostrarNum(n,t){var el=document.getElementById("numActual"),lb=document.getElementById("statusLabel");el.classList.remove("opuesto");el.textContent=n;if(t==="opuesto"){el.classList.add("opuesto");lb.textContent="Opuesto (Loco)"}else lb.textContent="Ultimo sorteado";el.style.transition="none";el.style.transform="scale(1.3)";setTimeout(function(){el.style.transition="transform 0.3s";el.style.transform="scale(1)"},50)}
function reproducir(n,cb){var a=new Audio(BASE_URL+"assets/audios_bingo/"+n+".mp3");a.onended=function(){if(cb)cb()};a.onerror=function(){if(cb)setTimeout(cb,300)};a.play().catch(function(){if(cb)setTimeout(cb,300)})}
function mostrarGrande(num,esOp){var ov=document.getElementById("overlayGrande"),nm=document.getElementById("overlayGrandeNum");nm.textContent=num;nm.classList.toggle("opuesto",!!esOp);ov.classList.remove("d-none");nm.style.animation="none";void nm.offsetWidth;nm.style.animation="cpGrande 2s ease"}
function ocultarGrande(){document.getElementById("overlayGrande").classList.add("d-none")}
function reproducirGrande(num,esOp,cb){mostrarGrande(num,esOp);var done=false;function ocultar(){if(done)return;done=true;ocultarGrande();if(cb)cb()}var minT=setTimeout(ocultar,2000);reproducir(num,function(){clearTimeout(minT);ocultar()})}
function guardarBD(n){return $.ajax({url:BASE_URL+"?action=api_sortear",method:"POST",data:{id_bingo:BINGO_ID,numeros:JSON.stringify(n)},dataType:"json"})}
function cambiarEstado(e){return $.ajax({url:BASE_URL+"?action=api_estado",method:"POST",data:{id_bingo:BINGO_ID,estado:e},dataType:"json"})}
function cargarEstado(){return $.ajax({url:BASE_URL+"?action=api_bingo&id="+BINGO_ID,method:"GET",dataType:"json"})}
function regresivo(cb){var c=3,ov=document.getElementById("overlay"),nm=document.getElementById("overlayNum");ov.classList.remove("d-none");nm.textContent="3";var iv=setInterval(function(){c--;if(c>0)nm.textContent=c;else if(c===0){nm.textContent="GO!";nm.style.color="#28a745"}else{clearInterval(iv);ov.classList.add("d-none");nm.style.color="#fff";if(cb)cb()}},800)}
$("#btnPlay").on("click",function(){var btn=$(this);if(ESTADO_INI===3){Swal.fire({icon:"warning",title:"Finalizado",text:"Este bingo ya finalizo"});return}if(sorteados.length>0&&!enCurso){enCurso=true;pausado=false;procesando=false;btn.addClass("d-none");$("#btnPausa").removeClass("d-none");$("#statusLabel").text("Sorteando...");ciclo();return}if(enCurso&&pausado){pausado=false;btn.addClass("d-none");$("#btnPausa").removeClass("d-none");$("#statusLabel").text("Sorteando...");ciclo();return}btn.prop("disabled",true).html("<i class=\"fas fa-spinner fa-spin me-2\"></i>Prep...");regresivo(function(){enCurso=true;pausado=false;procesando=false;btn.addClass("d-none");$("#btnPausa").removeClass("d-none");$("#statusLabel").text("Sorteando...");cambiarEstado(2);ciclo()})});
$("#btnPausa").on("click",function(){pausado=true;$(this).addClass("d-none");$("#btnPlay").removeClass("d-none").prop("disabled",false).html("<i class=\"fas fa-play me-2\"></i>Reanudar");$("#statusLabel").text("Pausado");if(timer){clearTimeout(timer);timer=null}});
$("#btnDetener").on("click",function(){Swal.fire({title:"Finalizar?",text:"No se puede deshacer",icon:"warning",showCancelButton:true,confirmButtonColor:"#dc3545",cancelButtonColor:"#6c757d",confirmButtonText:"Si, finalizar",cancelButtonText:"Cancelar"}).then(function(r){if(r.isConfirmed){pausado=true;enCurso=false;procesando=false;if(timer){clearTimeout(timer);timer=null}cambiarEstado(3).done(function(){ESTADO_INI=3;$("#btnPlay").addClass("d-none");$("#btnPausa").addClass("d-none");$("#btnDetener").prop("disabled",true);$("#statusLabel").text("Finalizado");Swal.fire({icon:"success",title:"Finalizado",text:"Bingo #"+BINGO_ID+" finalizado"})})}})});
$(document).ready(function(){initGrid();cargarEstado().done(function(d){if(d.success){var b=d.banco_numeros||[],s=d.numeros_sorteados||[],e=d.estado;ESTADO_INI=e;initArr(b,s);s.forEach(function(n){var c=document.querySelector('.c[data-numero="'+n+'"]');if(c)c.classList.add("s")});document.getElementById("totalS").textContent=s.length;document.getElementById("restan").textContent=disponibles.length;if(s.length>0){var h="",st=Math.max(0,s.length-50);for(var i=s.length-1;i>=st;i--)h+="<span class=\"ni n\">"+s[i]+"</span>";document.getElementById("ultimosList").innerHTML=h;mostrarNum(s[s.length-1],"normal")}if(e===2){$("#btnPlay").removeClass("d-none").prop("disabled",false).html("<i class=\"fas fa-play me-2\"></i>Reanudar");$("#btnDetener").prop("disabled",false);$("#statusLabel").text("Pausado");}else if(e===3){$("#btnPlay").addClass("d-none");$("#btnPausa").addClass("d-none");$("#btnDetener").prop("disabled",true);$("#statusLabel").text("Finalizado")}}})});
</script>
</body>
</html>

