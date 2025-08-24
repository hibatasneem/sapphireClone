<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sapphire</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
 @vite(['resources/css/app.css','resources/js/app.js'])

</head>
<body class='bg-white text-black '>
<div class='px-10'>
    <nav class='flex justify-between items-center px-3 py-4 border-b border-black/10'>
        <a href='/'>
            <img src='{{Vite::asset('resources/images/OIP.jpg')}}'>

        </a>
        <div>
            <input type='text' placeholder="what are you looking for..." class='px-4 h-15 w-150 border rounded-lg border-black hover:border-gray-800 hover:border-2 hover:text-shadow-lg'>
        </div>
    <div class='space-x-6 font-bold'>
    <a>Cart</a>
    <a>login</a>
    <a>logout</a>

</div>

</div>
  </nav>
  <section class='px-10'>

    <div class='flex justify-between items-center px-3 py-4 border-b border-black/10'>
<a class=' hover:text-gray-600 hover:text-lg'>New In</a>
<a class=' hover:text-gray-600 hover:text-lg'>Women</a>
<a class=' hover:text-gray-600 hover:text-lg'>Man</a>
<a class=' hover:text-gray-600 hover:text-lg'>Fragrances</a>
<a class=' hover:text-gray-600 hover:text-lg'>Accessories</a>

    </div>
  </section>
  <main class='mt-10 max-w-[986px] mx-auto'>
    {{$slot}}
  </main>
</body>
</html>
