<?php

$headers = ['nilai_midterm','nilai_quiz','kehadiran','tugas_dikumpulkan','jam_belajar','motivasi','jam_tidur','sosmed_jam','pendidikan_ortu','akses_internet','grade'];

function generateGrade($data): string {
    $score = ($data['nilai_midterm'] * 0.30) + ($data['nilai_quiz'] * 0.20) + ($data['kehadiran'] * 0.15) + ($data['tugas_dikumpulkan'] / 10 * 100 * 0.10) + ($data['jam_belajar'] / 8 * 100 * 0.10) + ($data['motivasi'] / 5 * 100 * 0.15);             
    if ($score >= 80) return 'A';
    if ($score >= 70) return 'B';
    if ($score >= 55) return 'C';
    return 'D';
}

$rows = [$headers];

for ($i = 0; $i < 200; $i++) {
    $data = [
        'nilai_midterm'     => rand(40, 100),
        'nilai_quiz'        => rand(40, 100),
        'kehadiran'         => round(rand(50, 100) + (rand(0,9)/10), 1),
        'tugas_dikumpulkan' => rand(0, 10),
        'jam_belajar'       => round(rand(1, 8) + (rand(0,9)/10), 1),
        'motivasi'          => rand(1, 5),
        'jam_tidur'         => round(rand(4, 9) + (rand(0,9)/10), 1),
        'sosmed_jam'        => round(rand(0, 6) + (rand(0,9)/10), 1),
        'pendidikan_ortu'   => rand(1, 4),
        'akses_internet'    => rand(0, 1),
    ];
    $data['grade'] = generateGrade($data);
    $rows[] = array_values($data);
}

$file = fopen('storage/app/students.csv', 'w');
foreach ($rows as $row) {
    fputcsv($file, $row);
}
fclose($file);

echo "Dataset berhasil dibuat! Total: " . (count($rows) - 1) . " baris\n";