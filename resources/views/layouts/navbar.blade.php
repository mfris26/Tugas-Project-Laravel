 <nav class="bg-white shadow-sm fixed top-0 inset-x-0 z-50">
     <div class="mx-auto max-w-7xl px-6 py-4 flex items-center justify-between">
         <!-- Logo -->
         <a href="/" class="text-xl font-bold tracking-tight">
             MyPortfolio
         </a>

         <!-- Menu (Desktop) -->
         <div class="hidden md:flex gap-8 text-gray-700 font-medium">
             <a href="{{ route('home') }}" class="hover:text-black">Home</a>
             <a href="{{ route('profil') }}" class="hover:text-black">About</a>
             <a href="" class="hover:text-black">Projects</a>
             <a href="" class="hover:text-black">Contact</a>
         </div>

         <!-- Hamburger Button -->
         <button id="menuBtn" class="md:hidden focus:outline-none">
             <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
             </svg>
         </button>
     </div>

     <!-- Mobile Menu -->
     <div id="mobileMenu" class="hidden md:hidden bg-white px-6 pb-4 space-y-3 text-gray-700 font-medium">
         <a href="#home" class="block">Home</a>
         <a href="#about" class="block">About</a>
         <a href="#projects" class="block">Projects</a>
         <a href="#contact" class="block">Contact</a>
     </div>
 </nav>
