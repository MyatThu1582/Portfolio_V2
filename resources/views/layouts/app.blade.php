<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Philosopher:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://kit.fontawesome.com/a2e0e6da0b.js" crossorigin="anonymous"></script>

</head>
<body class="bg-gray-950 text-white overflow-x-hidden">
  <!-- Menu Button -->
  <!-- Right-side fixed bar -->
    <div class="fixed top-0 right-0 h-full flex flex-col justify-between items-center border-l border-gray-700 bg-gray-950/40 backdrop-blur-md z-40 py-10 px-6 space-y-10">
      
      <!-- Menu Button -->
      <button id="menuBtn" class="w-7 h-7 flex flex-col justify-center items-center cursor-pointer group">
        <span id="line1" class="block w-full h-[1px] bg-white transition-all duration-300 ease-in-out"></span>
        <span id="line2" class="block w-full h-[1px] bg-white transition-all duration-300 ease-in-out mt-1.5 ms-3"></span>
        <span id="line3" class="block w-full h-[1px] bg-white transition-all duration-300 ease-in-out mt-1.5"></span>
      </button>

      <!-- Logo -->
      <div class="flex flex-col items-center space-y-2 group">
        {{-- <img src="{{ asset('images/my.jpeg') }}" alt="Neo Logo" class="w-16 h-16 object-cover rounded-full group-hover:scale-110 transition-all duration-300 ease-in-out"> --}}
        <span class="text-sm tracking-wider font-semibold text-gray-400 group-hover:text-teal-400 transition-colors duration-300">Neo</span>
      </div>

      <!-- Contact Icon with Hover Horizontal Social Bar -->
      <div class="relative group">
        <!-- Main contact icon -->
        <div class="p-3 rounded-full bg-gray-800 hover:bg-teal-500 transition-all duration-300 cursor-pointer flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white group-hover:text-gray-900 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10l-9 5-9-5V6a2 2 0 012-2h14a2 2 0 012 2v4z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10l9 5 9-5" />
          </svg>
        </div>

        <!-- Horizontal social icons bubble -->
        <div class="absolute right-0 top-1/2 -translate-y-1/2 bg-gray-800/90 backdrop-blur-xl rounded-full py-3 px-5 flex items-center space-x-5 opacity-0 scale-0 translate-x-6 group-hover:opacity-100 group-hover:scale-100 group-hover:translate-x-0 transition-all duration-500 ease-out shadow-lg border border-gray-700">
          
          <!-- GitHub -->
          <a href="https://github.com/yourusername" target="_blank" class="text-gray-300 hover:text-teal-400 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 24 24">
              <path d="M12 0a12 12 0 00-3.797 23.4c.6.113.82-.26.82-.577v-2.172c-3.338.726-4.042-1.416-4.042-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.09-.745.082-.73.082-.73 1.204.086 1.84 1.237 1.84 1.237 1.07 1.833 2.806 1.303 3.492.997.107-.775.418-1.303.762-1.604-2.665-.302-5.466-1.334-5.466-5.932 0-1.31.469-2.38 1.236-3.22-.124-.303-.536-1.523.117-3.176 0 0 1.008-.322 3.301 1.23a11.5 11.5 0 016.004 0c2.293-1.552 3.3-1.23 3.3-1.23.654 1.653.242 2.873.118 3.176.769.84 1.236 1.91 1.236 3.22 0 4.61-2.803 5.628-5.475 5.923.43.372.823 1.102.823 2.222v3.293c0 .319.219.694.825.576A12 12 0 0012 0z"/>
            </svg>
          </a>

          <!-- LinkedIn -->
          <a href="https://linkedin.com/in/yourusername" target="_blank" class="text-gray-300 hover:text-teal-400 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 24 24">
              <path d="M4.98 3a2.5 2.5 0 1 1-.002 5.002A2.5 2.5 0 0 1 4.98 3zM3 9h4v12H3zM9 9h3.6v1.713h.051c.501-.949 1.723-1.95 3.548-1.95 3.793 0 4.8 2.496 4.8 5.737V21H16v-5.333c0-1.272-.023-2.91-1.776-2.91-1.776 0-2.048 1.388-2.048 2.82V21H9V9z"/>
            </svg>
          </a>

          <!-- Instagram -->
          <a href="https://instagram.com/yourusername" target="_blank" class="text-gray-300 hover:text-teal-400 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 24 24">
              <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5A4.25 4.25 0 0 0 20.5 16.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5zm8.75 3a.75.75 0 1 1 0 1.5.75.75 0 0 1 0-1.5zm-4.25 1.25a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5zm0 1.5a3.75 3.75 0 1 0 0 7.5 3.75 3.75 0 0 0 0-7.5z"/>
            </svg>
          </a>

          <!-- Facebook -->
          <a href="https://facebook.com/yourusername" target="_blank" class="text-gray-300 hover:text-teal-400 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 24 24">
              <path d="M22 12a10 10 0 1 0-11.5 9.95v-7.05H8v-2.9h2.5V9.5c0-2.5 1.492-3.875 3.775-3.875 1.094 0 2.238.195 2.238.195v2.45h-1.262c-1.242 0-1.63.774-1.63 1.568v1.875h2.775l-.444 2.9h-2.331v7.05A10 10 0 0 0 22 12z"/>
            </svg>
          </a>

          <!-- Twitter (X) -->
          <a href="https://twitter.com/yourusername" target="_blank" class="text-gray-300 hover:text-teal-400 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 24 24">
              <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53A4.48 4.48 0 0 0 22.4.36a9.09 9.09 0 0 1-2.88 1.1A4.52 4.52 0 0 0 11 4.2a12.86 12.86 0 0 1-9.34-4.74 4.52 4.52 0 0 0 1.39 6.05 4.52 4.52 0 0 1-2.05-.56v.06a4.53 4.53 0 0 0 3.63 4.44 4.52 4.52 0 0 1-2.04.08 4.53 4.53 0 0 0 4.22 3.13A9.06 9.06 0 0 1 0 19.54 12.77 12.77 0 0 0 6.92 21c8.3 0 12.84-6.87 12.84-12.83 0-.2 0-.39-.01-.58A9.22 9.22 0 0 0 23 3z"/>
            </svg>
          </a>

          <!-- Email -->
          <a href="mailto:youremail@example.com" class="text-gray-300 hover:text-teal-400 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 24 24">
              <path d="M12 13.065L0 4.5V19.5h24V4.5l-12 8.565zm0-2.13l12-8.565H0l12 8.565z"/>
            </svg>
          </a>

        </div>
      </div>

    </div>

     <!-- Fullscreen Menu Overlay -->
     <div id="menuOverlay" class="fixed inset-0 bg-gradient-to-br from-gray-900/98 via-gray-800/95 to-gray-900/98 backdrop-blur-lg flex opacity-0 pointer-events-none transition-all duration-700 ease-out px-8 md:px-16">

      <!-- Left side: Menu links with wave hover effect -->
      <div class="min-w-1/3 flex flex-col justify-center items-start space-y-16 pl-14 md:pl-20">
      <!-- Home -->
      <a href="#home" class="group text-5xl md:text-7xl text-white inline-block">
          <span class="wave relative">
          <span>H</span><span>o</span><span>m</span><span>e</span>
          </span>
      </a>

      <!-- About -->
      <a href="#about" class="group text-5xl md:text-7xl text-white inline-block">
          <span class="wave relative">
          <span>A</span><span>b</span><span>o</span><span>u</span><span>t</span>
          </span>
      </a>

      <!-- Projects -->
      <a href="#projects" class="group text-5xl md:text-7xl text-white inline-block">
          <span class="wave relative">
          <span>P</span><span>r</span><span>o</span><span>j</span><span>e</span><span>c</span><span>t</span><span>s</span>
          </span>
      </a>
      </div>

     <!-- Right side: Photo + Resume -->
     <div class="w-2/3 flex flex-col justify-center items-center space-y-8 pr-4 md:pr-8">
         <!-- Profile Image Container -->
         <div class="bg-gray-800 p-12 relative">
             <img src="{{ asset('images/my.jpeg') }}" alt="Neo Photo" class="min-w-80 h-64 md:w-[500px] md:h-[300px] object-cover">
             <!-- Available for hire text overlay -->
               <div class="absolute top-[-30px] right-0 left-[-25px]">
                        <span class="font-bold text-lg md:text-6xl" style="font-family: 'Philosopher', sans-serif; -webkit-text-stroke: 2px rgba(255, 255, 255, 0.5); -webkit-text-fill-color: transparent; letter-spacing: 0.05em;">Available for hire</span>
               </div>
               
               <!-- Download resume text below image -->
               <div class="absolute bottom-[-10px] right-[50px]">
                         <span class="font-bold text-lg md:text-[16px]" style="letter-spacing: 0.05em;">
                             <span style="color: #6b7280;">Download My </span>
                             <span style="color: #14b8a6;">Resume</span>
                             <span style="color: #6b7280;"> Here</span>
                         </span>
               </div>
         </div>
         
     </div>
     </div>


  <!-- Page Content -->
  <main>
    @yield('content')
  </main>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const menuBtn = document.getElementById('menuBtn');
      const menuOverlay = document.getElementById('menuOverlay');
      const line1 = document.getElementById('line1');
      const line2 = document.getElementById('line2');
      const line3 = document.getElementById('line3');
      
      let isMenuOpen = false;
      
       menuBtn.addEventListener('click', function() {
         if (!isMenuOpen) {
           // Open menu
           menuOverlay.style.opacity = '1';
           menuOverlay.style.pointerEvents = 'auto';
           
           // Transform hamburger to cross
           line1.style.transform = 'rotate(45deg) translate(2px, 2px)';
           line2.style.opacity = '0';
           line3.style.transform = 'rotate(-45deg) translate(2px, -2px)';
           
           // Animate menu items entrance
           const menuItems = menuOverlay.querySelectorAll('a');
           menuItems.forEach((item, index) => {
             item.style.opacity = '0';
             item.style.transform = 'translateY(30px)';
             setTimeout(() => {
               item.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
               item.style.opacity = '1';
               item.style.transform = 'translateY(0)';
             }, index * 100 + 200);
           });
           
           isMenuOpen = true;
         } else {
           // Close menu
           menuOverlay.style.opacity = '0';
           menuOverlay.style.pointerEvents = 'none';
           
           // Transform cross back to hamburger
           line1.style.transform = 'rotate(0deg) translate(0px, 0px)';
           line2.style.opacity = '1';
           line3.style.transform = 'rotate(0deg) translate(0px, 0px)';
           
           // Reset menu items
           const menuItems = menuOverlay.querySelectorAll('a');
           menuItems.forEach(item => {
             item.style.opacity = '0';
             item.style.transform = 'translateY(30px)';
           });
           
           isMenuOpen = false;
         }
       });
      
      // Close menu when clicking on overlay links
      const menuLinks = menuOverlay.querySelectorAll('a');
      menuLinks.forEach(link => {
        link.addEventListener('click', function() {
          menuOverlay.style.opacity = '0';
          menuOverlay.style.pointerEvents = 'none';
          
          line1.style.transform = 'rotate(0deg) translate(0px, 0px)';
          line2.style.opacity = '1';
          line3.style.transform = 'rotate(0deg) translate(0px, 0px)';
          
          isMenuOpen = false;
        });
      });
    });
  </script>
</body>
</html>
