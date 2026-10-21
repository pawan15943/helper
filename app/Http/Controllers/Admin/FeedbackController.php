<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeedbackController extends Controller
{
    public function index(Request $r)
    {
        $q = Feedback::query()
            ->when($r->filled('page'), fn ($q) => $q->where('page', $r->query('page')))
            ->when(in_array($r->query('helpful'), ['0', '1'], true), fn ($q) => $q->where('helpful', $r->query('helpful') === '1'))
            ->when(in_array($r->query('status'), Feedback::STATUSES, true), fn ($q) => $q->where('status', $r->query('status')));
        return view('admin.feedback', [
            'items' => $q->latest()->paginate(30)->withQueryString(),
            'pages' => Feedback::select('page')->distinct()->orderBy('page')->pluck('page'),
            'summary' => Feedback::selectRaw('page, count(*) as n, sum(case when helpful = 1 then 1 else 0 end) as yes, sum(case when helpful = 0 then 1 else 0 end) as no')
                ->groupBy('page')->orderByDesc('n')->get(),
        ]);
    }

    public function status(Request $r, Feedback $feedback)
    {
        $d = $r->validate(['status' => ['required', Rule::in(Feedback::STATUSES)]]);
        $feedback->update($d);
        return back()->with('ok', 'Marked as '.$d['status'].'.');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();
        return back()->with('ok', 'Feedback deleted.');
    }
}
