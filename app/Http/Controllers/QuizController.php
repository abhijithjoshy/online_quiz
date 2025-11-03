<?php

namespace App\Http\Controllers;

use App\Services\TriviaService;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    protected $trivia;

    public function __construct(TriviaService $trivia)
    {
        $this->trivia = $trivia;
    }

    public function index()
    {
        return redirect()->route('quiz.categories');
    }

    public function categories()
    {
        $categories = $this->trivia->getCategories();
        return view('quiz.categories', compact('categories'));
    }

    public function start($category)
    {
        $questions = $this->trivia->getQuestions($category, 10)->toArray();
        session(['quiz_questions' => $questions, 'quiz_category' => $category, 'quiz_start' => now()]);

        return view('quiz.play', compact('questions', 'category'));
    }

    public function submit(Request $request)
    {
        $questions = session('quiz_questions');
        $category = session('quiz_category');
        $score = 0;
        $answers = [];

        foreach ($request->answers ?? [] as $qid => $userAnswer) {
            $question = collect($questions)->firstWhere('id', $qid);
            $correct = $question['correct'] === $userAnswer;
            if ($correct) $score++;
            $answers[] = [
                'question' => $question['question'],
                'user_answer' => $userAnswer,
                'correct_answer' => $question['correct'],
                'correct' => $correct
            ];
        }

        $result = QuizResult::create([
            'user_id' => Auth::id(),
            'category' => $category,
            'score' => $score,
            'total_questions' => count($questions),
            'answers' => $answers
        ]);

        session()->forget(['quiz_questions', 'quiz_category', 'quiz_start']);

        return redirect()->route('quiz.results', $result->id);
    }

    public function results($id)
    {
        $result = QuizResult::with('user')->findOrFail($id);
        if ($result->user_id !== Auth::id()) {
            abort(403);
        }

        return view('quiz.results', compact('result'));
    }
}