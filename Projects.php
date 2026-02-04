<?php include 'Header.php'; ?>

<!-- ====== Services Banner ====== -->
<section class="relative bg-cover bg-center bg-[url('/img/AboutBanner.png')]">
    <div class="bg-black/60 py-24 text-center text-white">
        <p class="text-gray-300 mb-2">Home / Projects</p>
        <h1 class="text-4xl font-bold">Projects</h1>
    </div>
</section>

<!-- ====== Our Services Grid ====== -->
<section class="py-16 bg-gray-50">
    <div class="w-full flex justify-center">
        <div class="grid place-items-center gap-4
                grid-cols-[repeat(auto-fit,minmax(250px,1fr))] 
                max-w-[1100px] w-full">

            <a href="ProjectsV.php" class="block">
                <div class="relative rounded-xl overflow-hidden shadow-md max-w-[250px]">
                    <img src="/img/1stProjects/projects1.png" alt="" class="w-full h-full object-cover">
                    <p class="absolute bottom-3 left-3 text-white font-semibold drop-shadow-lg">
                        Sosialisasi dan Edukasi
                    </p>
                </div>
            </a>

        </div>
    </div>

</section>



<?php include 'Footer.php'; ?>