<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post; 
use App\Http\Requests\StorePostRequest; 
use App\Http\Requests\StorePostWithAttachmentsRequest;
use App\Services\FileService;

class PostController extends Controller
{
    public function store(StorePostWithAttachmentsRequest $request, FileService $fileService)
    {
        $post = auth()->user()->posts()->create($request->validated());

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $fileService->storeAttachment($file, $post->id);
            }
        }

        return redirect()->route('dashboard')->with('success', 'Post y archivos guardados exitosamente');
    }

    public function update(StorePostRequest $request, Post $post)
    {
        // Se ejecuta la Policy para autorizar que el usuario pueda editar este post
        \Gate::authorize('update', $post); 

        // Actualizamos los datos del post usando la información ya validada
        $post->update($request->validated());
        
        // Sincronizamos las etiquetas (elimina las que ya no están y agrega las nuevas)
        $post->tags()->sync($request->tags);

        return redirect()->route('dashboard')->with('success', 'Post actualizado');
    }
}