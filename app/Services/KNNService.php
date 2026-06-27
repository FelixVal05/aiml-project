<?php

namespace App\Services;

class KNNService
{
    private array $dataset = [];
    private int $k;
    private array $numericFeatures = [
        'age', 'study_hours_per_day', 'social_media_hours', 'netflix_hours',
        'attendance_percentage', 'sleep_hours', 'exercise_frequency',
        'mental_health_rating', 'stress_level', 'social_activity',
        'screen_time', 'parental_support_level', 'motivation_level',
        'exam_anxiety_score', 'time_management_score',
    ];
    private array $categoricalFeatures = [
        'gender', 'major', 'part_time_job', 'diet_quality',
        'parental_education_level', 'internet_quality',
        'extracurricular_participation', 'study_environment',
        'access_to_tutoring', 'family_income_range', 'learning_style',
    ];
    private array $categoryMaps = [
        'gender'                      => ['Female' => 0, 'Male' => 1, 'Other' => 2],
        'major'                       => ['Arts' => 0, 'Biology' => 1, 'Business' => 2, 'Computer Science' => 3, 'Engineering' => 4, 'Psychology' => 5],
        'part_time_job'               => ['No' => 0, 'Yes' => 1],
        'diet_quality'                => ['Poor' => 0, 'Fair' => 1, 'Good' => 2],
        'parental_education_level'    => ['High School' => 0, 'Some College' => 1, 'Bachelor' => 2, 'Master' => 3, 'PhD' => 4],
        'internet_quality'            => ['Low' => 0, 'Medium' => 1, 'High' => 2],
        'extracurricular_participation' => ['No' => 0, 'Yes' => 1],
        'study_environment'           => ['Dorm' => 0, 'Cafe' => 1, 'Co-Learning Group' => 2, 'Library' => 3, 'Quiet Room' => 4],
        'access_to_tutoring'          => ['No' => 0, 'Yes' => 1],
        'family_income_range'         => ['Low' => 0, 'Medium' => 1, 'High' => 2],
        'learning_style'              => ['Auditory' => 0, 'Kinesthetic' => 1, 'Reading' => 2, 'Visual' => 3],
    ];
    private array $numericRanges = [
        'age'                    => [16, 28],
        'study_hours_per_day'    => [0, 12],
        'social_media_hours'     => [0, 5],
        'netflix_hours'          => [0, 4],
        'attendance_percentage'  => [40, 100],
        'sleep_hours'            => [4, 12],
        'exercise_frequency'     => [0, 7],
        'mental_health_rating'   => [1, 10],
        'stress_level'           => [1, 10],
        'social_activity'        => [0, 5],
        'screen_time'            => [0, 21],
        'parental_support_level' => [1, 10],
        'motivation_level'       => [1, 10],
        'exam_anxiety_score'     => [5, 10],
        'time_management_score'  => [1, 10],
    ];

    public function __construct()
    {
        $this->loadDataset();
        $this->k = (int) round(sqrt(count($this->dataset)));
    }

    public function loadDataset(): void
    {
        $file = storage_path('app/students.csv');
        $rows = array_map('str_getcsv', file($file));
        $headers = array_shift($rows);
        foreach ($rows as $row) {
            $this->dataset[] = array_combine($headers, $row);
        }
    }

    private function encodeRow(array $row): array
    {
        $encoded = [];
        foreach ($this->numericFeatures as $f) {
            [$min, $max] = $this->numericRanges[$f];
            $val = (float) ($row[$f] ?? 0);
            $encoded[$f] = ($max - $min) > 0 ? ($val - $min) / ($max - $min) : 0;
        }
        foreach ($this->categoricalFeatures as $f) {
            $val = $row[$f] ?? '';
            $map = $this->categoryMaps[$f];
            $maxVal = max($map);
            $encoded[$f] = isset($map[$val]) ? $map[$val] / $maxVal : 0;
        }
        return $encoded;
    }

    private function euclideanDistance(array $a, array $b): float
    {
        $sum = 0;
        foreach (array_keys($a) as $key) {
            $sum += pow($a[$key] - $b[$key], 2);
        }
        return sqrt($sum);
    }

    public function predict(array $input): array
    {
        $encodedInput = $this->encodeRow($input);
        $distances = [];
        foreach ($this->dataset as $row) {
            $distances[] = [
                'distance'   => $this->euclideanDistance($encodedInput, $this->encodeRow($row)),
                'exam_score' => (float) $row['exam_score'],
                'data'       => $row,
            ];
        }
        usort($distances, fn($a, $b) => $a['distance'] <=> $b['distance']);
        $neighbors = array_slice($distances, 0, $this->k);
        $avgScore = array_sum(array_column($neighbors, 'exam_score')) / $this->k;
        return [
            'predicted_score' => round($avgScore, 1),
            'neighbors'       => $neighbors,
            'k'               => $this->k,
        ];
    }

    public function getDatasetCount(): int
    {
        return count($this->dataset);
    }
}