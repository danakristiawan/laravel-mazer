<?php

namespace App\Http\Controllers;

use App\Models\Example;
use Illuminate\Http\Request;

class ExampleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('examples.index', [
            'examples' => Example::latest()->paginate(3),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('examples.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Example::create($request->all());

        return redirect()
            ->route('examples.index')
            ->withSuccess('New example is added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Example $example)
    {
        return view('examples.show', [
            'example' => $example,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Example $example)
    {
        return view('examples.edit', [
            'example' => $example,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Example $example)
    {
        $example->update($request->all());

         return redirect()
            ->route('examples.index')
            ->withSuccess('New example is updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Example $example)
    {
        $example->delete();

        return redirect()
            ->route('examples.index')
            ->withSuccess('example is deleted successfully.');
    }
}
