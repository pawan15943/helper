<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Question;
use App\Models\Service;
use Illuminate\Http\Request;

/** Inbox of visitor questions. Answer once (or link a duplicate to an existing answer) and it becomes a FAQ. */
class QuestionController extends Controller
{
    public function index(Request $r)
    {
        $status = in_array($r->query('status'), Question::STATUSES, true) ? $r->query('status') : 'new';
        $items = Question::with(['service.answers', 'answer'])
            ->where('status', $status)
            ->when($r->filled('service'), fn ($q) => $q->where('service_id', $r->query('service')))
            ->latest()->paginate(30)->withQueryString();
        $counts = Question::selectRaw('status, count(*) n')->groupBy('status')->pluck('n', 'status');
        $services = Service::whereHas('questions')->orderBy('name_en')->get(['id', 'name_en']);
        return view('admin.questions', compact('items', 'status', 'counts', 'services'));
    }

    public function answer(Request $r, Question $question)
    {
        if ($r->filled('answer_id')) {
            // duplicate of a question that already has an answer: link it, no new FAQ entry
            $a = Answer::where('service_id', $question->service_id)->findOrFail($r->integer('answer_id'));
        } else {
            $d = $r->validate([
                'question_en' => 'required|string|max:500', 'question_hi' => 'nullable|string|max:500',
                'answer_en' => 'required|string|max:5000', 'answer_hi' => 'nullable|string|max:5000',
            ]);
            $a = Answer::create($d + [
                'service_id' => $question->service_id,
                'is_published' => $r->boolean('is_published'),
                'sort' => (int) Answer::where('service_id', $question->service_id)->max('sort') + 1,
            ]);
        }
        $question->update(['status' => 'answered', 'answer_id' => $a->id]);
        ServiceController::afterAnswerSaved($a->fresh());
        return back()->with('ok', $a->is_published ? 'Answered — it is on the service page.' : 'Answer saved. Publish it from the service page when ready.');
    }

    public function status(Request $r, Question $question)
    {
        $st = $r->validate(['status' => 'required|in:'.implode(',', Question::STATUSES)])['status'];
        $question->update(['status' => $st] + ($st === 'new' ? ['answer_id' => null] : []));
        return back()->with('ok', $st === 'spam' ? 'Marked as spam.' : 'Moved back to the inbox.');
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return back()->with('ok', 'Question deleted.');
    }
}
