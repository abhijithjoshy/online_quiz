@extends('layouts.quiz')
@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="d-flex justify-between align-center mb-6">
            <span id="questionNumber" class="bg-orange-500 text-white rounded-full w-10 h-10 d-flex align-center justify-center font-bold round-span">
                1
            </span>
            <span id="timer" class="timer">0:30</span>
        </div>

        <form id="quizForm" method="POST" action="{{ route('quiz.submit') }}">
            @csrf
            @foreach($questions as $index => $q)
                <div class="question-block mb-8" data-index="{{ $index }}" style="display: {{ $index == 0 ? 'block' : 'none' }};">
                    <h3 class="text-lg font-semibold mb-6">{{ $q['question'] }}</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($q['options'] as $opt)
                            <label class="option-label"  style="margin-bottom:10px">
                                <input type="radio" name="answers[{{ $q['id'] }}]" value="{{ $opt }}" class="option-input">
                                {{ $opt }}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="text-center mt-6">
                <button type="button" id="prevBtn" class="btn btn-gray hidden" onclick="prevQuestion()">Previous</button>
                <button type="button" id="nextBtn" class="btn btn-primary" onclick="nextQuestion()">Next</button>
                <button type="submit" id="submitBtn" class="btn btn-success hidden">Submit Quiz</button>
                <button type="button" class="btn btn-gray ml-2" onclick="resetCurrentQuestion()">Reset</button>
            </div>
        </form>
    </div>

    <script>
        // Quiz variables
        let currentQuestion = 0;
        const totalQuestions = {{ count($questions) }};
        let timeLeft = 30;
        let timerInterval;

        // DOM elements
        const questionBlocks = document.querySelectorAll('.question-block');
        const questionNumberEl = document.getElementById('questionNumber');
        const timerEl = document.getElementById('timer');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');

        // Initialize quiz
        document.addEventListener('DOMContentLoaded', function() {
            showQuestion(currentQuestion);
            startTimer();
        });

        // Show specific question
        function showQuestion(index) {
            // Hide all questions
            questionBlocks.forEach(block => {
                block.style.display = 'none';
            });

            // Show current question
            questionBlocks[index].style.display = 'block';

            // Update question number
            questionNumberEl.textContent = index + 1;

            // Update navigation buttons
            prevBtn.classList.toggle('hidden', index === 0);
            nextBtn.classList.toggle('hidden', index === totalQuestions - 1);
            submitBtn.classList.toggle('hidden', index !== totalQuestions - 1);

            // Reset timer
            timeLeft = 30;
            updateTimerDisplay();
        }

        // Timer functions
        function startTimer() {
            timerInterval = setInterval(() => {
                timeLeft--;
                updateTimerDisplay();

                if (timeLeft <= 0) {
                    // Auto move to next question when time runs out
                    if (currentQuestion < totalQuestions - 1) {
                        nextQuestion();
                    } else {
                        // Submit quiz if on last question
                        document.getElementById('quizForm').submit();
                    }
                }
            }, 1000);
        }

        function updateTimerDisplay() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            timerEl.textContent = `0:${seconds.toString().padStart(2, '0')}`;
            
            // Change timer color based on time left
            if (timeLeft <= 10) {
                timerEl.style.color = '#ef4444'; // Red
                timerEl.style.background = '#fee2e2';
            } else if (timeLeft <= 20) {
                timerEl.style.color = '#f59e0b'; // Orange
                timerEl.style.background = '#fef3c7';
            } else {
                timerEl.style.color = '#7c3aed'; // Purple
                timerEl.style.background = '#fff';
            }
        }

        // Navigation functions
        function nextQuestion() {
            if (currentQuestion < totalQuestions - 1) {
                currentQuestion++;
                showQuestion(currentQuestion);
                clearInterval(timerInterval);
                startTimer();
            }
        }

        function prevQuestion() {
            if (currentQuestion > 0) {
                currentQuestion--;
                showQuestion(currentQuestion);
                clearInterval(timerInterval);
                startTimer();
            }
        }

        // Reset current question (unselect answer)
        function resetCurrentQuestion() {
            const currentBlock = questionBlocks[currentQuestion];
            const inputs = currentBlock.querySelectorAll('input[type="radio"]');
            inputs.forEach(input => input.checked = false);
        }

        // Keyboard navigation (bonus feature)
        document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowRight' || e.key === ' ') {
                e.preventDefault();
                nextQuestion();
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                prevQuestion();
            } else if (e.key === 'Enter' && currentQuestion === totalQuestions - 1) {
                e.preventDefault();
                submitBtn.click();
            }
        });

        // Prevent going back after submit
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
@endsection