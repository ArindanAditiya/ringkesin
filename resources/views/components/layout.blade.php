<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RingkesIn</title>
    
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css"rel="stylesheet"/>
    <link href={{ asset("tailwind/src/output.css") }} rel="stylesheet" />
    <style>#link { transform: translateX(0px);}</style>

  </head>
  <body class="bg-gray-200">

    {{-- main --}}
    {{ $slot }}
    
  
    <script src={{ asset("js/script.js") }}></script>
  </body>
</html>