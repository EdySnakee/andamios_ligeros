<section class="productos py-5">
    <div class="container">
        {{-- <h2 class="text-center mb-5 fw-bold">Nuestros Andamios</h2> --}}
        <div class="row justify-content-center g-4">

            <!-- Card 1 -->
            <div class="col-md-4">
                <div class="producto-card">
                    <h5 class="plan-title">SBT-6 y plataforma</h5>
                    <img src="/web/img/andamios/SBT-6/Andamio-Ligero-SBT6-Con-Plataforma.png" alt="Andamio SBT-6">
                    <p class="plan-price">$4400 <span class="plan-unit">MXN</span></p>
                    <a href="#" class="btn-comprar">Comprar Ahora</a>
                    <ul class="features">
                        <li> Plataforma Metalica Reforzada</li>
                        <li> Andamio Ligero Plegable SBT-6</li>
                        <li> Compacto y Económico</li>
                        <li> Estabilidad Profesional</li>
                        <li> Fácil Traslado y Armado Rápido</li>
                        <li> Ideal Para Estabilidad en Trabajos de Altura</li>

                    </ul>
                </div>
            </div>

            <!-- Card 2 destacada -->
            <div class="col-md-4">
                <div class="producto-card destacado">
                    <div class="badge-top">Más vendido</div>
                    <h5 class="plan-title">Andamio SBT-6</h5>
                    <img src="/web/img/andamios/SBT-6/Andamio-Ligero-SBT6.png" alt="Andamio SBT-6">
                    <p class="plan-price plan-price-destacado">$3100 <span class="plan-unit">MXN</span></p>
                    <a href="#" class="btn-comprar destacado-btn">Comprar Ahora</a>
                    <ul class="features">
                        <li>Estructura resistente</li>
                        <li>Compacto y económico</li>
                        <li>Estabilidad profesional</li>
                        <li>Fácil traslado y armado rápido</li>
                    </ul>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-4">
                <div class="producto-card">
                    <h5 class="plan-title">SBT-6 completo</h5>
                    <img src="/web/img/andamios/SBT-6/Andamio-Ligero-SBT6-Completo.png" alt="Andamio SBT-6">
                    <p class="plan-price">$6500 <span class="plan-unit">MXN</span></p>
                    <a href="#" class="btn-comprar">Comprar Ahora</a>
                    <ul class="features">
                        <li>Plataforma Metalica Reforzada</li>
                        <li>Barandal Plegable STP-5</li>
                        <li>Andamio Ligero Plegable SBT-6</li>
                        <li>Incluye Ruedas de Seguridad Para Andamio</li>
                        <li>Traslado Eficaz y Armado en Tiempo Record</li>
                        <li>Ideal Para Seguridad en Trabajos de Altura</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    /* ====== Estilos inspirados en pricing table ====== */
    .producto-card {
        background: #fff;
        border-radius: 18px;
        padding: 2rem;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        text-align: center;
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .producto-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }

    /* Imagen dentro de la card */
    .producto-card img {
        width: 100%;
        height: 200px;
        object-fit: contain;
        object-position: center;
        border-radius: 0.75rem;
        margin-bottom: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* Hover efecto premium */
    .producto-card img:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    .plan-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #222;
        margin-bottom: 1rem;
        text-transform: uppercase;
    }


    .plan-price {
        font-size: 2rem;
        font-weight: 700;
        color: #000;
        margin-bottom: 1.5rem;
    }

    .plan-price-destacado {
        font-size: 2.5rem;
    }

    .plan-unit {
        font-size: 0.9rem;
        color: #555;
    }

    .features {
        list-style: none;
        padding: 0;
        margin-top: 1.8rem;
        text-align: left;
    }

    .features li {
        margin: 0.6rem 0;
        font-size: 0.95rem;
        color: #444;
        padding-left: 1.4rem;
        position: relative;
    }

    .features li::before {
        content: "✔";
        position: absolute;
        left: 0;
        color: #4CAF50;
        font-weight: bold;
    }

    .btn-comprar {
        display: inline-block;
        background: #FFBB00;
        color: #fff;
        padding: 0.7rem 2rem;
        font-weight: 600;
        border-radius: 30px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-comprar:hover {
        background: #0648D6;
        color: #f4cc5d;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(224, 215, 42, 0.3);
    }



    /* ====== Card destacada ====== */
    .destacado {
        border: 2px solid #FFBB00;
    }

    .destacado .plan-price {
        color: #FFBB00;
    }

    .destacado-btn {
        background: #0648D6;
    }

    .destacado-btn:hover {
        background: #0648D6;
        color: #FFBB00;
    }

    .badge-top {
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        background: #FFBB00;
        color: #fff;
        padding: 0.3rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
</style>
