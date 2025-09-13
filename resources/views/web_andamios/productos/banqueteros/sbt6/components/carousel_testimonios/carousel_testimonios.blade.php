    <div class="full-container  testimonios-section py-5 px-4">
        <h2 class="text-center text-warning mb-4">Lo que opinan nuestros clientes</h2>

        <div id="testimoniosCarousel" class="carousel slide" data-ride="carousel" data-interval="6000" data-pause="hover"
            aria-label="Carrusel de testimonios">

            <!-- Indicadores -->
            <ol class="carousel-indicators">
                <li data-target="#testimoniosCarousel" data-slide-to="0" class="active"></li>
                <li data-target="#testimoniosCarousel" data-slide-to="1"></li>
            </ol>

            <div class="carousel-inner">

                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="row justify-content-center">
                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="testimonial-card text-center animable">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" class="testimonial-img"
                                    alt="Cliente 1">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <p>“Excelente calidad en los andamios, muy seguros y fáciles de montar.”</p>
                                <h6 class="text-warning mt-3">Juan Pérez</h6>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="testimonial-card text-center animable">
                                <img src="https://randomuser.me/api/portraits/women/44.jpg" class="testimonial-img"
                                    alt="Cliente 2">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <p>“El modelo SBT-6 es perfecto para mis obras, ligero y resistente.”</p>
                                <h6 class="text-warning mt-3">María Gómez</h6>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3 mb-3 d-none d-lg-block">
                            <div class="testimonial-card text-center animable">
                                <img src="https://randomuser.me/api/portraits/men/67.jpg" class="testimonial-img"
                                    alt="Cliente 3">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <p>“Muy buena atención y entrega rápida, 100% recomendados.”</p>
                                <h6 class="text-warning mt-3">Carlos López</h6>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3 mb-3 d-none d-lg-block">
                            <div class="testimonial-card text-center animable">
                                <img src="https://randomuser.me/api/portraits/women/12.jpg" class="testimonial-img"
                                    alt="Cliente 4">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <p>“Durabilidad impresionante, lo usamos diario.”</p>
                                <h6 class="text-warning mt-3">Ana Martínez</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="row justify-content-center">
                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="testimonial-card text-center animable">
                                <img src="https://randomuser.me/api/portraits/men/15.jpg" class="testimonial-img"
                                    alt="Cliente 5">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <p>“El mejor equipo que hemos comprado, agiliza mucho el trabajo.”</p>
                                <h6 class="text-warning mt-3">Roberto Díaz</h6>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="testimonial-card text-center animable">
                                <img src="https://randomuser.me/api/portraits/women/22.jpg" class="testimonial-img"
                                    alt="Cliente 6">
                                <div class="stars">⭐⭐⭐⭐</div>
                                <p>“La seguridad del SBT-6 es incomparable, me da tranquilidad.”</p>
                                <h6 class="text-warning mt-3">Sofía Torres</h6>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3 mb-3 d-none d-lg-block">
                            <div class="testimonial-card text-center animable">
                                <img src="https://randomuser.me/api/portraits/men/50.jpg" class="testimonial-img"
                                    alt="Cliente 7">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <p>“Muy buena relación calidad-precio, volveré a comprar.”</p>
                                <h6 class="text-warning mt-3">Luis Ramírez</h6>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3 mb-3 d-none d-lg-block">
                            <div class="testimonial-card text-center animable">
                                <img src="https://randomuser.me/api/portraits/women/29.jpg" class="testimonial-img"
                                    alt="Cliente 8">
                                <div class="stars">⭐⭐⭐⭐⭐</div>
                                <p>“Prácticos y resistentes, justo lo que necesitábamos.”</p>
                                <h6 class="text-warning mt-3">Fernanda Silva</h6>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Controles -->
            {{-- <a class="carousel-control-prev" href="#testimoniosCarousel" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Anterior</span>
            </a>
            <a class="carousel-control-next" href="#testimoniosCarousel" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Siguiente</span>
            </a> --}}

        </div>
    </div>


    <style>
        .testimonios-section {
            border-radius: 1rem;
        }

        /* Card */
        .testimonial-card {
            background: #1E3A8A;
            padding: 2rem 1.5rem;
            border-radius: 1.25rem;
            /* box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3); */
            min-height: 260px;
            /* opacity: 0; */
            transform: translateY(20px);
        }

        /* Imagen circular */
        .testimonial-img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #FFD60A;
            margin-bottom: 1rem;
        }

        /* Estrellas */
        .stars {
            color: #FFD60A;
            font-size: 1rem;
            margin-bottom: 0.75rem;
        }

        /* Texto */
        .testimonial-card p {
            font-size: 0.95rem;
            line-height: 1.5;
            font-style: italic;
            color: #f5f5f5;
        }

        /* Animación */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }


        /* Se activa con JS */
        .testimonial-card.play {
            animation: fadeInUp .7s ease forwards;
        }

        /* Escalonado por columna */
        .carousel-item .col-12:nth-child(1) .testimonial-card.play {
            animation-delay: .05s
        }

        .carousel-item .col-12:nth-child(2) .testimonial-card.play {
            animation-delay: .15s
        }

        .carousel-item .col-12:nth-child(3) .testimonial-card.play {
            animation-delay: .25s
        }

        .carousel-item .col-12:nth-child(4) .testimonial-card.play {
            animation-delay: .35s
        }

        /* Indicadores (mejor contraste) */
        .carousel-indicators li {
            background-color: #FFD60A;
            opacity: .4;
        }

        .carousel-indicators .active {
            opacity: 1;
        }
    </style>

    <script>
        (function($) {
            var $car = $('#testimoniosCarousel');

            function play($item) {
                $item.find('.testimonial-card').each(function() {
                    this.classList.remove('play'); // reset
                    void this.offsetWidth; // reflow para reiniciar
                    this.classList.add('play');
                });
            }

            // 1) Animar al terminar cada slide
            $car.on('slid.bs.carousel', function() {
                play($(this).find('.carousel-item.active'));
            });

            // 2) Animar el primer slide en carga
            $(function() {
                play($car.find('.carousel-item.active'));
            });

            // 3) Swipe táctil (Bootstrap 4 no lo incluye)
            var startX = null,
                threshold = 50;
            $car.on('touchstart', function(e) {
                startX = e.originalEvent.touches[0].clientX;
            });
            $car.on('touchmove', function(e) {
                if (startX === null) return;
                var dx = e.originalEvent.touches[0].clientX - startX;
                if (Math.abs(dx) > threshold) {
                    $(this).carousel(dx < 0 ? 'next' : 'prev');
                    startX = null;
                }
            });
        })(jQuery);
    </script>
