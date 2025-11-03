<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-4">Welcome, {{ auth()->user()->name }}!</h2>
                <a href="{{ route('quiz.categories') }}" class="btn btn-primary">
                    Start Quiz
                </a>
            </div>
        </div>
    </div>
</x-app-layout>