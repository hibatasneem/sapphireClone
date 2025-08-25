 <x-layout>
    <x-new-in></x-new-in>
    <x-trending></x-trending>
    <div class="grid grid-cols-4  gap-10 px-7 py-12 mt-10 ">
@foreach($product as $item)

 {{-- <pre>{{ json_encode($item, JSON_PRETTY_PRINT) }}</pre> --}}

        <x-trending-items image="item1.webp">

        <h1 class="text-sm font-semibold"> {{ $item->name }}</h1>

        <p class="text-gray-500 text-xs mt-1">{{$item->category->name}}</p>

<p class="text-gray-500 text-xs mt-1"> Price:  {{$item->price}}

        </p>
                  


 <div class="flex items-center justify-center gap-3 ">
  <p class="font-medium text-gray-500 text-xs">Price: {{$item->price}}</p>
  <x-hidden-tag>Add To Cart</x-hidden-tag>
</div>



        </x-trending-items>
    @endforeach
    </div>

</x-layout>



