@props(['post'])
<div class="my-5" >    
        <a href="#">
            <div>
                <img class="w-full rounded-xl"   src="{{$post->image}}" alt="">
            </div>
        </a>
        <div>
            <div class="flex items-center gap-2 mt-5 mb-5" >
                <a href="#" class="bg-red-600 text-white px-5 py-1 rounded-xl text-sm" >tag</a>
                <p  class="text-gray-500 text-sm">{{$post->published_at}}</p>
            </div>
             <a href="#" class="text-xl font-bold  text-white  ">{{$post->title}}</a>
        </div>
</div>
