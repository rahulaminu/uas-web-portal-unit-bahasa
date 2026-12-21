<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 100));

        $programs = Program::query()
            ->active()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q): void {
                $query->whereLike('name', "%{$q}%")
                    ->orWhereLike('category', "%{$q}%");
            }))
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        return view('programs.index', [
            'programs' => $programs,
            'q' => $q,
        ]);
    }

    public function show(string $slug): View
    {
        $program = Program::query()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('programs.show', [
            'program' => $program,
        ]);
    }
}
