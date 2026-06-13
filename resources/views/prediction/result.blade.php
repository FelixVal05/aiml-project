<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Prediksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">

<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-md p-8">
    <h2 class="text-2xl font-bold text-center text-blue-700 mb-6">Hasil Prediksi Grade</h2>

    {{-- Grade Result --}}
    <div class="text-center mb-8">
        <span class="text-8xl font-extrabold
            @if($result['grade'] == 'A') text-green-500
            @elseif($result['grade'] == 'B') text-blue-500
            @elseif($result['grade'] == 'C') text-yellow-500
            @else text-red-500 @endif">
            {{ $result['grade'] }}
        </span>
        <p class="text-gray-500 mt-2">Prediksi grade berdasarkan {{ $result['k'] }} tetangga terdekat</p>
    </div>

    {{-- Voting --}}
    <div class="mb-6">
        <h4 class="font-semibold text-gray-700 mb-3">Hasil Voting:</h4>
        <div class="flex gap-3">
            @foreach($result['votes'] as $grade => $count)
                <div class="flex-1 text-center bg-gray-50 border rounded-xl py-3">
                    <div class="text-2xl font-bold text-blue-600">{{ $count }}</div>
                    <div class="text-sm text-gray-500">Grade {{ $grade }}</div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Neighbors Table --}}
    <div>
        <h4 class="font-semibold text-gray-700 mb-3">Detail {{ $result['k'] }} Tetangga Terdekat:</h4>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border rounded-xl overflow-hidden">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-4 py-2">#</th>
                        <th class="px-4 py-2">Jarak</th>
                        <th class="px-4 py-2">Grade</th>
                        <th class="px-4 py-2">Midterm</th>
                        <th class="px-4 py-2">Kehadiran</th>
                        <th class="px-4 py-2">Motivasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($result['neighbors'] as $i => $neighbor)
                        <tr class="{{ $i % 2 == 0 ? 'bg-white' : 'bg-gray-50' }}">
                            <td class="px-4 py-2">{{ $i + 1 }}</td>
                            <td class="px-4 py-2">{{ number_format($neighbor['distance'], 4) }}</td>
                            <td class="px-4 py-2 font-semibold
                                @if($neighbor['grade'] == 'A') text-green-600
                                @elseif($neighbor['grade'] == 'B') text-blue-600
                                @elseif($neighbor['grade'] == 'C') text-yellow-600
                                @else text-red-600 @endif">
                                {{ $neighbor['grade'] }}
                            </td>
                            <td class="px-4 py-2">{{ $neighbor['data']['nilai_midterm'] }}</td>
                            <td class="px-4 py-2">{{ $neighbor['data']['kehadiran'] }}</td>
                            <td class="px-4 py-2">{{ $neighbor['data']['motivasi'] }}</td>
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