@props(['image']),'url'

<div class='hover:text-xl hover:text-gray-600 '>
<a href='$url'>
<img class='h-35 w-35 rounded-full  hover:scale-105 transition-transform duration-200' src='{{Vite::asset('resources/images/'.$image)}}'>
<h1 class="px-10 mt-2">{{$slot}}</h1>
</a>
</div>
