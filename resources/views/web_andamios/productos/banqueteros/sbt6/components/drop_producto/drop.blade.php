@include('web_andamios.components.drop_producto.drop_css')


<section class="my-2" id="colapse-producto">
    <div class="container">
        <div class="accordion" id="accordionExample">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6">
                    <div class="pt-2">
                        <ul class="testimonial-list">
                            <li>
                                <div class="card card_caracteristicas p-3 " data-toggle="collapse"
                                    data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne"
                                    data-aos="fade-right" data-aos-offset="100" data-aos-easing="ease-in-sine">
                                    <div class="d-flex flex-row align-items-center">
                                        <img src="https://img.icons8.com/?size=100&id=DD7ChOITzFAz&format=png&color=000000"
                                            width="50" class="mr-2">
                                        <span class="font-weight-normal">Descripción</span>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="card card_caracteristicas p-3" data-toggle="collapse"
                                    data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"
                                    data-aos="fade-right" data-aos-offset="100" data-aos-easing="ease-in-sine">
                                    <div class="d-flex flex-row align-items-center">
                                        <img src="https://img.icons8.com/?size=100&id=AX0cgeASZsRU&format=png&color=000000"
                                            width="50" class="mr-2">
                                        <span class="font-weight-normal">Materiales</span>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="card card_caracteristicas p-3" data-toggle="collapse"
                                    data-target="#collapseTree" aria-expanded="false" aria-controls="collapseTwo"
                                    data-aos="fade-right" data-aos-offset="100" data-aos-easing="ease-in-sine">
                                    <div class="d-flex flex-row align-items-center">
                                        <img src="https://img.icons8.com/?size=100&id=79990&format=png&color=000000"
                                            width="50" class="mr-2">
                                        <span class="font-weight-normal">Ficha tecnica</span>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="card card_caracteristicas p-3" data-toggle="collapse"
                                    data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour"
                                    data-aos="fade-right" data-aos-offset="100" data-aos-easing="ease-in-sine">
                                    <div class="d-flex flex-row align-items-center">
                                        <img src="https://img.icons8.com/material-outlined/48/magazine--v1.png?color=1E3A8A"
                                            width="50" class="mr-2" alt="Revista digital">
                                        <span class="font-weight-normal">Revista digital</span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-1">
                        <div id="collapseOne" class="collapse" aria-labelledby="headingOne"
                            data-parent="#accordionExample">
                            <div class="card-body" data-aos="fade-up" data-aos-anchor-placement="center-bottom">
                                <p style="text-align: justify;">
                                    Con una altura de 1.6 metros y una capacidad de carga de hasta 500 kg,
                                    nuestros andamios ligeros SBT-6 te permiten trabajar en diferentes áreas y realizar
                                    una amplia variedad de tareas. Además, su diseño sencillo y fácil de montar te
                                    permite ahorrar tiempo y ser más eficiente en tu trabajo.
                                </p>
                            </div>
                        </div>
                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                            data-parent="#accordionExample">
                            <div class="card-body" data-aos="fade-up" data-aos-anchor-placement="center-bottom">
                                <p style="text-align: justify">Tubería de Acero Galvanizado de Alta Resistencia:
                                    Fabricada en acero galvanizado de 1 1/2 pulgadas, esta tubería es la columna
                                    vertebral de cualquier estructura confiable. Su soldadura con tecnología de
                                    microalambre garantiza una unión sólida y duradera, mientras que su acabado
                                    electrogalvanizado añade una capa de protección contra la corrosión.</p>
                            </div>
                        </div>
                        <div id="collapseTree" class="collapse" aria-labelledby="headingTwo"
                            data-parent="#accordionExample">
                            <div class="card-body" data-aos="fade-up" data-aos-anchor-placement="center-bottom">
                                <p style="text-align: justify">
                                    Accede a la ficha técnica oficial de este andamio, homologado bajo normas vigentes y
                                    respaldado con memoria de cálculo y análisis estructurales que garantizan seguridad,
                                    resistencia y cumplimiento normativo en cada proyecto.
                                </p>
                                <button id="open_ficha"
                                    attr-ficha="andamios-ligeros-galvanizados-baqueteros-plegables-SBT-6.pdf"
                                    class="btn btn-primary modern-btn">Descarga ficha
                                    tecnica</button>
                            </div>
                        </div>
                        <div id="collapseFour" class="collapse show" aria-labelledby="headingFour"
                            data-parent="#accordionExample">
                            <div class="card-body" data-aos="fade-up" data-aos-anchor-placement="center-bottom">
                                <iframe allowfullscreen="allowfullscreen" allow="clipboard-write" scrolling="no"
                                    class="fp-iframe" src="https://heyzine.com/flip-book/6e2d28d457.html"
                                    style="border: 0px solid lightgray; width: 100%; height: 400px;"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
