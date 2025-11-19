<x-app-layout>

<div class="mt-10 w-full" >
    <div >
       <div class="flex items-center gap-2 ">
        <x-square/>
            <h2 class="text-2xl font-bold text-orange-500" >Featured Post</h2>
       </div>

        <div  class="grid grid-cols-1 md:grid-cols-3 gap-3 w-full  mt-16 " >
            @foreach ($featuredPosts as $post)
                <x-blog.postCard  :$post />
            @endforeach
            
          
            
        </div>

    </div>

<x-hr />

    <div class="w-full  mt-16  mb-16 " >
        <div class="flex items-center gap-2" >
                <x-square/>
                <h2 class="text-2xl font-bold text-orange-500" >More Posts</h2>
        </div>
        <div  class="grid grid-cols-1 md:grid-cols-3 gap-3 w-full  mt-16 " >

            @foreach ($morePosts as $post)
                <x-blog.postCard  :$post />
            @endforeach
            
          
            
        </div>


    </div>



</div>




</x-app-layout>


