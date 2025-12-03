
</a>
<?php include 'header.php'; ?>
<main class="main">

    <div id="demo" class="carousel slide" data-bs-ride="carousel">

    <!-- Indicators/dots -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
      <button type="button" data-bs-target="#demo" data-bs-slide-to="3"></button>
      <button type="button" data-bs-target="#demo" data-bs-slide-to="4"></button>
    </div>

     <!-- The slideshow/carousel -->
    <style>
      .carousel-item {
        text-align: center;
      }

      .carousel-item img {
        width: 300px;       /* Ajusta este tamaño si lo deseas */
        height: 300px;      /* Todas las imágenes tendrán esta altura */
        object-fit: contain; /* Mantiene proporción sin deformarse */
        display: block;
        margin: 0 auto;     /* Centra la imagen */
      }
    </style>

    <div class="carousel-inner">

      <div class="carousel-item active">
        <img src="../assets/img/product/creolina.jpg" alt="Creolina desinfectante">
      </div>

      <div class="carousel-item">
        <img src="../assets/img/product/extractoAromatizador.jpg" alt="Extracto Aromatizador">
      </div>

      <div class="carousel-item">
        <img src="../assets/img/product/jabonLiquido.jpg" alt="Jabón Líquido">
      </div>

      <div class="carousel-item">
        <img src="../assets/img/product/ambitel.jpg" alt="Ambitel">
      </div>

      <div class="carousel-item">
        <img src="../assets/img/product/mechaTrapero.jpg" alt="Mecha Trapero">
      </div>

    </div>
    
    <!-- Left and right controls/icons -->
    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- Fin del Carousel -->

    <!-- Botón flotante de WhatsApp con imagen -->
    <style>
    .btn-wsp-img {
      position: fixed;
      right: 20px;      /* distancia al borde derecho */
      bottom: 70px;     /* distancia al borde inferior */
      width: 40px;       /* tamaño del botón */
      height: 40px;
      z-index: 9999;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-wsp-img:hover {
      transform: scale(1.1);
    }
    </style>

    <a href="https://wa.me/573135551933" target="_blank">
      <img src="../assets/img/watsap1.jpg" class="btn-wsp-img">
    </a>


 </main>
<?php include 'footer.php'; ?>