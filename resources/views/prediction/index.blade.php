<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Prediksi Nilai Ujian</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-10">
<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-md p-8">
    <h2 class="text-2xl font-bold text-center text-blue-700 mb-1">Prediksi Nilai Ujian Mahasiswa</h2>
    <p class="text-center text-gray-400 text-sm mb-6">Model KNN Regression — Dataset: {{ $total_data }} data</p>

    <form method="POST" action="{{ route('predict.submit') }}">
        @csrf

        <h3 class="text-lg font-semibold text-gray-700 mb-3 border-b pb-1">👤 Data Pribadi</h3>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm text-gray-600">Usia (16–28)</label>
                <input type="number" name="age" min="16" max="28" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Jenis Kelamin</label>
                <select name="gender" required class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="Male">Laki-laki</option>
                    <option value="Female">Perempuan</option>
                    <option value="Other">Lainnya</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Jurusan</label>
                <select name="major" required class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="Arts">Seni</option>
                    <option value="Biology">Biologi</option>
                    <option value="Business">Bisnis</option>
                    <option value="Computer Science">Ilmu Komputer</option>
                    <option value="Engineering">Teknik</option>
                    <option value="Psychology">Psikologi</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Kerja Paruh Waktu</label>
                <select name="part_time_job" required class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="No">Tidak</option>
                    <option value="Yes">Ya</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Pendidikan Orang Tua</label>
                <select name="parental_education_level" required class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="High School">SMA</option>
                    <option value="Some College">D3</option>
                    <option value="Bachelor">S1</option>
                    <option value="Master">S2</option>
                    <option value="PhD">S3</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Penghasilan Keluarga</label>
                <select name="family_income_range" required class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="Low">Rendah</option>
                    <option value="Medium">Menengah</option>
                    <option value="High">Tinggi</option>
                </select>
            </div>
        </div>

        <h3 class="text-lg font-semibold text-gray-700 mb-3 border-b pb-1">📚 Kebiasaan Belajar</h3>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm text-gray-600">Jam Belajar per Hari (0–12)</label>
                <input type="number" name="study_hours_per_day" min="0" max="12" step="0.5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Kehadiran % (40–100)</label>
                <input type="number" name="attendance_percentage" min="40" max="100" step="0.1" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Lingkungan Belajar</label>
                <select name="study_environment" required class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="Quiet Room">Ruang Tenang</option>
                    <option value="Library">Perpustakaan</option>
                    <option value="Dorm">Asrama</option>
                    <option value="Cafe">Kafe</option>
                    <option value="Co-Learning Group">Belajar Kelompok</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Gaya Belajar</label>
                <select name="learning_style" required class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="Visual">Visual</option>
                    <option value="Auditory">Audio</option>
                    <option value="Reading">Membaca</option>
                    <option value="Kinesthetic">Kinestetik</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Akses Bimbingan Belajar</label>
                <select name="access_to_tutoring" required class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="Yes">Ada</option>
                    <option value="No">Tidak Ada</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Ekstrakurikuler</label>
                <select name="extracurricular_participation" required class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="Yes">Ya</option>
                    <option value="No">Tidak</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Manajemen Waktu (1–10)</label>
                <input type="number" name="time_management_score" min="1" max="10" step="0.5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Motivasi (1–10)</label>
                <input type="number" name="motivation_level" min="1" max="10" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
        </div>

        <h3 class="text-lg font-semibold text-gray-700 mb-3 border-b pb-1">🧠 Kondisi Psikologis & Kesehatan</h3>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="text-sm text-gray-600">Jam Tidur per Hari (4–12)</label>
                <input type="number" name="sleep_hours" min="4" max="12" step="0.5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Tingkat Stres (1–10)</label>
                <input type="number" name="stress_level" min="1" max="10" step="0.5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Kecemasan Ujian (5–10)</label>
                <input type="number" name="exam_anxiety_score" min="5" max="10" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Kesehatan Mental (1–10)</label>
                <input type="number" name="mental_health_rating" min="1" max="10" step="0.5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Frekuensi Olahraga per Minggu (0–7)</label>
                <input type="number" name="exercise_frequency" min="0" max="7" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Kualitas Makan</label>
                <select name="diet_quality" required class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="Good">Baik</option>
                    <option value="Fair">Cukup</option>
                    <option value="Poor">Buruk</option>
                </select>
            </div>
        </div>

        <h3 class="text-lg font-semibold text-gray-700 mb-3 border-b pb-1">📱 Penggunaan Teknologi & Sosial</h3>
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="text-sm text-gray-600">Jam Media Sosial per Hari (0–5)</label>
                <input type="number" name="social_media_hours" min="0" max="5" step="0.5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Jam Netflix per Hari (0–4)</label>
                <input type="number" name="netflix_hours" min="0" max="4" step="0.5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Total Screen Time per Hari (0–21)</label>
                <input type="number" name="screen_time" min="0" max="21" step="0.5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Aktivitas Sosial (0–5)</label>
                <input type="number" name="social_activity" min="0" max="5" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="text-sm text-gray-600">Kualitas Internet</label>
                <select name="internet_quality" required class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="High">Tinggi</option>
                    <option value="Medium">Sedang</option>
                    <option value="Low">Rendah</option>
                </select>
            </div>
            <div>
                <label class="text-sm text-gray-600">Dukungan Orang Tua (1–10)</label>
                <input type="number" name="parental_support_level" min="1" max="10" required
                    class="mt-1 w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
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