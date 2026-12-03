<footer class="w-full bg-white text-gray-700 shadow-lg">
    <div class="container mx-auto px-4 py-8">
      <!-- Main Footer Content -->
      <div class="flex flex-col md:flex-row justify-between gap-8">
        <!-- Brand Section -->
        <div class="w-full md:w-1/2">
          <div class="mb-6">
            <h3 class="text-xl font-bold text-primaryRed">WargaKu</h3>
            <div class="h-1 w-16 bg-primaryRed mt-2 rounded-full"></div>
          </div>

          <p class="text-sm mb-6 leading-relaxed">
            WargaKu adalah platform layanan pengaduan warga Surabaya untuk
            memberikan kritik, saran, permintaan informasi, keluhan, atau
            apresiasi terhadap Pemerintah Kota Surabaya.
          </p>

          <!-- Social Media Icons with hover effects -->
          <div class="flex space-x-4 mt-4">
            <a href="https://www.facebook.com/sapawargakotasurabaya/?locale=id_ID"
               class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100 hover:bg-blue-500 hover:text-white transition-colors duration-300">
              <i class="fa-brands fa-facebook"></i>
            </a>
            <a href="https://www.youtube.com/user/MediaCenterPemkotSby"
               class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100 hover:bg-red-600 hover:text-white transition-colors duration-300">
              <i class="fa-brands fa-youtube"></i>
            </a>
            <a href="https://x.com/sapawargasby"
               class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100 hover:bg-black hover:text-white transition-colors duration-300">
              <i class="fa-brands fa-x-twitter"></i>
            </a>
            <a href="https://www.instagram.com/sapawargasby/"
               class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100 hover:bg-gradient-to-r from-purple-500 via-pink-500 to-orange-500 hover:text-white transition-colors duration-300">
              <i class="fa-brands fa-instagram"></i>
            </a>
            <a href="https://www.tiktok.com/@sapawargasby"
               class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-100 hover:bg-black hover:text-white transition-colors duration-300">
              <i class="fa-brands fa-tiktok"></i>
            </a>
          </div>
        </div>

        <!-- Contact Section -->
        <div class="w-full md:w-1/2 md:pl-8">
          <div class="mb-6">
            <h3 class="text-xl font-bold text-primaryRed">Hubungi Kami</h3>
            <div class="h-1 w-16 bg-primaryRed mt-2 rounded-full"></div>
          </div>

          <h4 class="font-semibold text-base mb-3">Pemerintah Kota Surabaya</h4>

          <div class="space-y-3">
            <div class="flex items-center">
              <div class="text-primaryRed mt-1 mr-3">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <p class="text-sm">
                Jl. Jimerto No. 25-27, Ketabang, Kec. Genteng, Kota Surabaya,
                Jawa Timur 60272
              </p>
            </div>

            <div class="flex items-center">
              <div class="text-primaryRed mr-3">
                <i class="fas fa-phone"></i>
              </div>
              <p class="text-sm">
                (031) 5312144
              </p>
            </div>

            <div class="flex items-center">
              <div class="text-primaryRed mr-3">
                <i class="fas fa-envelope"></i>
              </div>
              <p class="text-sm">
                contact@wargaku.id
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Divider -->
      <div class="border-t border-gray-200 my-6"></div>

      <!-- Bottom Copyright -->
      <div class="text-center">
        <p class="text-xs text-primaryRed">
          Copyright &copy; {{ date('Y') }} <span class="font-medium">WargaKu</span> - All rights reserved.
        </p>
      </div>
    </div>
  </footer>
