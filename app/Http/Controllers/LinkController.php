<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Http\Requests\StoreLinkRequest;
use App\Http\Requests\UpdateLinkRequest;

class LinkController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('links.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLinkRequest $request)
    {
        /** @var User $user */
        $user = auth()->user();
        $user->link()
            ->create(
                $request->validated()
            );
        
        
        
        // Esse é outro jeito de fazer
        // Link::query()->create(
        //     array_merge(
        //         $request->validated(),
        //         ['user_id' => auth()->id()]
        //     )
        // );

        return to_route('dashboard');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Link $link)
    {
        $this->authorize('atualizar', $link);
        return view('links.edit', compact('link'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLinkRequest $request, Link $link)
    {
        // Jeito verboso
        // $link->link = $request->link;
        // $link->name = $request->name;
        // $link->save();

        $this->authorize('atualizar', $link);
        //Jeito mais prático
        $link->fill($request->validated())
            ->save();

        return to_route('dashboard')
            ->with('messagem','Link atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Link $link)
    {
        $this->authorize('atualizar', $link);
        
        $link->delete();

        return to_route('dashboard')
            ->with('messagem','Link deletado com sucesso!');
    }

    public function up(Link $link)
    {
        $this->authorize('atualizar', $link);
        
        $link->moveUp();

        return back();
    }

    public function down(Link $link)
    {
        $this->authorize('atualizar', $link);
        
        $link->moveDown();

        return back();
    }
}
