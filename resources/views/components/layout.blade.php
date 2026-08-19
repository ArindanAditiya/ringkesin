<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RingkesIn - URL Shortener</title>
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- alpine --}}
    <script src="//unpkg.com/alpinejs" defer></script>
 
    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet"/>

    {{-- tailwind --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <style>
      body {
        font-family: 'Inter', sans-serif;
      }
      #link { transform: translateX(0px); }
      
      /* Smooth tab transition */
      .tab-content {
        transition: opacity 0.3s ease-in-out;
      }
    </style>
  </head>
  <body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col">

    {{-- Main Content Slot --}}
    <main class="flex-grow pt-20">
      {{ $slot }}
    </main>
    
    <script src="{{ asset('js/ui-script.js') }}"></script>
  </body>
</html>