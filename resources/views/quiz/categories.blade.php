@extends('layouts.quiz')

@section('content')
    <div class="text-center">
        <h1 class="text-4xl font-bold text-white mb-8">Online Quiz</h1>
        <h2 class="text-2xl text-white mb-10">Select Quiz Type</h2>

        <div class="category-grid mt-2">
            @foreach($categories as $cat)
                <a href="{{ route('quiz.start', $cat) }}" class="category-btn">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <div class="mt-12 d-flex justify-center">
            <span class="w-2 h-2 bg-white rounded-full mx-1"></span>
            <span class="w-2 h-2 bg-white rounded-full mx-1"></span>
            <span class="w-2 h-2 bg-white rounded-full mx-1"></span>
        </div>
    </div>
@endsection