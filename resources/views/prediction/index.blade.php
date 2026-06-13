<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Prediksi Grade Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">

<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-md p-8">
    <h2 class="text-2xl font-bold text-center text-blue-700 mb-1">Prediksi Grade Mahasiswa</h2>
    <p class="text-center text-gray-400 text-sm mb-6">Model KNN — Dataset: {{ $total_data }} data</p>

    <form method="POST" action="{{ route('predict.submit') }}">
        @csrf

        <h3 class="text-lg font-semibold text-gray-700 mb-3 border-b pb-1">📚 Faktor Akademik</h3>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm text-gray-600">Nilai Mid-term (0-100)</label>
                <input type="number" name="nilai_midterm" min="0" max="100" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Nilai Quiz (0-100)</label>
                <input type="number" name="nilai_quiz" min="0" max="100" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Kehadiran (%)</label>
                <input type="number" name="kehadiran" min="0" max="100" step="0.1" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Tugas Dikumpulkan (0-10)</label>
                <input type="number" name="tugas_dikumpulkan" min="0" max="10" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Jam Belajar per Hari</label>
                <input type="number" name="jam_belajar" min="0" max="8" step="0.5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
        </div>

        <h3 class="text-lg font-semibold text-gray-700 mb-3 border-b pb-1">🧠 Faktor Psikologis</h3>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm text-gray-600">Motivasi Belajar (1-5)</label>
                <select name="motivasi" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Jam Tidur per Hari</label>
                <input type="number" name="jam_tidur" min="0" max="9" step="0.5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Jam Sosmed per Hari</label>
                <input type="number" name="sosmed_jam" min="0" max="6" step="0.5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
        </div>

        <h3 class="text-lg font-semibold text-gray-700 mb-3 border-b pb-1">🏠 Faktor Sosial</h3>
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="text-sm text-gray-600">Pendidikan Orang Tua</label>
                <select name="pendidikan_ortu" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="1">SD</option>
                    <option value="2">SMP</option>
                    <option value="3">SMA</option>
                    <option value="4">S1+</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Akses Internet di Rumah</label>
                <select name="akses_internet" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="1">Ada</option>
                    <option value="0">Tidak Ada</option>
                </select>
            </div>
        </div>

        <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition">
            Prediksi Sekarang
        </button>
    </form>
</div>

</body>
</html>