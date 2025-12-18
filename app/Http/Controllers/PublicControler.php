<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;


use Illuminate\Http\Request;

class PublicControler extends Controller
{
    public function home(){
    return view('welcome');
    }

    public function card_index(){
         $posts = Http::withOptions(["verify"=>false])->get('https://jsonplaceholder.typicode.com/posts')->json();
            return view("card.card-index", ["posts"=>$posts]);
    }
    public function detail_card($id){
         $post = Http::withOptions(["verify"=>false])->get('https://jsonplaceholder.typicode.com/posts'.$id)->json();
            return view("card.detail-card", ["post"=> $post]);
    }
}
