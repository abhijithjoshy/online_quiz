@extends('layouts.quiz')

@section('content')
    <div class="text-center">
        <h1 class="text-4xl font-bold text-white mb-8">Results</h1>

        <div class="max-w-4xl mx-auto">
            @foreach($result->answers as $ans)
                <div class="result-item">
                    <div class="flex-1 mr-4 text-left">
                        <p class="font-semibold">{{ \Illuminate\Support\Str::limit($ans['question'], 80) }}</p>
                    </div>
                    <div class="answer {{ $ans['correct'] ? 'bg-green-600' : 'bg-red-600' }} text-white">
                        {{ $ans['correct'] ? 'Correct' : 'Wrong' }}
                    </div>
                </div>
            @endforeach

            <div class="winner-badge">
                Winner! Score: {{ $result->score }} / {{ $result->total_questions }}
            </div>

            <a href="{{ route('quiz.categories') }}" class="btn btn-primary mt-4">Play Again</a>
        </div>
    </div>
@endsection