<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Raccolta Aggriculture</title>
  <link rel="icon" href="./img/Raccolta.png" type="image/x-icon" />
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link href="./src/output.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Covered+By+Your+Grace&family=Manrope:wght@200..800&display=swap"
    rel="stylesheet" />
</head>

<body>
  <nav class="relative bg-white border-gray-200">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
      <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
        <img src="/img/Raccolta.png" class="h-11" alt="Raccolta" />
      </a>
      <div class="hidden md:flex space-x-6 items-center">
        <div class="flex items-center space-x-1 p-4">
          <ion-icon name="call-outline" class="text-2xl text-green-500"></ion-icon>
          <p class="leading-tight text-sm">Call anytime<br><b>+62812765488</b></p>
        </div>
        <div class="flex items-center space-x-1 p-4">
          <ion-icon name="mail-outline" class="text-2xl text-green-500"></ion-icon>
          <p class="leading-tight text-sm">Send Email<br><b>raccolta@agriculture.co.id</b></p>
        </div>
        <div class="flex items-center space-x-1 p-4">
          <ion-icon name="location-outline" class="text-2xl text-green-500"></ion-icon>
          <p class="leading-tight text-sm">Jl.Kecapi Raya No.99<br><b>Cirebon, Indonesia</b></p>
        </div>
      </div>
      <button data-collapse-toggle="navbar-default" type="button"
        class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
        aria-controls="navbar-default" aria-expanded="false">
        <span class="sr-only">Open main menu</span>
        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M1 1h15M1 7h15M1 13h15" />
        </svg>
      </button>
      <div class="hidden w-full md:block md:hidden w-auto" id="navbar-default">
        <ul
          class="font-medium flex flex-col p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-600 md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0 md:border-0 md:bg-white">
          <li>
            <a href="index.php"
              class="block py-2 px-3 text-white bg-blue-700 rounded-sm md:bg-transparent md:text-blue-700 md:p-0 dark:text-white md:dark:text-blue-500"
              aria-current="page">Home</a>
          </li>
          <li>
            <a href="about.php"
              class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">About</a>
          </li>
          <li>
            <a href="Services.php"
              class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Services</a>
          </li>
          <li>
            <a href="produk.php"
              class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Products</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>


  <!-- <nav class="bg-white border-gray-200">
    <div class="flex flex-wrap justify-around items-center mx-auto max-w-screen-xl">
      <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
        <img src="/img/Raccolta.png" class="h-15" alt="Flowbite Logo" />
      </a>
      <div class="flex items-center rtl:space-x-reverse">
        <div class="flex flex-col items-center">
          <a class="text-xl text-green-600"><ion-icon name="call-outline"></ion-icon></a>
          <div class="flex flex-col text-xs">
            <p class="text-gray-500 hidden">Call Anytime</p>
            <p class="font-bold">+628212276488</p>
          </div>
        </div>
        <div class="flex flex-col items-center">
          <a class="text-xl text-green-600"><ion-icon name="mail-outline"></ion-icon></a>
          <div class="flex flex-col">
            <p class="hidden">Send Email</p>
            <p>raccolta@agriculture.co.id</p>
          </div>
        </div>
        <div class="flex flex-col items-center">
          <a class="text-xl text-green-600"><ion-icon name="location-outline"></ion-icon></a>
          <div class="flex flex-col">
            <p>Jl.Kecapi Raya No.99</p>
            <p>Cirebon, Indonesia</p>
          </div>
        </div>
      </div>
    </div>
  </nav> -->
  <nav class="hidden md:block bg-gray-400">
    <div class="max-w-screen-xl px-4 py-3 mx-auto">
      <div class="flex items-center">
        <ul class="flex flex-row font-medium mt-0 space-x-8 rtl:space-x-reverse text-sm">
          <li>
            <a href="index.php" class="text-gray-00 hover:underline" aria-current="page">Home</a>
          </li>
          <li>
            <a href="about.php" class="text-gray-00 hover:underline">About</a>
          </li>
          <li>
            <a href="Services.php" class="text-gray-00 hover:underline">Services</a>
          </li>
          <li>
            <a href="Produk.php" class="text-gray-00 hover:underline">Products</a>
          </li>
          <li>
            <a href="Projects.php" class="text-gray-00 hover:underline">Projects</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <script src="./node_modules/flowbite/dist/flowbite.min.js"></script>

</body>

</html>