<?php

namespace App\Http\Controllers;

use App\Support\MarkdownRenderer;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MarkdownPreviewController extends Controller
{
    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'content' => 'nullable|string|max:10000',
        ]);

        return response()->json([
            'html' => MarkdownRenderer::render(
                $validated['content'] ?? ''
            ),
        ]);
    }
}