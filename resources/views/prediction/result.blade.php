<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Prediksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">
<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-md p-8">
    <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">Hasil Prediksi Nilai Ujian</h2>

    <div class="text-center mb-8">
        <div class="text-8xl font-extrabold
            @if($result['predicted_score'] >= 80) text-green-500
            @elseif($result['predicted_score'] >= 70) text-blue-500
            @elseif($result['predicted_score'] >= 60) text-yellow-500
            @else text-red-500 @endif">
            {{ $result['predicted_score'] }}
        </div>
        <p class="text-gray-500 mt-2">Prediksi nilai ujian berdasarkan {{ $result['k'] }} tetangga terdekat</p>
        <div class="mt-3 inline-block px-4 py-1 rounded-full text-sm font-semibold
            @if($result['predicted_score'] >= 80) bg-green-100 text-green-700
            @elseif($result['predicted_score'] >= 70) bg-blue-100 text-blue-700
            @elseif($result['predicted_score'] >= 60) bg-yellow-100 text-yellow-700
            @else bg-red-100 text-red-700 @endif">
            @if($result['predicted_score'] >= 80) Sangat Baik
            @elseif($result['predicted_score'] >= 70) Baik
            @elseif($result['predicted_score'] >= 60) Cukup
            @else Perlu Ditingkatkan @endif
        </div>
    </div>

    <div>
        <h4 class="font-semibold text-gray-700 mb-3">Detail {{ $result['k'] }} Tetangga Terdekat:</h4>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border rounded-xl overflow-hidden">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-4 py-2">#</th>
                        <th class="px-4 py-2">Jarak</th>
                        <th class="px-4 py-2">Nilai Ujian</th>
                        <th class="px-4 py-2">Jam Belajar</th>
                        <th class="px-4 py-2">Motivasi</th>
                        <th class="px-4 py-2">Stres</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($result['neighbors'] as $i => $neighbor)
                        <tr class="{{ $i % 2 == 0 ? 'bg-white' : 'bg-gray-50' }}">
                            <td class="px-4 py-2">{{ $i + 1 }}</td>
                            <td class="px-4 py-2">{{ number_format($neighbor['distance'], 4) }}</td>
                            <td class="px-4 py-2 font-semibold
                                @if($neighbor['exam_score'] >= 80) text-green-600
                                @elseif($neighbor['exam_score'] >= 70) text-blue-600
                                @elseif($neighbor['exam_score'] >= 60) text-yellow-600
                                @else text-red-600 @endif">
                                {{ $neighbor['exam_score'] }}
                            </td>
                            <td class="px-4 py-2">{{ $neighbor['data']['study_hours_per_day'] }} jam</td>
                            <td class="px-4 py-2">{{ $neighbor['data']['motivation_level'] }}/10</td>
                            <td class="px-4 py-2">{{ $neighbor['data']['stress_level'] }}/10</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('predict.index') }}"
            class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl transition">
            ← Prediksi Lagi
        </a>
    </div>
</div>
</body>
</html>