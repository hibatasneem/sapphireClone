<section>
  <div>
    <!-- Card Item -->
    <a href="#" class="flex flex-col bg-white rounded-lg  p-2">
      <img class=" min-h-60 min-w-70 max-h-80 max-w-90 hover:scale-105 transition-transform duration-200 rounded-md"
           src="{{ Vite::asset('resources/images/'.$image) }}" alt="Product Image">
      <div class="mt-3 text-center">
       {{$slot}}
    
      </div>
    </a>

  </div>
</section>


