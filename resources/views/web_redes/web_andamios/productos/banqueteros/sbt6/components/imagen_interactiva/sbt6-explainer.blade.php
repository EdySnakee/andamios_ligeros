<style>
    /* ===== Hotspots CSS sin Tailwind ===== */
    .sbt6-wrap {
        max-width: 960px;
        margin: 4px auto;
        padding: 0 12px;
        position: relative
    }

    .sbt6-stage {
        position: relative;
        width: 100%;
        /* background: #f6f7f8; */
        /* border-radius: 14px; */
        /* box-shadow: 0 8px 24px rgba(0, 0, 0, .08); */
        overflow: hidden
    }

    .sbt6-stage::before {
        content: "";
        display: block;
        padding-top: 133.33%;
    }

    /* relación aprox 3:4; ajusta si tu imagen es otra */
    .sbt6-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        pointer-events: none;
        user-select: none
    }

    .sbt6-hotspot {
        position: absolute;
        transform: translate(-50%, -50%);
        border: 1px solid rgba(0, 0, 0, .12);
        background: #fff;
        border-radius: 9px;
        padding: 4px 14px;
        font: 600 18px/1.1 system-ui, -apple-system, Segoe UI, Roboto, Arial;
        color: #111;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, .08);
        cursor: pointer;
        transition: background .2s, transform .15s
    }

    .sbt6-hotspot:focus {
        outline: 2px solid #5aa6ff;
        outline-offset: 2px
    }

    .sbt6-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        animation: sbt6Pulse 1.2s ease-in-out infinite
    }

    @keyframes sbt6Pulse {
        0% {
            opacity: .35;
            transform: scale(.9)
        }

        50% {
            opacity: 1;
            transform: scale(1.15)
        }

        100% {
            opacity: .35;
            transform: scale(.9)
        }
    }

    .sbt6-hotspot[data-color="amber"] .sbt6-dot {
        background: #f59e0b
    }

    .sbt6-hotspot[data-color="blue"] .sbt6-dot {
        background: #3b82f6
    }

    .sbt6-hotspot[data-color="red"] .sbt6-dot {
        background: #ef4444
    }

    .sbt6-hotspot[data-color="rose"] .sbt6-dot {
        background: #fb7185
    }

    .sbt6-hotspot[data-color="gray"] .sbt6-dot {
        background: #6b7280
    }

    .sbt6-card {
        position: absolute;
        left: 50%;
        top: calc(100% + 8px);
        transform: translateX(-50%);
        width: 256px;
        max-width: 70vw;
        background: rgba(255, 255, 255, .96);
        border: 1px solid rgba(0, 0, 0, .12);
        box-shadow: 0 14px 34px rgba(0, 0, 0, .16);
        border-radius: 12px;
        padding: 10px 12px;
        z-index: 5;
        display: none
    }

    .sbt6-card.show {
        display: block;
        animation: sbt6In .18s ease-out
    }

    @keyframes sbt6In {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(-6px) scale(.98)
        }

        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0) scale(1)
        }
    }

    .sbt6-card h4 {
        margin: 0 0 6px 0;
        font: 700 14px/1.2 system-ui, -apple-system, Segoe UI, Roboto, Arial
    }

    .sbt6-card p {
        margin: 0;
        color: #333;
        font: 400 13px/1.35 system-ui, -apple-system, Segoe UI, Roboto, Arial
    }

    .sbt6-card .sbt6-close {
        margin-top: 8px;
        background: none;
        border: none;
        color: #444;
        font: 600 12px/1 system-ui;
        cursor: pointer;
        text-decoration: underline
    }

    .sbt6-overlay {
        position: absolute;
        inset: 0;
        display: none
    }

    .sbt6-overlay.show {
        display: block
    }

    /* Bottom sheet móvil */
    @media (max-width: 768px) {
        .sbt6-sheet {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, .98);
            border-top: 1px solid rgba(0, 0, 0, .12);
            border-radius: 14px 14px 0 0;
            box-shadow: 0 -8px 30px rgba(0, 0, 0, .18);
            padding: 14px 16px;
            transform: translateY(100%);
            transition: transform .22s ease-out;
            z-index: 40
        }

        .sbt6-sheet.show {
            transform: translateY(0)
        }

        .sbt6-sheet h4 {
            margin: 0 0 6px 0;
            font: 700 16px/1.2 system-ui
        }

        .sbt6-sheet p {
            margin: 0;
            color: #333;
            font: 400 14px/1.35 system-ui
        }

        .sbt6-sheet .sbt6-close {
            margin-top: 10px;
            background: #f3f4f6;
            border: 1px solid rgba(0, 0, 0, .08);
            border-radius: 8px;
            padding: 8px 12px;
            font: 600 13px/1 system-ui
        }
    }
</style>

<div class="sbt6-wrap">
    <div class="sbt6-stage" id="sbt6-stage">
        <img class="sbt6-img" src="/web/img/andamios/SBT-6/andamio-interactiv.png" alt="Componentes del Andamio Plegable SBT-6">

        <!-- ====== Hotspots (edítalos, no hay JSON ni frameworks) ====== -->
        <!-- left/top en PORCENTAJE para que sean responsivos -->
        <button class="sbt6-hotspot" style="left:75%;top:18%;" data-id="plataforma" data-title="Plataforma"
            data-desc="Plataforma de 1.60 × 0.20 m, galvanizada y antiderrapante. Carga recomendada 250–300 kg distribuida."
            data-color="amber"><span class="sbt6-dot"></span>Plataforma</button>

        <button class="sbt6-hotspot" style="left:86%;top:34%;" data-id="mariposa" data-title="Seguro Tipo Mariposa"
            data-desc="Cierre rápido que fija la plataforma al marco y evita vibración." data-color="blue"><span
                class="sbt6-dot"></span>Seguro</button>

        <button class="sbt6-hotspot" style="left:81.5%;top:43.5%;" data-id="diagonal" data-title="Diagonal de Seguridad"
            data-desc="Cruceta diagonal que rigidiza la estructura y mejora la estabilidad lateral."
            data-color="red"><span class="sbt6-dot"></span>Diagonal</button>

        <button class="sbt6-hotspot" style="left:16%;top:34%;" data-id="niple" data-title="Niple de Conexión (4 pzas)"
            data-desc="Permite apilar módulos; usar con anclajes conforme a buenas prácticas." data-color="rose"><span
                class="sbt6-dot"></span>Niple</button>

        <button class="sbt6-hotspot" style="left:18%;top:51.3%;" data-id="bisagra" data-title="Bisagra"
            data-desc="Mecanismo para plegar el cuerpo y facilitar transporte y guardado." data-color="gray"><span
                class="sbt6-dot"></span>Bisagra</button>

        <button class="sbt6-hotspot" style="left:80%;top:63.3%;" data-id="peldaño" data-title="Peldaño"
            data-desc="Escalones integrados para acceso al nivel de trabajo." data-color="gray"><span
                class="sbt6-dot"></span>Peldaño</button>

        <button class="sbt6-hotspot" style="left:29%;top:77.5%;" data-id="patas" data-title="Patas"
            data-desc="Tubos verticales que soportan la estructura; usar con ruedas o bases." data-color="blue"><span
                class="sbt6-dot"></span>Patas</button>

        <button class="sbt6-hotspot" style="left:58%;top:81.4%;" data-id="ruedas" data-title="Ruedas"
            data-desc="Juego de 4 ruedas con freno; añaden ~15–18 cm de altura y movilidad." data-color="amber"><span
                class="sbt6-dot"></span>Ruedas</button>

        <!-- Overlay para cerrar con click fuera en desktop -->
        <div class="sbt6-overlay" id="sbt6-overlay"></div>
    </div>
</div>

<!-- Bottom sheet (móvil) -->
<div class="sbt6-sheet" id="sbt6-sheet" aria-hidden="true">
    <h4 id="sbt6-sheet-title"></h4>
    <p id="sbt6-sheet-desc"></p>
    {{-- <button class="sbt6-close" type="button" id="sbt6-sheet-close">Cerrar</button> --}}
</div>

<script>
    /* ===== Vanilla JS ES5 (compatible con navegadores viejos) ===== */
    (function() {
        var isMobile = window.matchMedia ? window.matchMedia('(max-width: 768px)').matches : (window.innerWidth <=
            768);
        var activeBtn = null;

        var overlay = document.getElementById('sbt6-overlay');
        var sheet = document.getElementById('sbt6-sheet');
        var sTitle = document.getElementById('sbt6-sheet-title');
        var sDesc = document.getElementById('sbt6-sheet-desc');
        var sClose = document.getElementById('sbt6-sheet-close');

        function closeAll() {
            // tarjetas desktop
            var cards = document.getElementsByClassName('sbt6-card');
            for (var i = 0; i < cards.length; i++) {
                cards[i].parentNode.removeChild(cards[i]);
            }
            if (overlay) {
                overlay.className = 'sbt6-overlay';
            }
            // bottom sheet
            if (sheet) {
                sheet.className = 'sbt6-sheet';
                sheet.setAttribute('aria-hidden', 'true');
            }
            activeBtn = null;
        }

        function buildCard(btn) {
            var card = document.createElement('div');
            card.className = 'sbt6-card show';
            card.setAttribute('role', 'dialog');
            card.setAttribute('aria-labelledby', 'panel-' + btn.getAttribute('data-id'));

            var h = document.createElement('h4');
            h.id = 'panel-' + btn.getAttribute('data-id');
            h.appendChild(document.createTextNode(btn.getAttribute('data-title')));

            var p = document.createElement('p');
            p.appendChild(document.createTextNode(btn.getAttribute('data-desc')));

            var b = document.createElement('button');
            b.className = 'sbt6-close';
            b.type = 'button';
            b.appendChild(document.createTextNode('Cerrar'));
            b.onclick = function(e) {
                e.stopPropagation();
                closeAll();
            };

            card.appendChild(h);
            card.appendChild(p);
            card.appendChild(b);
            return card;
        }

        function onHotspotClick(e) {
            e.preventDefault();
            e.stopPropagation();
            var btn = e.currentTarget;

            // toggle si vuelve a clickear el mismo
            if (activeBtn === btn) {
                closeAll();
                return;
            }
            closeAll();
            activeBtn = btn;

            if (isMobile) {
                // Bottom sheet
                sTitle.innerHTML = btn.getAttribute('data-title');
                sDesc.innerHTML = btn.getAttribute('data-desc');
                sheet.className = 'sbt6-sheet show';
                sheet.setAttribute('aria-hidden', 'false');
            } else {
                // Card flotante
                var card = buildCard(btn);
                btn.parentNode.insertBefore(card, btn.nextSibling);
                overlay.className = 'sbt6-overlay show';
            }
        }

        // Adjuntar listeners
        var hotspots = document.getElementsByClassName('sbt6-hotspot');
        for (var i = 0; i < hotspots.length; i++) {
            hotspots[i].addEventListener('click', onHotspotClick, false);
        }
        if (overlay) {
            overlay.addEventListener('click', closeAll, false);
        }
        if (sClose) {
            sClose.addEventListener('click', function() {
                closeAll();
            }, false);
        }
        document.addEventListener('keyup', function(e) {
            if (e.keyCode === 27) {
                closeAll();
            }
        }, false);

        // Recalcular “isMobile” en resize (simple)
        window.addEventListener('resize', function() {
            isMobile = window.matchMedia ? window.matchMedia('(max-width: 768px)').matches : (window
                .innerWidth <= 768);
            // si cambia de tamaño, cerramos estados abiertos
            closeAll();
        }, false);
    })();
</script>
