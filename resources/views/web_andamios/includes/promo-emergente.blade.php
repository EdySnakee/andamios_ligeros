<style>
    :root {
        --al-blue: #0052cc;
        /* azul Andamios */
        --al-yellow: #ffc400;
        /* amarillo botón PROMOCIONES */
        --al-dark: #111827;
    }

    /* Overlay */
    .promo-popup-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        z-index: 9999;
    }

    .promo-popup-overlay.is-visible {
        display: flex;
    }

    /* Caja principal del popup */
    .promo-popup {
        position: relative;
        width: min(92vw, 900px);
        max-height: 90vh;
        border-radius: 22px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.35);
        animation: promoPopupIn .25s ease-out;
    }

    /* Contenido interno: centrado y con buen padding */
    .promo-popup-content {
        padding: 24px 26px 32px;
        /* ← padding general */
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        text-align: center;
    }

    /* IMG grande, centrada, hasta 70% de la pantalla y con espacio */
    .promo-popup-img {
        width: 100%;
        max-height: 70vh;
        object-fit: contain;
        display: block;
        background: #f3f4f6;
        padding: 18px;
        /* ← separada de los bordes */
        border-radius: 16px;
    }

    /* Tag PROMOCIONES */
    .promo-popup-tag {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
        background: var(--al-yellow);
        color: #111827;
        margin-bottom: 4px;
    }

    .promo-popup-content h2 {
        margin: 0;
        font-size: clamp(20px, 2.4vw, 28px);
        font-weight: 900;
        color: var(--al-dark);
    }

    .promo-popup-content p {
        margin: 0;
        font-size: 15px;
        line-height: 1.55;
        color: #4b5563;
        max-width: 460px;
    }

    /* Botón CTA estilo Andamios: grande y centrado */
    .promo-popup-cta {
        display: inline-flex;
        justify-content: center;
        align-items: center;

        width: 100%;
        max-width: 320px;
        padding: 14px 22px;
        margin-top: 10px;

        font-size: 16px;
        font-weight: 800;
        text-decoration: none;
        text-transform: uppercase;
        letter-spacing: .04em;

        border-radius: 999px;
        background: var(--al-yellow);
        color: #000;
        border: 2px solid var(--al-blue);

        box-shadow: 0 12px 28px rgba(0, 82, 204, 0.28);
        transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .promo-popup-cta:hover {
        background: #ffe27a;
        transform: translateY(-2px);
        box-shadow: 0 16px 36px rgba(0, 82, 204, 0.42);
    }

    /* Botón de cerrado mejorado */
    .promo-popup-close {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 34px;
        height: 34px;
        border-radius: 999px;
        border: 2px solid var(--al-blue);
        background: #ffffff;
        color: var(--al-blue);
        font-size: 18px;
        font-weight: 700;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.16);
        transition: background .2s ease, color .2s ease, transform .2s ease, box-shadow .2s ease;
    }

    .promo-popup-close:hover {
        background: var(--al-blue);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.26);
    }

    /* Animación entrada */
    @keyframes promoPopupIn {
        from {
            opacity: 0;
            transform: translateY(10px) scale(.96);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* Responsive móvil */
    @media (max-width: 640px) {
        .promo-popup {
            width: 94vw;
            max-height: 92vh;
            border-radius: 18px;
        }

        .promo-popup-content {
            padding: 18px 16px 26px;
        }

        .promo-popup-close {
            top: 8px;
            right: 8px;
            width: 30px;
            height: 30px;
            font-size: 16px;
        }

        .promo-popup-img {
            padding: 14px;
        }
    }

    .promo-popup-img-link {
        display: block;
        width: 100%;
        cursor: pointer;
    }

    .promo-popup-img-link img {
        width: 100%;
        display: block;
    }
</style>


@php
    $promociones = [
        [
            'link' => 'https://andamiosligeros.com/promociones/promocion-plataforma-gratis-en-la-compra-de-tu-andamio',
            'img' => 'https://andamiosligeros.com/web/prom/55_Promo-Andamio-Plataforma-Gratis-Al-Comprar-Andamio.webp',
            'titulo' => '🎄🎁 Descubre nuestras promociones navideñas 🎁🎄',
            'texto' => 'Promoción válida por tiempo limitado. Aprovecha antes de que termine.',
        ],
        [
            'link' => 'https://andamiosligeros.com/promociones/promocion-plataforma-gratis-en-la-compra-de-tu-andamio',
            'img' => 'https://andamiosligeros.com/web/prom/55_Promo-Andamio-Plataforma-Gratis-Al-Comprar-Andamio.webp',
            'titulo' => '🎄🎁 Descubre nuestras promociones navideñas 🎁🎄',
            'texto' => 'Promoción válida por tiempo limitado. Aprovecha antes de que termine.',
        ],
        [
            'link' => 'https://andamiosligeros.com/promociones/promocion-plataforma-gratis-en-la-compra-de-tu-andamio',
            'img' => 'https://andamiosligeros.com/web/prom/55_Promo-Andamio-Plataforma-Gratis-Al-Comprar-Andamio.webp',
            'titulo' => '🎄🎁 Descubre nuestras promociones navideñas 🎁🎄',
            'texto' => 'Promoción válida por tiempo limitado. Aprovecha antes de que termine.',
        ],
    ];

    // tomar una promoción aleatoria
    $promo = $promociones[array_rand($promociones)];
@endphp


{{-- Popup Promoción  --}}
<div id="promo-popup" class="promo-popup-overlay" inert>
    <div class="promo-popup">

        <button class="promo-popup-close" aria-label="Cerrar promoción">&times;</button>

        <div class="promo-popup-content">

            <h2>{{ $promo['titulo'] }}</h2>

            {{-- <p>{{ $promo['texto'] }}</p> --}}

            <a href="{{ $promo['link'] }}" class="promo-popup-img-link">
                <img src="{{ $promo['img'] }}" alt="Promoción" class="promo-popup-img">
            </a>

            <a href="{{ $promo['link'] }}" class="promo-popup-cta">
                Ver promoción
            </a>

        </div>
    </div>
</div>



<script>
    (function () {
        const POPUP_DELAY_MS = 3200; 
        const POPUP_STORAGE_KEY = 'promo_popup_shown_session_v1';

        document.addEventListener('DOMContentLoaded', function () {
            const overlay = document.getElementById('promo-popup');
            if (!overlay) return;

            // Si en esta sesión ya se mostró, no volver a mostrar
            if (sessionStorage.getItem(POPUP_STORAGE_KEY) === '1') {
                return;
            }

            setTimeout(() => {
                // Mostrar popup
                overlay.classList.add('is-visible');
                overlay.removeAttribute('inert');

                // Marcar como mostrado en esta sesión
                sessionStorage.setItem(POPUP_STORAGE_KEY, '1');
            }, POPUP_DELAY_MS);

            const closeBtn = overlay.querySelector('.promo-popup-close');

            const close = () => {
                overlay.classList.remove('is-visible');
                overlay.setAttribute('inert', '');
                
                // Redundante pero seguro: asegurar flag en sesión
                sessionStorage.setItem(POPUP_STORAGE_KEY, '1');
            };

            if (closeBtn) {
                closeBtn.addEventListener('click', close);
            }

            // Si quieres cerrar haciendo click fuera del popup, descomenta:
            // overlay.addEventListener('click', e => e.target === overlay && close());

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') close();
            });
        });
    })();
</script>
