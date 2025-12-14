<?php

namespace Modules\SC\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\SC\Entities\People;

class PeopleController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $q = People::query();

        if ($request->boolean('withTrashed')) {
            $q->withTrashed();
        }

        if ($term = $request->get('search')) {
            $q->where(function ($qq) use ($term) {
                $qq->where('first_name', 'like', "%{$term}%")
                    ->orWhere('first_last_name', 'like', "%{$term}%")
                    ->orWhere('second_last_name', 'like', "%{$term}%");
            });
        }

        if ($doc = $request->get('document')) {
            $q->where('document_number', 'like', "%{$doc}%");
        }

        $people = $q->latest()->paginate($request->integer('per_page', 15));

        return response()->json([
            'data' => $people->items(),
            'meta' => [
                'current_page' => $people->currentPage(),
                'per_page' => $people->perPage(),
                'total' => $people->total(),
                'last_page' => $people->lastPage(),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('sc::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('sc::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('sc::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
