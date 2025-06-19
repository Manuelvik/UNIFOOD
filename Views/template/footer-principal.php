
<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-cart-arrow-down"></i>Carrito</h5>
                <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-border table-striped table-hover align-middle" id="tableListaCarrito">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Sub Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                </div>
            </div>
            <div class="d-flex justify-content-around mb-3">
                <h3 id="totalGeneral"></h3>
                <?php if (!empty($_SESSION['correoCliente'])) { ?>
               <a class="btn btn-outline-danger" href="<?php echo BASE_URL . 'clientes'; ?>">Procesar Pedido</a>
               <?php } else { ?>

              <a class="btn btn-outline-danger" href="#" onclick="abrirModalLogin();">Login</a>

                <?php } ?>
            </div>
           
        </div>
    </div>
</div>

<!-- LOGIN DIRECTO -->

<div id="modalLogin" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="titleLogin">Iniciar Sesión</h5>
                <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body m-3">
                <form method="get" action="">
                    <div class="text-center">
                        <img class="img-thumbnail" src="<?php echo BASE_URL . 'assets/img/logo_nuevo.png' ?>" alt="" width="200">
                    </div>
                    <div class="row">
                        <div class="col-md-12" id="frmLogin">
                            <div class="form-group mb-3">
                        <label for="correoLogin"><i class="fas fa-envelope"></i>Correo Institucional</label>
                        <input id="correoLogin" class="form-control" type="text" name="correoLogin" placeholder="Correo Electrónico">
                    </div>
                    <div class="form-group mb-3">
                        <label for="claveLogin"><i class="fas fa-key"></i>Contraseña</label>
                        <input id="claveLogin" class="form-control" type="text" name="claveLogin" placeholder="Contraseña">
                    </div>
                    <a href="#" id="btnRegister"></a>
                    <a href="<?php echo BASE_URL . 'principal/admin' ?>" id="btnAdmin">¿Eres Administrador?</a>
                    <div class="float-end">
                <button class="btn btn-danger btn-lg" type="button" id="login" >Iniciar Sesion</button>      
            </div>
                </div>
                    
                <!-- FORMULARIO DE REGISTRO  -->

                 <div class="col-md-12 d-none" id="frmRegister">
                  <div class="form-group mb-3">
                        <label for="nombreRegistro"><i class="fas fa-list"></i>Nombre</label>
                        <input id="nombreRegistro" class="form-control" type="text" name="nombreRegistro" placeholder="Nombre Completo">
                    </div>          
                 <div class="form-group mb-3">
                        <label for="correoRegistro"><i class="fas fa-envelope"></i>Correo Institucional</label>
                        <input id="correoRegistro" class="form-control" type="text" name="correoRegistro" placeholder="Correo Electrónico">
                    </div>
                    <div class="form-group mb-3">
                        <label for="claveRegistro"><i class="fas fa-key"></i>Contraseña</label>
                        <input id="claveRegistro" class="form-control" type="text" name="claveRegistro" placeholder="Contraseña">
                    </div>
                    <a href="#" id="btnLogin">Ya tientes una cuenta?</a>
                    <div class="float-end">
                <button class="btn btn-danger btn-lg" type="button" id="registrarse">Registarse</button>
                </div>
               </div>
                    </div> 
                </form>
            </div>
            
           
        </div>
    </div>
</div>

    <!-- Start Footer -->
    <footer class="bg-dark" id="tempaltemo_footer">
        <div class="container">
            <div class="row">

                <div class="col-md-4 pt-5">
                    <h2 class="h5 text-success border-bottom pb-3 border-light logo">UNIFOOD</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li>
                            <i class="fas fa-map-marker-alt fa-fw"></i>
                            Av. Arequipa 265 - 279
                        </li>
                        <li>
                            <i class="fa fa-phone fa-fw"></i>
                            <a class="text-decoration-none link-pequeno" href="tel:010-020-0340">998165130 - Gerente Gerson</a>
                        </li>
                        <li>
                            <i class="fa fa-envelope fa-fw"></i>
                            <a class="text-decoration-none link-pequeno" href="mailto:info@company.com">u2230934834@utp.edu.pe</a>
                        </li>
                    </ul>
                </div>

                <div class="col-md-4 pt-5">
                    <h2 class="h5 text-light border-bottom pb-3 border-light">Productos</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none link-pequeno" href="<?php echo BASE_URL . 'principal/categorias/1' ?>">Bebidas</a></li>
                        <li><a class="text-decoration-none link-pequeno" href="<?php echo BASE_URL . 'principal/categorias/2' ?>">Platillos</a></li>
                        <li><a class="text-decoration-none link-pequeno" href="<?php echo BASE_URL . 'principal/categorias/3' ?>">Caramelos</a></li>
                        <li><a class="text-decoration-none link-pequeno" href="<?php echo BASE_URL . 'principal/categorias/4' ?>">Otros</a></li>
                    </ul>
                </div>

                <div class="col-md-4 pt-5">
                    <h2 class="h5 text-light border-bottom pb-3 border-light">Informacion</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none link-pequeno" href="<?php echo BASE_URL; ?>index.php">Inicio</a></li>
                        <li><a class="text-decoration-none link-pequeno" href="<?php echo BASE_URL . 'principal/about' ?>">Sobre Nosotros</a></li>
                        <li><a class="text-decoration-none link-pequeno" href="<?php echo BASE_URL . 'principal/contactos' ?>">Contactenos</a></li>
                    </ul>
                </div>

            </div>

            <div class="row text-light mb-4">
                <div class="col-12 mb-3">
                    <div class="w-100 my-3 border-top border-light"></div>
                </div>
                <div class="col-auto me-auto">
                    <ul class="list-inline text-left footer-icons">
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="http://facebook.com/"><i class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.instagram.com/"><i class="fab fa-instagram fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://twitter.com/"><i class="fab fa-twitter fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.linkedin.com/"><i class="fab fa-linkedin fa-lg fa-fw"></i></a>
                        </li>
                    </ul>
                </div>
                <div class="col-auto">
                    <label class="sr-only" for="subscribeEmail">Correo</label>
                    <div class="input-group mb-1">
                        <input type="text" class="form-control bg-dark border-light" id="subscribeEmail" placeholder="Email address">
                        <div class="input-group-text btn-success text-light">Suscribirse</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-100 d-flex justify-content-between bg-black ">
            <div class="container">
                <div class="row pt-2">
                    <div class="col-12">
                        <p class="text-left text-light footer-text">
                            Copyright &copy; 2025 Unifood
                            | Diseñado por:<a class="link-footer" rel="sponsored" href="https://templatemo.com" target="_blank">Victor Flores </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </footer>
    <!-- End Footer -->

    <!-- Start Script -->
    <script src="<?php echo BASE_URL;?>assets/js/jquery-1.11.0.min.js"></script>
    <script src="<?php echo BASE_URL;?>assets/js/jquery-migrate-1.2.1.min.js"></script>
    <script src="<?php echo BASE_URL;?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL;?>assets/js/templatemo.js"></script>
    <script src="<?php echo BASE_URL;?>assets/js/custom.js"></script>
    <script src="<?php echo BASE_URL;?>assets/js/sweetalert2.all.min.js"></script>
    <script>
        const base_url = '<?php echo BASE_URL;?>';
    </script>
    <script src="<?php echo BASE_URL;?>assets/js/carrito.js"></script>
    <script src="<?php echo BASE_URL;?>assets/js/login.js"></script>
    <!-- End Script -->