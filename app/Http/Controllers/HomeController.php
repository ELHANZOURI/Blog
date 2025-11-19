<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return view('home',[
            'featuredPosts'=>Post::publishedAt()->search()->latest('published_at')->take(3)->get(),
            'morePosts'=>Post::publishedAt()->latest('published_at')->take(10)->get(),
        ]);
    }
}
