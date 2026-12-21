<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function profile(): View
    {
        return view('profile');
    }

    public function facilities(Request $request): View
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 100));

        $facilities = Facility::query()
            ->active()
            ->when($q !== '', fn ($query) => $query->whereLike('name', "%{$q}%"))
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        return view('facilities.index', [
            'facilities' => $facilities,
            'q' => $q,
        ]);
    }
}
