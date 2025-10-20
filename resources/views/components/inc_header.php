<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Layanan Pelaporan Pungli AnnpunDung</title>
    <link rel="stylesheet" href="../output.css">
    <link rel="stylesheet" href="../style.css" />
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <script src="https://cdn.tailwindcss.com?plugins=typography&version=3.4.1"></script>

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,400;0,700;0,900;1,600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  </head>
<body class="min-h-screen bg-gradient-to-b from-cyan-700 to-cyan-600 p-6 text-white font-sans">


  <div class="rain"></div>  
    <nav class="">
      <div class="nav-container mx-auto w-auto flex justify-between place-items-center">
        <div class="flex items-center space-x-8">
          <a href="halaman.php " class="flex items-center space-x-2">
            <img
              src="../images/annpundung.svg"
              class="w-10"
              alt="Logo ANNPUNDUNG"
            />
            <span class="text-white text-xl font-semibold">ANNPUNDUNG</span>
          </a>
        </div>

        <div class="hidden md:flex space-x-6 text-white text-lg pr-40">
          <a
            href="pencegahan.php"
            class="inline-block after:content-[''] after:border-b-2 after:border-white after:block after:pb-[3px] after:scale-x-0 hover:after:scale-x-75 after:transition after:ease-in-out after:duration-150 hover:after:transition hover:after:ease-in-out hover:after:duration-150"
            >Pencegahan</a
          >
          <a
            href="#kontak"
            class="inline-block after:content-[''] after:border-b-2 after:border-white after:block after:pb-[3px] after:scale-x-0 hover:after:scale-x-75 after:transition after:ease-in-out after:duration-150 hover:after:transition hover:after:ease-in-out hover:after:duration-150"
            >Kontak</a
          >
          <?php
          if(isset($_SESSION['role']) ){
            ?>
           <a
            href="riwayat_pelapor.php"
            class="inline-block after:content-[''] after:border-b-2 after:border-white after:block after:pb-[3px] after:scale-x-0 hover:after:scale-x-75 after:transition after:ease-in-out after:duration-150 hover:after:transition hover:after:ease-in-out hover:after:duration-150"
            >Riwayat Laporan</a
          >
          <?php }
          ?>
        </div>
          <div class="hidden md:flex items-center gap-4 *:text-[15px]">
            <?php if (isset($_SESSION['kode_pelapor']) && $_SESSION['role'] === 'pelapor'): ?>
              <a href="profil.php" class="relative group inline-block p-[10px] border-[3px] border-white text-center rounded-md overflow-hidden">
                <span class="relative z-10 transition-all ease-in-out duration-500 text-white">Profil</span>
                <span class="absolute inset-0 w-full h-full bg-cyan-500 transition-all ease-in-out duration-500 transform group-hover:translate-y-0 translate-y-full"></span>
              </a>
            <?php else: ?>
              <a href="Login.html" class="relative group inline-block p-[10px] border-[3px] border-white text-center rounded-md overflow-hidden">
                <span class="relative z-10 transition-all ease-in-out duration-500 text-white">Masuk</span>
                <span class="absolute inset-0 w-full h-full bg-cyan-500 transition-all ease-in-out duration-500 transform group-hover:translate-y-0 translate-y-full"></span>
              </a>
            <?php endif; ?>
          </div>
          <div class="md:hidden text-2xl" id="burger">
            <box-icon name='menu' color='#fff'></box-icon>
      
      <div class="fixed top-0 right-0 h-full w-64 border-l-2 border-white/50 bg-gray-300/20 backdrop-blur-lg transform translate-x-full transition-transform duration-500 ease-in-out z-10" id="menu">
            <div class="flex justify-between items-center p-4">
                <h2 class=" text-lg text-white font-bold">Menu</h2>
                <button id="close-menu" class="text-2xl ">
                    <i class='bx bx-x' style='color:#fff'></i>
                </button>
                <!-- utk layar hp -->
            </div>
            <ul class="text-white">
              <li class="p-4  border-white menu-item hover:bg-white/40 transition-colors duration-300"><a href="#">Pencegahan</a></li>
              <li class="p-4  border-white menu-item hover:bg-white/40 transition-colors duration-300"><a href="#">Kontak</a></li>    
              <li class="p-4  border-white menu-item hover:bg-white/40 transition-colors duration-300"><a href="riwayat_pelapor.php">Riwayat Laporan</a></li>              
            </ul>
  
            <div class="p-4 mt-auto">
              <?php if (isset($_SESSION['kode_pelapor']) && $_SESSION['role'] === 'pelapor'): ?>
              <a href="profil.php">
                <button class="bg-red-300 text-white py-2 px-4 rounded-lg hover:bg-red-100 w-full">Profil</button>
              </a>
            <?php else: ?>
              <a href="Login.html">
                <button class="bg-red-300 text-white py-2 px-4 rounded-lg hover:bg-red-100 w-full">Masuk</button>
              </a>
            <?php endif; ?>
        </div>
      </div>

    </nav>