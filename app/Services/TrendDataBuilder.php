<?php

namespace App\Services;

use App\Models\PracticeResult;
use App\Models\Result;

/**
 * Builds trend data for AI suggestions
 * Analyzes previous test performance to determine trends and deltas
 */
class TrendDataBuilder
{
    /**
     * Build trend data from exam result history
     */
    public function buildExamTrendData(Result $result): array
    {
        $anchorTime = $result->submitted_at ?? $result->created_at;

        $previousResults = Result::query()
            ->where('user_id', $result->user_id)
            ->whereNotNull('submitted_at')
            ->where('id', '!=', $result->id)
            ->when($anchorTime, function ($query) use ($anchorTime) {
                $query->where('submitted_at', '<', $anchorTime);
            })
            ->latest('submitted_at')
            ->limit(5)
            ->get([
                'score_total',
                'score_listening',
                'score_structure',
                'score_reading',
            ]);

        return $this->buildTrendPayload($previousResults, 'score_listening', 'score_structure', 'score_reading');
    }

    /**
     * Build trend data from practice result history
     */
    public function buildPracticeTrendData(PracticeResult $practiceResult): array
    {
        $anchorTime = $practiceResult->submitted_at ?? $practiceResult->created_at;

        $previousResults = PracticeResult::query()
            ->where('user_id', $practiceResult->user_id)
            ->whereNotNull('submitted_at')
            ->where('id', '!=', $practiceResult->id)
            ->when($anchorTime, function ($query) use ($anchorTime) {
                $query->where('submitted_at', '<', $anchorTime);
            })
            ->latest('submitted_at')
            ->limit(5)
            ->get([
                'score_total',
                'correct_listening',
                'correct_structure',
                'correct_reading',
            ]);

        return $this->buildTrendPayload($previousResults, 'correct_listening', 'correct_structure', 'correct_reading');
    }

    /**
     * Build trend payload from collection of previous results
     *
     * $listeningCol/$structureCol/$readingCol let this work for both
     * Result (score_*) and PracticeResult (correct_*) column naming.
     */
    protected function buildTrendPayload($previousResults, string $listeningCol, string $structureCol, string $readingCol): array
    {
        $previousTestsCount = $previousResults->count();

        if ($previousTestsCount === 0) {
            return [
                'previous_tests_count' => 0,
            ];
        }

        $previousSession = $previousResults->first();

        return [
            'previous_tests_count' => $previousTestsCount,
            'previous_avg_score_total' => round((float) $previousResults->avg('score_total'), 2),
            'previous_avg_listening' => round((float) $previousResults->avg($listeningCol), 2),
            'previous_avg_structure' => round((float) $previousResults->avg($structureCol), 2),
            'previous_avg_reading' => round((float) $previousResults->avg($readingCol), 2),
            'previous_session_score_total' => (float) ($previousSession->score_total ?? 0),
            'previous_session_listening' => (float) ($previousSession->{$listeningCol} ?? 0),
            'previous_session_structure' => (float) ($previousSession->{$structureCol} ?? 0),
            'previous_session_reading' => (float) ($previousSession->{$readingCol} ?? 0),
        ];
    }
}