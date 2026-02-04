<?php
include 'Header.php';
?>
<html class="scroll-smooth">

<section
  class="p-10 m-auto min-h-screen flex items-start justify-center relative bg-cover bg-center overflow-hidden lg:pt-5"
  style="background-image: url('./img/Banner1.png');">
  <div class="z-10 max-w-3xl text-white px-6 text-left">
    <p class="tracking-widest text-sm text-white/80 mb-5">SELAMAT DATANG DI RACCOLTA</p>

    <h1 class="text-[48px] md:text-[80px] lg:text-[100px] font-bold leading-tight font-[Covered_By_Your_Grace]">
      Pertanian <span class="text-[#EEC044] inline-block">&</span><br />
      <span class="relative inline-block">Budidaya Berkelanjutan
    </h1>

    <p class="mt-6 mb-8 text-base text-gray-300 leading-relaxed">
      Raccolta memajukan industri pertanian Indonesia dengan menghubungkan petani lokal dengan konsumen dan pelaku
      bisnis. Hal ini menciptakan ekosistem yang lebih inklusif dan berkelanjutan. Petani Indonesia mendapatkan akses
      yang lebih baik ke pasar lokal maupun global, sehingga meningkatkan visibilitas produk mereka di seluruh dunia.
    </p>

    <a href="#about"
      class="inline-block bg-green-500 hover:bg-green-600 text-white font-bold px-7 py-3 rounded-md transition duration-300">
      Kenalan Bersama Kami
    </a>
  </div>
</section>

<div class="bg-white">
  <div class="relative bottom-10 grid grid-cols-3 gap-2 max-w-fit m-auto  lg:bottom-5 md:gap-8 lg:gap-8 px-8">
    <div
      class="bg-white p-5 text-center shadow-xl transform scale-[0.8] sm:scale-[0.9] md:scale-100 transition-transform duration-300 ease-in-out hover:scale-105 rounded-xl">
      <h1 class="judul">Feature 01</h1>
      <h2 class="text-sm mb-1 font-bold font-[Manrope]">Premium Fertilizer</h2>
      <img src="img/ContentBox1.png" alt="Fertilizer" class="rounded-lg max-w-[50%] h-auto mx-auto" />
    </div>
    <div
      class="bg-white p-5 text-center shadow-xl transform scale-[0.8] sm:scale-[0.9] md:scale-100 transition-transform duration-300 ease-in-out hover:scale-105 rounded-xl">
      <h1 class="judul">Feature 02</h1>
      <h2 class="text-sm mb-1 font-bold font-[Manrope]">Help Investment for Farmer</h2>
      <img src="img/ContentBox2.png" alt="Fertilizer" class="rounded-lg max-w-[50%] h-auto mx-auto" />
    </div>
    <div
      class="bg-white p-5 text-center shadow-xl transform scale-[0.8] sm:scale-[0.9] md:scale-100 transition-transform duration-300 ease-in-out hover:scale-105 rounded-xl">
      <h1 class="judul">Feature 03</h1>
      <h2 class="text-sm mb-1 font-bold font-[Manrope]">Reforming in the Systems</h2>
      <img src="img/ContentBox3.png" alt="Fertilizer" class="rounded-lg max-w-[50%] h-auto mx-auto" />
    </div>
  </div>
</div>

<section id="about" class="py-[60px] px-[20px] bg-[#f9f9f9]">
  <div class="max-w-[1200px] mx-auto flex flex-wrap gap-[40px] items-center">

    <div class="relative flex-1 min-w-[300px]">
      <img src="img/Hero1.png" alt="Farming Field" class="w-full rounded-full object-cover" />
      <img src="img/Hero2.png" alt="Fruit Harvest"
        class="absolute bottom-[-10px] left-[-10px] w-[150px] rounded-full border-[5px] border-white object-cover shadow-md" />
    </div>

    <div class="flex-1 min-w-[300px]">
      <p class="judul">Tentang Kami</p>

      <h1 class="judul1">Raccolta Agriculture</h1>
      <h2 class="text-[20px] text-[#3aa93b] my-[10px]">Mitra Terpercaya Penyedia Kebutuhan Pertanian</h2>

      <p class="isi">
        Raccolta Agriculture hadir sebagai solusi bagi para petani dengan menyediakan berbagai kebutuhan pertanian
        berkualitas tinggi.
        Mulai dari <strong>insektisida</strong>, <strong>herbisida</strong>, hingga <strong>fungisida</strong>,
        kami berkomitmen mendukung produktivitas pertanian Indonesia dengan produk yang efektif, aman, dan ramah
        lingkungan.
      </p>
      </p>

      <div class="flex flex-wrap gap-[20px] mb-[20px]">
        <div class="flex items-center gap-[10px] font-bold text-[#444]">
          <ion-icon name="leaf-outline"></ion-icon>
          <span>Produk pertanian berkualitas tinggi</span>
        </div>
        <div class="flex items-center gap-[10px] font-bold text-[#444]">
          <ion-icon name="leaf-outline"></ion-icon>
          <span>Dukungan untuk hasil panen maksimal</span>
        </div>
      </div>

      <ul class="list-none p-0 mx-4-8">
        <li class="mb-[10px] text-[#444]">
          <i class="fas fa-check-circle text-green-600"></i> Solusi lengkap untuk pengendalian hama dan
          penyakit tanaman.
        </li>
        <li class="mb-[10px] text-[#444]">
          <i class="fas fa-check-circle text-green-600"></i> Produk teruji dan aman digunakan di berbagai jenis
          lahan.
        </li>
      </ul>

      <a href="#"
        class="inline-block bg-[#3aa93b] hover:bg-[#2e8b2e] text-white no-underline py-[12px] px-[24px] rounded-[6px] font-bold transition duration-300">
        Pelajari Lebih Lanjut
      </a>
    </div>

  </div>
</section>

<section class="px-4 sm:px-10 md:px-[60px] py-6 text-center overflow-x-hidden">
  <p class="judul">Our Services</p>
  <h2 class="judul1">Apa yang kami tawarkan ?</h2>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 max-w-screen-xl mx-auto gap-2">
    <div
      class="w-[90%] sm:w-[250px] h-[350px] mx-auto bg-cover bg-center rounded-lg overflow-hidden flex flex-col justify-end items-center"
      style="background-image: url('img/wwo1.png');">
      <div class="bg-white rounded-xl mb-6 px-6 py-4">
        <p class="text-black text-lg font-extrabold text-center font-[Manrope]">Produk <br> Pertanian</p>
      </div>
    </div>
    <div
      class="w-[90%] sm:w-[250px] h-[350px] mx-auto bg-cover bg-center rounded-lg overflow-hidden flex flex-col justify-end items-center"
      style="background-image: url('img/wwo.png');">
      <div class="bg-white rounded-xl mb-6 px-6 py-4">
        <p class="text-black text-lg font-extrabold text-center font-[Manrope]">Produk <br> Organik</p>
      </div>
    </div>
    <div
      class="w-[90%] sm:w-[250px] h-[350px] mx-auto bg-cover bg-center rounded-lg overflow-hidden flex flex-col justify-end items-center"
      style="background-image: url('img/wwo2.png');">
      <div class="bg-white rounded-xl mb-6 px-6 py-4">
        <p class="text-black text-lg font-extrabold text-center font-[Manrope]">Sayuran <br> Segar</p>
      </div>
    </div>
    <div
      class="w-[90%] sm:w-[250px] h-[350px] mx-auto bg-cover bg-center rounded-lg overflow-hidden flex flex-col justify-end items-center"
      style="background-image: url('img/wwo3.png');">
      <div class="bg-white rounded-xl mb-6 px-6 py-4">
        <p class="text-black text-lg font-extrabold text-center font-[Manrope]">Produk <br> Sehari - Hari</p>
      </div>
    </div>
  </div>
  </div>
</section>

<section
  class="bg-[url('/img/VidBG.png')] relative bg-cover bg-center h-screen text-white flex items-center justify-center">
  <div class="flex flex-col md:flex-row gap-8 max-w-6xl w-full px-6 items-center justify-between">

    <div class="flex-1 text-center md:text-left">
      <h1 class="text-2xl font-bold max-w-xl sm:text-4xl">
        Pertanian Penting bagi<br>Masa Depan Pembangunan
      </h1>
    </div>
  </div>
</section>


<section>
  <div class="text-center py-5">
    <h1 class="text-2xl text-[#EEC044] font-[Covered_By_Your_Grace]">Pencapaian Kami</h1>
    <h2 class="text-4xl font-[Manrope] font-extrabold">Proyek yang serupa</h2>
  </div>
  <div class="grid grid-cols-2 px-5 md:grid-cols-4 gap-1 px-5 md:px-0 lg:px-20 py-5">

    <div class="relative rounded-xl overflow-hidden shadow-md">
      <img src="/img/1stProjects/projects.png" alt="" class="w-full h-full object-cover">
      <p class="absolute bottom-3 left-3 text-white font-semibold drop-shadow-lg">
        Kerjasama dengan petani lokal
      </p>
    </div>

    <div class="relative rounded-xl overflow-hidden shadow-md">
      <img src="/img/1stProjects/projects1.png" alt="" class="w-full h-full object-cover">
      <p class="absolute bottom-3 left-3 text-white font-semibold drop-shadow-lg">
        Sosialisasi & Edukasi
      </p>
    </div>

    <div class="relative rounded-xl overflow-hidden shadow-md">
      <img src="/img/1stProjects/projects2.png" alt="" class="w-full h-full object-cover">
      <p class="absolute bottom-3 left-3 text-white font-semibold drop-shadow-lg">
        Kolaborasi dengan Anugrah Citra Semeyang
      </p>
    </div>

    <div class="relative rounded-xl overflow-hidden shadow-md">
      <img src="/img/1stProjects/projects3.png" alt="" class="w-full h-full object-cover">
      <p class="absolute bottom-3 left-3 text-white font-semibold drop-shadow-lg">
        Distributor
      </p>
    </div>

  </div>
  </div>
</section>

<section class="items-center p-5 w-full lg:flex justify-center gap-x-5">
  <div class="">
    <img src="img/Main9.png" alt="Why Choose Image" class="w-full">
  </div>

  <div class="flex-1 w-full">
    <p class="text-center text-[#EEC044] text-2xl mb-[10px] font-[Covered_By_Your_Grace]">Our Farm Benefits
    </p>
    <h2 class="text-center text-4xl text-bold mb-5 font-[Manrope]">Kenapa Pilih Raccolta Aggriculture ?</h2>
    <p class="text-base">
      Dengan Raccolta, setiap bibit yang Anda tanam berpeluang lebih besar tumbuh subur. Solusi lengkap pertanian
      ada di tangan Anda — aman, efektif, terpercaya.
    </p>
    <div class="mt-4 flex items-start space-x-4">
      <div
        class="bg-green-500 rounded-full w-24 h-8 flex items-center justify-center sm:w-[3rem] h-[2rem] md:w-[4rem] h-[2rem]">
        <ion-icon name="checkmark" class="text-white text-lg"></ion-icon>
      </div>
      <div>
        <p class="text-base font-extrabold font-[Manrope] text-black leading-tight">
          Produk Berkualitas Tinggi
        </p>
        <p class="text-sm text-[#878680] leading-snug">
          Raccolta menyediakan pupuk, pestisida, dan fungisida yang teruji kualitasnya, sehingga mendukung pertumbuhan
          tanaman yang sehat dan hasil panen optimal.
        </p>
      </div>
    </div>
    <div class="mt-4 flex items-start space-x-4">
      <div
        class="bg-[#C5CE38] rounded-full w-24 h-8 flex items-center justify-center sm:w-[3rem] h-[2rem] md:w-[4rem] h-[2rem]">
        <ion-icon name="checkmark" class="text-white text-lg"></ion-icon>
      </div>
      <div>
        <p class="text-base font-extrabold font-[Manrope] text-black leading-tight">
          Solusi Lengkap untuk Pertanian
        </p>
        <p class="text-sm text-[#878680] leading-snug">
          Dari perawatan tanaman hingga perlindungan terhadap hama, Raccolta menawarkan rangkaian produk lengkap yang
          memudahkan setiap langkah pertanian Anda.
        </p>
      </div>
    </div>
    <div class="mt-4 flex items-start space-x-4">
      <div
        class="bg-[#EEC044] rounded-full w-24 h-8 flex items-center justify-center sm:w-[3rem] h-[2rem] md:w-[4rem] h-[2rem]">
        <ion-icon name="checkmark" class="text-white text-lg"></ion-icon>
      </div>
      <div>
        <p class="text-base font-extrabold font-[Manrope] text-black leading-tight">
          Aman dan Terpercaya
        </p>
        <p class="text-sm text-[#878680] leading-snug">
          Setiap produk Raccolta dirancang dengan standar keamanan tinggi, memastikan petani dapat bekerja dengan tenang
          dan tanaman tetap terlindungi.
        </p>
      </div>
    </div>
  </div>
  </div>
</section>

<script>
  const playBtn = document.getElementById('play-video');
  const videoModal = document.getElementById('video-modal');
  const videoClose = document.querySelector('.video-close');

  playBtn.addEventListener('click', function (e) {
    e.preventDefault();
    videoModal.style.display = 'flex';
    const video = videoModal.querySelector('video');
    video.play();
  });

  videoClose.addEventListener('click', function () {
    videoModal.style.display = 'none';
    const video = videoModal.querySelector('video');
    video.pause();
    video.currentTime = 0;
  });
</script>

</html>


<?php
include 'Footer.php'
  ?>