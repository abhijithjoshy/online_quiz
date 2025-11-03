<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TriviaService
{
    protected $baseUrl = 'https://the-trivia-api.com/api/questions';

    public function getQuestions($category = null, $limit = 10)
    {
        $params = [
            'limit' => $limit,
        ];

        if ($category && $category !== 'General Knowledge') {
            $params['categories'] = strtolower(str_replace(' & ', '-', $category));
        }

        $response = Http::get($this->baseUrl, $params);

        if ($response->failed()) {
            throw new \Exception('Failed to fetch questions');
        }

        return collect($response->json())->map(function ($q) {
            return [
                'id' => $q['id'],
                'question' => $q['question'],
                'correct' => $q['correctAnswer'],
                'options' => [...$q['incorrectAnswers'], $q['correctAnswer']],
                'category' => $q['category'],
            ];
        })->shuffle()->map(function ($q) {
            shuffle($q['options']);
            return $q;
        });
    }

    public function getCategories()
    {
        return [
            'Arts & Literature',
            'Film & TV',
            'Food & Drink',
            'General Knowledge',
            'Geography',
            'History',
            'Music',
            'Science',
            'Society & Culture',
            'Sport & Leisure',
        ];
    }
}