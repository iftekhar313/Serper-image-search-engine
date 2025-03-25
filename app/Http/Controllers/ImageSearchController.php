<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SerperService;

class ImageSearchController extends Controller
{
    protected $serperService;

    public function __construct(SerperService $serperService)
    {
        $this->serperService = $serperService;
    }

    public function showSearchForm()
    {
        return view('image_search_results');
    }

    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:255',
        ]);

        $query = $request->input('query');
        $images = $this->serperService->searchImages($query);

        if (isset($images['error'])) {
            return view('image_search_results', ['error' => $images['error']]);
        }

        return view('image_search_results', ['images' => $images]);
    }
}
