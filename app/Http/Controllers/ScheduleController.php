<?php

namespace App\Http\Controllers;

use App\Models\LanguageTest;
use App\Support\Portal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 100));
        $type = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['open', 'full', 'closed'], true)) {
            $status = '';
        }

        $testTypes = LanguageTest::query()
            ->published()
            ->select('test_type')
            ->distinct()
            ->orderBy('test_type')
            ->pluck('test_type');

        if ($type !== '' && ! $testTypes->contains($type)) {
            $type = '';
        }

        $tests = LanguageTest::query()
            ->published()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q): void {
                $query->whereLike('title', "%{$q}%")
                    ->orWhereLike('location', "%{$q}%");
            }))
            ->when($type !== '', fn ($query) => $query->where('test_type', $type))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->paginate(6)
            ->withQueryString();

        return view('schedules.index', [
            'tests' => $tests,
            'testTypes' => $testTypes,
            'filters' => compact('q', 'type', 'status'),
        ]);
    }

    public function show(string $slug): View
    {
        $test = LanguageTest::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('schedules.show', [
            'test' => $test,
            'paymentTerms' => Portal::lines(Portal::setting('payment_terms')),
        ]);
    }
}
