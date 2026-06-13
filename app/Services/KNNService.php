<?php

namespace App\Services;

class KNNService
{
    private array $dataset =[];
    private int $k;
    private array $features = ['nilai_midterm', 'nilai_quiz', 'kehadiran', 'tugas_dikumpulkan','jam_belajar', 'motivasi', 'jam_tidur', 'sosmed_jam','pendidikan_ortu', 'akses_internet'];

    public function __construct(int $k=5){
        $this->k = $k;
        $this->loadDataset();
    }

    public function loadDataset():void{
        $file = storage_path('app/students.csv');
        $rows = array_map('str_getcsv', file($file));
        $headers = array_shift($rows);

        foreach ($rows as $row) {
            $this->dataset[] = array_combine($headers, $row);
        }
    }

    private function normalize(array $input): array{
        $ranges = [
            'nilai_midterm'     => [40, 100],
            'nilai_quiz'        => [40, 100],
            'kehadiran'         => [50, 100],
            'tugas_dikumpulkan' => [0, 10],
            'jam_belajar'       => [1, 8],
            'motivasi'          => [1, 5],
            'jam_tidur'         => [4, 9],
            'sosmed_jam'        => [0, 6],
            'pendidikan_ortu'   => [1, 4],
            'akses_internet'    => [0, 1],
        ];

        $normalized = [];
        foreach ($this->features as $f) {
            [$min, $max] = $ranges[$f];
            $normalized[$f] = ($max - $min) > 0 ? ((float)$input[$f] - $min) / ($max - $min) : 0;
        }
        return $normalized;
    }

    private function euclideanDistance(array $a, array $b): float{
        $sum = 0;
        foreach ($this->features as $f) {
            $sum += pow((float)$a[$f] - (float)$b[$f], 2);
        }
        return sqrt($sum);
    }

    public function predict(array $input): array{
        $normalizedInput = $this->normalize($input);

        $distances = [];
        foreach ($this->dataset as $i => $row) {
            $normalizedRow = $this->normalize($row);
            $distances[] = [
                'distance' => $this->euclideanDistance($normalizedInput, $normalizedRow),
                'grade'    => $row['grade'],
                'data'     => $row,
            ];
        }

        usort($distances, fn($a, $b) => $a['distance'] <=> $b['distance']);

        $neighbors = array_slice($distances, 0, $this->k);

        $votes = array_count_values(array_column($neighbors, 'grade'));
        arsort($votes);
        $predictedGrade = array_key_first($votes);

        return [
            'grade'     => $predictedGrade,
            'votes'     => $votes,
            'neighbors' => $neighbors,
            'k'         => $this->k,
        ];
    }

    public function getDatasetCount(): int{
        return count($this->dataset);
    }
}
