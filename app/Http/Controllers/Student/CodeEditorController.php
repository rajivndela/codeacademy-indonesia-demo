<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\CodeClueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CodeEditorController extends Controller
{
    public function index(Request $request, CodeClueService $clues): View
    {
        $quota = $clues->quota($request->user());

        return view('student.editor.index', compact('quota'));
    }

    public function clue(Request $request, CodeClueService $clues): JsonResponse
    {
        $data = $request->validate([
            'language' => ['required', 'in:html,css,javascript,php,python,typescript,sql,bash,dart'],
            'code' => ['required', 'string', 'max:20000'],
            'diagnostic' => ['nullable', 'string', 'max:4000'],
            'line' => ['nullable', 'integer', 'min:1', 'max:200000'],
        ]);

        $result = $clues->requestClue($request->user(), $data);
        $status = match ($result['status']) {
            'quota_exceeded' => 429,
            'context_exhausted' => 422,
            default => 200,
        };

        return response()->json($result, $status);
    }

    public function run(): JsonResponse
    {
        return response()->json([
            'status' => 'unavailable',
            'message' => 'Eksekusi server-side dinonaktifkan pada demo publik. HTML, CSS, dan JavaScript tetap dapat dicoba di preview browser.',
        ], 503);
    }
}
