<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Post\CreatePostRequest;
use App\Services\Post\PostService;
use App\Models\Post;

class PostController extends Controller
{
    //inyectamos los SERVICIOS en el controlador
    public function __construct(protected PostService $service)
    {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //lo metemos en $posts (plural es mejor para colecciones)
       $posts = $this->service->getAll();
        //le decimos al servicio que nos devuelva los post y pasarselos a la vista
       return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.form',['post'=> new Post()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreatePostRequest $request)
    {
        $this->service->store($request->validated());
        
        //Redirige al listado de posts y muestra un mensaje de éxito.
        return redirect()->route('posts.index')->with('message','EL DIABLAZO Post exitoso');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
