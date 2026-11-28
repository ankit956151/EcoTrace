<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ApiDocumentationController extends Controller
{
    public function index(): View
    {
        return view('api-docs');
    }

    public function openapi(): JsonResponse
    {
        $path = base_path('docs/openapi.json');

        return response()->json(
            json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR)
        );
    }
}
