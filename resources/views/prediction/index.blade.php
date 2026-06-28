<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediksi Nilai Ujian</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg:#EEF4F6;
            --surface:#FFFFFF;
            --surface-2:#F4F8FA;
            --violet:#6C8EF5;
            --cyan:#36B8B0;
            --text:#1E2D38;
            --muted:#7C8C97;
            --border:#DCE6EA;
        }
        body{
            font-family:'Inter',sans-serif;
            background-color:var(--bg);
            color:var(--text);
            background-image:radial-gradient(circle, rgba(108,142,245,0.08) 1px, transparent 1px);
            background-size:22px 22px;
        }
        .font-display{ font-family:'Space Grotesk',sans-serif; }
        .font-mono{ font-family:'JetBrains Mono',monospace; }

        .field{
            transition:border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
            background:var(--surface-2);
            border-color:var(--border);
            color:var(--text);
        }
        .field:hover{ border-color:#3A4364; }
        .field:focus{
            outline:none;
            border-color:var(--violet);
            box-shadow:0 0 0 3px rgba(108,142,245,0.20);
        }
        .field::placeholder{ color:var(--muted); }

        select{
            -webkit-appearance:none;
            -moz-appearance:none;
            appearance:none;
        }
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button{ opacity:0.6; }

        /* Error state for any field that failed validation */
        .field.has-error{
            border-color:#E2897E !important;
            background:#FDF4F3 !important;
            box-shadow:0 0 0 3px rgba(226,137,126,0.16) !important;
        }
        .field-error-msg{
            display:none;
            align-items:center;
            gap:6px;
            margin-top:6px;
            font-size:12px;
            color:#C9655A;
        }
        .field-error-msg.is-visible{ display:flex; }

        /* Custom dropdown (replaces native <select> appearance) */
        .dd{ position:relative; }
        .dd.is-open{ z-index:50; }
        .dd-trigger{
            display:flex; align-items:center; justify-content:space-between;
            width:100%; cursor:pointer; user-select:none;
        }
        .dd-trigger-label{ text-align:left; }
        .dd-trigger-label.is-placeholder{ color:var(--muted); }
        .dd-chevron{
            flex-shrink:0; margin-left:10px;
            transition:transform .18s ease;
            color:var(--muted);
        }
        .dd.is-open .dd-chevron{ transform:rotate(180deg); }
        .dd.is-open .dd-trigger{
            border-color:var(--violet);
            box-shadow:0 0 0 3px rgba(108,142,245,0.20);
        }

        .dd-menu{
            position:absolute;
            top:calc(100% + 6px);
            left:0; right:0;
            z-index:50;
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:12px;
            box-shadow:0 12px 28px rgba(30,45,56,0.12), 0 2px 8px rgba(30,45,56,0.06);
            padding:6px;
            max-height:240px;
            overflow-y:auto;
            opacity:0;
            transform:translateY(-4px) scale(0.98);
            pointer-events:none;
            transition:opacity .14s ease, transform .14s ease;
        }
        .dd.is-open .dd-menu{
            opacity:1;
            transform:translateY(0) scale(1);
            pointer-events:auto;
        }
        .dd-option{
            display:flex; align-items:center; justify-content:space-between;
            padding:8px 10px;
            border-radius:8px;
            font-size:14px;
            color:var(--text);
            cursor:pointer;
            transition:background-color .12s ease;
        }
        .dd-option:hover, .dd-option.is-focused{
            background:var(--surface-2);
        }
        .dd-option.is-selected{
            color:var(--violet);
            font-weight:600;
        }
        .dd-option-check{
            color:var(--cyan);
            flex-shrink:0;
            opacity:0;
        }
        .dd-option.is-selected .dd-option-check{ opacity:1; }

        .panel{
            scroll-margin-top:24px;
            position:relative;
        }
        .panel::before{
            content:"";
            position:absolute;
            top:0; left:0; bottom:0;
            width:3px;
            border-radius:3px;
            background:var(--border);
            transition:background .3s ease, box-shadow .3s ease;
        }
        .panel.is-active::before{
            background:linear-gradient(180deg, var(--violet), var(--cyan));
            box-shadow:0 0 14px rgba(108,142,245,0.45);
        }

        /* Feature-vector rail */
        .rail-track{ position:relative; width:6px; border-radius:999px; background:var(--border); }
        .rail-fill{
            position:absolute; left:0; width:100%; border-radius:999px;
            background:var(--border);
            transition:background-color .3s ease, box-shadow .3s ease;
        }
        .rail-fill.is-active{
            background:linear-gradient(180deg, var(--violet), var(--cyan));
            box-shadow:0 0 10px rgba(54,184,176,0.45);
        }
        .rail-label{
            position:absolute; left:50%; transform:translate(-50%,-50%);
            font-size:10px; letter-spacing:0.08em; color:var(--muted);
            transition:color .3s ease;
        }
        .rail-label.is-active{ color:var(--cyan); }

        .progress-dot{ transition:background-color .3s ease; }
        .progress-label{ transition:color .3s ease; }

        .glow-dot{
            box-shadow:0 0 0 4px rgba(108,142,245,0.10);
        }

        @media (prefers-reduced-motion: reduce){
            *{ transition:none !important; animation:none !important; }
        }
    </style>
</head>
<body class="min-h-screen">

<div class="max-w-7xl mx-auto px-5 md:px-10 py-10 md:py-14">

    {{-- HERO / MASTHEAD --}}
    <div class="grid grid-cols-1 lg:grid-cols-[1.3fr_1fr] gap-8 mb-12 md:mb-16 items-stretch">

        <div class="rounded-2xl p-7 md:p-9 flex flex-col justify-center" style="background:var(--surface); border:1px solid var(--border)">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-1.5 h-1.5 rounded-full" style="background:var(--cyan)"></span>
                <p class="font-mono text-xs tracking-widest uppercase" style="color:var(--cyan)">Model Diagnostik &middot; KNN Regression</p>
            </div>
            <h1 class="font-display text-3xl md:text-[2.5rem] font-semibold leading-[1.1] mb-3" style="color:var(--text)">
                Prediksi Nilai Ujian Mahasiswa
            </h1>
            <p class="text-sm md:text-[15px] leading-relaxed max-w-xl" style="color:var(--muted)">
                Model ini membandingkan profil kamu dengan
                <span class="font-mono" style="color:var(--text)">{{ $total_data }}</span>
                data mahasiswa lain, lalu mengambil rata-rata nilai ujian dari tetangga terdekat &mdash;
                mahasiswa dengan kebiasaan dan kondisi paling mirip denganmu.
            </p>
        </div>

        {{-- How it works mini diagram --}}
        <div class="rounded-2xl p-7 md:p-9 flex flex-col" style="background:var(--surface); border:1px solid var(--border)">
            <p class="font-mono text-[11px] tracking-widest uppercase mb-5" style="color:var(--muted)">Cara Kerja</p>
            <div class="flex items-center justify-between flex-1">
                <div class="flex flex-col items-center gap-2">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center glow-dot" style="background:var(--surface-2); border:1px solid var(--border)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--violet)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4"></path><circle cx="12" cy="12" r="9"></circle></svg>
                    </div>
                    <p class="text-[11px] text-center leading-tight" style="color:var(--muted)">Input<br>profilmu</p>
                </div>

                <svg width="28" height="12" viewBox="0 0 28 12" fill="none" class="shrink-0 mx-1"><line x1="0" y1="6" x2="22" y2="6" stroke="var(--border)" stroke-width="1.5"></line><polyline points="17 1 22 6 17 11" stroke="var(--border)" stroke-width="1.5" fill="none"></polyline></svg>

                <div class="flex flex-col items-center gap-2">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center glow-dot" style="background:var(--surface-2); border:1px solid var(--border)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--cyan)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="2.5"></circle><circle cx="18" cy="6" r="2.5"></circle><circle cx="12" cy="16" r="2.5"></circle><circle cx="12" cy="12" r="1.2" fill="var(--cyan)"></circle></svg>
                    </div>
                    <p class="text-[11px] text-center leading-tight" style="color:var(--muted)">Cari K<br>tetangga</p>
                </div>

                <svg width="28" height="12" viewBox="0 0 28 12" fill="none" class="shrink-0 mx-1"><line x1="0" y1="6" x2="22" y2="6" stroke="var(--border)" stroke-width="1.5"></line><polyline points="17 1 22 6 17 11" stroke="var(--border)" stroke-width="1.5" fill="none"></polyline></svg>

                <div class="flex flex-col items-center gap-2">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center glow-dot" style="background:var(--surface-2); border:1px solid var(--border)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--violet)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17h2v4H3zM7 13h2v8H7zM11 9h2v12h-2zM15 5h2v16h-2z"></path></svg>
                    </div>
                    <p class="text-[11px] text-center leading-tight" style="color:var(--muted)">Rata-rata<br>nilai</p>
                </div>
            </div>
            <div class="mt-6 pt-5 flex items-center justify-between" style="border-top:1px solid var(--border)">
                <span class="font-mono text-xs" style="color:var(--muted)">Parameter K</span>
                <span class="font-mono text-xs px-2.5 py-1 rounded-md" style="background:var(--surface-2); color:var(--cyan); border:1px solid var(--border)">k = 45</span>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('predict.submit') }}" id="predict-form">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-[56px_1fr_240px] gap-8 md:gap-10">

            {{-- LEFT: feature-vector rail --}}
            <div class="hidden lg:block">
                <div class="sticky top-10 flex flex-col items-center">
                    <p class="font-mono text-[10px] tracking-widest uppercase mb-4" style="color:var(--muted)">Vektor</p>
                    <div class="rail-track" style="height:440px;">
                        <div class="rail-fill is-active" data-segment="1" style="top:0%; height:25%;"></div>
                        <div class="rail-fill" data-segment="2" style="top:25%; height:25%;"></div>
                        <div class="rail-fill" data-segment="3" style="top:50%; height:25%;"></div>
                        <div class="rail-fill" data-segment="4" style="top:75%; height:25%;"></div>

                        <span class="rail-label is-active" data-label="1" style="top:12.5%;">01</span>
                        <span class="rail-label" data-label="2" style="top:37.5%;">02</span>
                        <span class="rail-label" data-label="3" style="top:62.5%;">03</span>
                        <span class="rail-label" data-label="4" style="top:87.5%;">04</span>
                    </div>
                </div>
            </div>

            {{-- CENTER: form panels --}}
            <div class="flex flex-col gap-6">

                {{-- PANEL 01 — Data Pribadi --}}
                <section class="panel is-active rounded-2xl pl-7 pr-6 md:pl-9 md:pr-7 py-6 md:py-7" style="background:var(--surface); border:1px solid var(--border)" data-panel="1">
                    <div class="flex items-center gap-3 mb-6 pb-4" style="border-bottom:1px solid var(--border)">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background:rgba(108,142,245,0.12)">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--violet)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"></circle><path d="M4 20c0-4 3.5-7 8-7s8 3 8 7"></path></svg>
                        </div>
                        <div>
                            <p class="font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">01 &middot; Identitas</p>
                            <h3 class="font-display text-lg font-semibold" style="color:var(--text)">Data Pribadi</h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Usia <span class="font-mono text-xs" style="color:var(--muted)">(16&ndash;28)</span></label>
                            <input type="number" name="age" min="16" max="28" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Jenis Kelamin</label>
                            <select name="gender" required class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                                <option value="Male">Laki-laki</option>
                                <option value="Female">Perempuan</option>
                                <option value="Other">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Jurusan</label>
                            <select name="major" required class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                                <option value="Arts">Seni</option>
                                <option value="Biology">Biologi</option>
                                <option value="Business">Bisnis</option>
                                <option value="Computer Science">Ilmu Komputer</option>
                                <option value="Engineering">Teknik</option>
                                <option value="Psychology">Psikologi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Kerja Paruh Waktu</label>
                            <select name="part_time_job" required class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                                <option value="No">Tidak</option>
                                <option value="Yes">Ya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Pendidikan Orang Tua</label>
                            <select name="parental_education_level" required class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                                <option value="High School">SMA</option>
                                <option value="Some College">D3</option>
                                <option value="Bachelor">S1</option>
                                <option value="Master">S2</option>
                                <option value="PhD">S3</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Penghasilan Keluarga</label>
                            <select name="family_income_range" required class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                                <option value="Low">Rendah</option>
                                <option value="Medium">Menengah</option>
                                <option value="High">Tinggi</option>
                            </select>
                        </div>
                    </div>
                </section>

                {{-- PANEL 02 — Kebiasaan Belajar --}}
                <section class="panel rounded-2xl pl-7 pr-6 md:pl-9 md:pr-7 py-6 md:py-7" style="background:var(--surface); border:1px solid var(--border)" data-panel="2">
                    <div class="flex items-center gap-3 mb-6 pb-4" style="border-bottom:1px solid var(--border)">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background:rgba(108,142,245,0.12)">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--violet)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                        </div>
                        <div>
                            <p class="font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">02 &middot; Akademik</p>
                            <h3 class="font-display text-lg font-semibold" style="color:var(--text)">Kebiasaan Belajar</h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Jam Belajar per Hari <span class="font-mono text-xs" style="color:var(--muted)">(0&ndash;12)</span></label>
                            <input type="number" name="study_hours_per_day" min="0" max="12" step="0.5" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Kehadiran % <span class="font-mono text-xs" style="color:var(--muted)">(40&ndash;100)</span></label>
                            <input type="number" name="attendance_percentage" min="40" max="100" step="0.1" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Lingkungan Belajar</label>
                            <select name="study_environment" required class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                                <option value="Quiet Room">Ruang Tenang</option>
                                <option value="Library">Perpustakaan</option>
                                <option value="Dorm">Asrama</option>
                                <option value="Cafe">Kafe</option>
                                <option value="Co-Learning Group">Belajar Kelompok</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Gaya Belajar</label>
                            <select name="learning_style" required class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                                <option value="Visual">Visual</option>
                                <option value="Auditory">Audio</option>
                                <option value="Reading">Membaca</option>
                                <option value="Kinesthetic">Kinestetik</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Akses Bimbingan Belajar</label>
                            <select name="access_to_tutoring" required class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                                <option value="Yes">Ada</option>
                                <option value="No">Tidak Ada</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Ekstrakurikuler</label>
                            <select name="extracurricular_participation" required class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                                <option value="Yes">Ya</option>
                                <option value="No">Tidak</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Manajemen Waktu <span class="font-mono text-xs" style="color:var(--muted)">(1&ndash;10)</span></label>
                            <input type="number" name="time_management_score" min="1" max="10" step="0.5" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Motivasi <span class="font-mono text-xs" style="color:var(--muted)">(1&ndash;10)</span></label>
                            <input type="number" name="motivation_level" min="1" max="10" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                    </div>
                </section>

                {{-- PANEL 03 — Kondisi Psikologis & Kesehatan --}}
                <section class="panel rounded-2xl pl-7 pr-6 md:pl-9 md:pr-7 py-6 md:py-7" style="background:var(--surface); border:1px solid var(--border)" data-panel="3">
                    <div class="flex items-center gap-3 mb-6 pb-4" style="border-bottom:1px solid var(--border)">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background:rgba(108,142,245,0.12)">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--violet)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21l7.78-7.55 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                        </div>
                        <div>
                            <p class="font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">03 &middot; Kondisi</p>
                            <h3 class="font-display text-lg font-semibold" style="color:var(--text)">Psikologis &amp; Kesehatan</h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Jam Tidur per Hari <span class="font-mono text-xs" style="color:var(--muted)">(4&ndash;12)</span></label>
                            <input type="number" name="sleep_hours" min="4" max="12" step="0.5" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Tingkat Stres <span class="font-mono text-xs" style="color:var(--muted)">(1&ndash;10)</span></label>
                            <input type="number" name="stress_level" min="1" max="10" step="0.5" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Kecemasan Ujian <span class="font-mono text-xs" style="color:var(--muted)">(5&ndash;10)</span></label>
                            <input type="number" name="exam_anxiety_score" min="5" max="10" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Kesehatan Mental <span class="font-mono text-xs" style="color:var(--muted)">(1&ndash;10)</span></label>
                            <input type="number" name="mental_health_rating" min="1" max="10" step="0.5" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Frekuensi Olahraga per Minggu <span class="font-mono text-xs" style="color:var(--muted)">(0&ndash;7)</span></label>
                            <input type="number" name="exercise_frequency" min="0" max="7" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Kualitas Makan</label>
                            <select name="diet_quality" required class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                                <option value="Good">Baik</option>
                                <option value="Fair">Cukup</option>
                                <option value="Poor">Buruk</option>
                            </select>
                        </div>
                    </div>
                </section>

                {{-- PANEL 04 — Teknologi & Sosial --}}
                <section class="panel rounded-2xl pl-7 pr-6 md:pl-9 md:pr-7 py-6 md:py-7" style="background:var(--surface); border:1px solid var(--border)" data-panel="4">
                    <div class="flex items-center gap-3 mb-6 pb-4" style="border-bottom:1px solid var(--border)">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background:rgba(108,142,245,0.12)">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--violet)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                        </div>
                        <div>
                            <p class="font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">04 &middot; Digital</p>
                            <h3 class="font-display text-lg font-semibold" style="color:var(--text)">Teknologi &amp; Sosial</h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Jam Media Sosial per Hari <span class="font-mono text-xs" style="color:var(--muted)">(0&ndash;5)</span></label>
                            <input type="number" name="social_media_hours" min="0" max="5" step="0.5" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Jam Netflix per Hari <span class="font-mono text-xs" style="color:var(--muted)">(0&ndash;4)</span></label>
                            <input type="number" name="netflix_hours" min="0" max="4" step="0.5" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Total Screen Time per Hari <span class="font-mono text-xs" style="color:var(--muted)">(0&ndash;21)</span></label>
                            <input type="number" name="screen_time" min="0" max="21" step="0.5" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Aktivitas Sosial <span class="font-mono text-xs" style="color:var(--muted)">(0&ndash;5)</span></label>
                            <input type="number" name="social_activity" min="0" max="5" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Kualitas Internet</label>
                            <select name="internet_quality" required class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                                <option value="High">Tinggi</option>
                                <option value="Medium">Sedang</option>
                                <option value="Low">Rendah</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1.5" style="color:var(--text)">Dukungan Orang Tua <span class="font-mono text-xs" style="color:var(--muted)">(1&ndash;10)</span></label>
                            <input type="number" name="parental_support_level" min="1" max="10" required
                                class="field w-full border rounded-lg px-3.5 py-2.5 text-sm">
                        </div>
                    </div>
                </section>

                {{-- Submit (mobile/tablet inline; desktop uses the right rail button instead) --}}
                <div class="flex lg:hidden items-center justify-between gap-4 pt-2">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 font-semibold text-sm px-7 py-3.5 rounded-xl transition-colors"
                        style="background:linear-gradient(90deg, var(--violet), var(--cyan)); color:#FFFFFF;">
                        <span>Jalankan Prediksi</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </button>
                </div>
            </div>

            {{-- RIGHT: model info + sticky submit (desktop) --}}
            <div class="hidden lg:block">
                <div class="sticky top-10 flex flex-col gap-5">

                    <div class="rounded-2xl p-5" style="background:var(--surface); border:1px solid var(--border)">
                        <p class="font-mono text-[11px] tracking-widest uppercase mb-4" style="color:var(--muted)">Info Model</p>

                        <div class="flex flex-col gap-3.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs" style="color:var(--muted)">Algoritma</span>
                                <span class="text-xs font-medium" style="color:var(--text)">KNN Regression</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs" style="color:var(--muted)">Jumlah Data</span>
                                <span class="font-mono text-xs" style="color:var(--cyan)">{{ $total_data }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs" style="color:var(--muted)">Nilai K</span>
                                <span class="font-mono text-xs" style="color:var(--cyan)">45</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs" style="color:var(--muted)">Metrik Jarak</span>
                                <span class="text-xs font-medium" style="color:var(--text)">Euclidean</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs" style="color:var(--muted)">Fitur Input</span>
                                <span class="font-mono text-xs" style="color:var(--text)">26</span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl p-5" style="background:var(--surface); border:1px solid var(--border)">
                        <p class="font-mono text-[11px] tracking-widest uppercase mb-3" style="color:var(--muted)">Progres Pengisian</p>
                        <div class="flex flex-col gap-2.5">
                            <div class="flex items-center gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full progress-dot is-active" data-progress="1" style="background:var(--cyan)"></span>
                                <span class="text-xs progress-label is-active" data-progress-label="1" style="color:var(--text)">Data Pribadi</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full progress-dot" data-progress="2" style="background:var(--border)"></span>
                                <span class="text-xs progress-label" data-progress-label="2" style="color:var(--muted)">Kebiasaan Belajar</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full progress-dot" data-progress="3" style="background:var(--border)"></span>
                                <span class="text-xs progress-label" data-progress-label="3" style="color:var(--muted)">Kondisi &amp; Kesehatan</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full progress-dot" data-progress="4" style="background:var(--border)"></span>
                                <span class="text-xs progress-label" data-progress-label="4" style="color:var(--muted)">Teknologi &amp; Sosial</span>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 font-semibold text-sm px-6 py-3.5 rounded-xl transition-opacity"
                        style="background:linear-gradient(90deg, var(--violet), var(--cyan)); color:#FFFFFF;"
                        onmouseover="this.style.opacity='0.9'"
                        onmouseout="this.style.opacity='1'">
                        <span>Jalankan Prediksi</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </button>
                    <p class="text-[11px] text-center" style="color:var(--muted)">Semua kolom wajib diisi.</p>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    (function(){
        var panels = Array.prototype.slice.call(document.querySelectorAll('[data-panel]'));
        var fills = document.querySelectorAll('.rail-fill');
        var labels = document.querySelectorAll('.rail-label');
        var progressDots = document.querySelectorAll('.progress-dot');
        var progressLabels = document.querySelectorAll('.progress-label');
        if(!panels.length) return;

        function setActive(id){
            panels.forEach(function(p){
                p.classList.toggle('is-active', p.getAttribute('data-panel') === id);
            });
            fills.forEach(function(f){
                f.classList.toggle('is-active', f.getAttribute('data-segment') === id);
            });
            labels.forEach(function(l){
                l.classList.toggle('is-active', l.getAttribute('data-label') === id);
            });
            progressDots.forEach(function(d){
                var active = d.getAttribute('data-progress') === id;
                d.classList.toggle('is-active', active);
                d.style.background = active ? 'var(--cyan)' : 'var(--border)';
            });
            progressLabels.forEach(function(l){
                var active = l.getAttribute('data-progress-label') === id;
                l.classList.toggle('is-active', active);
                l.style.color = active ? 'var(--text)' : 'var(--muted)';
            });
        }

        function updateActivePanel(){
            // Reference line: a fixed point near the upper third of the viewport.
            // Whichever panel's vertical span contains this line is the active one.
            // For the very last panel, also treat "scrolled to bottom of page" as active,
            // so segment 04 lights up even if that panel is taller than the viewport.
            var refY = window.innerHeight * 0.3;
            var atBottom = (window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 4);

            var current = panels[0].getAttribute('data-panel');

            for (var i = 0; i < panels.length; i++) {
                var rect = panels[i].getBoundingClientRect();
                if (rect.top <= refY && rect.bottom > refY) {
                    current = panels[i].getAttribute('data-panel');
                    break;
                }
                if (rect.top <= refY) {
                    current = panels[i].getAttribute('data-panel');
                }
            }

            if (atBottom) {
                current = panels[panels.length - 1].getAttribute('data-panel');
            }

            setActive(current);
        }

        var ticking = false;
        function onScroll(){
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(function(){
                    updateActivePanel();
                    ticking = false;
                });
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll);
        updateActivePanel();
    })();
</script>

<script>
    // ---- Custom dropdown: upgrades every <select class="field"> into a styled listbox ----
    (function(){
        var selects = document.querySelectorAll('select.field');

        selects.forEach(function(select){
            var options = Array.prototype.slice.call(select.options);
            var name = select.getAttribute('name');
            var isRequired = select.hasAttribute('required');

            var wrapper = document.createElement('div');
            wrapper.className = 'dd';

            var trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'field dd-trigger w-full border rounded-lg px-3.5 py-2.5 text-sm';

            var labelSpan = document.createElement('span');
            labelSpan.className = 'dd-trigger-label';

            var chevron = document.createElement('span');
            chevron.className = 'dd-chevron';
            chevron.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>';

            trigger.appendChild(labelSpan);
            trigger.appendChild(chevron);

            var menu = document.createElement('div');
            menu.className = 'dd-menu';
            menu.setAttribute('role', 'listbox');

            var optionEls = [];
            options.forEach(function(opt){
                var optEl = document.createElement('div');
                optEl.className = 'dd-option';
                optEl.setAttribute('role', 'option');
                optEl.setAttribute('data-value', opt.value);

                var textSpan = document.createElement('span');
                textSpan.textContent = opt.textContent;

                var check = document.createElement('span');
                check.className = 'dd-option-check';
                check.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';

                optEl.appendChild(textSpan);
                optEl.appendChild(check);
                menu.appendChild(optEl);
                optionEls.push(optEl);

                if (opt.selected || (!select.value && opt === options[0])) {
                    labelSpan.textContent = opt.textContent;
                    optEl.classList.add('is-selected');
                }

                optEl.addEventListener('click', function(){
                    select.value = opt.value;
                    labelSpan.textContent = opt.textContent;
                    labelSpan.classList.remove('is-placeholder');
                    optionEls.forEach(function(o){ o.classList.remove('is-selected'); });
                    optEl.classList.add('is-selected');
                    closeMenu();
                    trigger.classList.remove('has-error');
                    var errMsg = wrapper.parentElement.querySelector('.field-error-msg');
                    if (errMsg) errMsg.classList.remove('is-visible');
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                });
            });

            wrapper.appendChild(trigger);
            wrapper.appendChild(menu);

            // Hide the native select but keep it in the DOM for form submission.
            select.style.position = 'absolute';
            select.style.opacity = '0';
            select.style.pointerEvents = 'none';
            select.style.width = '1px';
            select.style.height = '1px';
            select.tabIndex = -1;

            select.parentNode.insertBefore(wrapper, select);
            wrapper.appendChild(select);

            function closeMenu(){
                wrapper.classList.remove('is-open');
            }
            function openMenu(){
                document.querySelectorAll('.dd.is-open').forEach(function(d){
                    if (d !== wrapper) d.classList.remove('is-open');
                });
                wrapper.classList.add('is-open');
            }

            trigger.addEventListener('click', function(e){
                e.stopPropagation();
                if (wrapper.classList.contains('is-open')) {
                    closeMenu();
                } else {
                    openMenu();
                }
            });

            // expose a programmatic "mark error" hook used by the validation script below
            wrapper.markFieldError = function(){
                trigger.classList.add('has-error');
            };
            wrapper.clearFieldError = function(){
                trigger.classList.remove('has-error');
            };
            select._ddWrapper = wrapper;
        });

        document.addEventListener('click', function(){
            document.querySelectorAll('.dd.is-open').forEach(function(d){ d.classList.remove('is-open'); });
        });
        document.addEventListener('keydown', function(e){
            if (e.key === 'Escape') {
                document.querySelectorAll('.dd.is-open').forEach(function(d){ d.classList.remove('is-open'); });
            }
        });
    })();
</script>

<script>
    // ---- Custom validation: replaces the native browser tooltip with inline messages ----
    (function(){
        var form = document.getElementById('predict-form');
        if (!form) return;

        function fieldContainer(field){
            // The wrapping <div> that holds label + field, where we append the error message.
            return field.closest('div');
        }

        function ensureErrorMsg(container, text){
            var msg = container.querySelector('.field-error-msg');
            if (!msg) {
                msg = document.createElement('p');
                msg.className = 'field-error-msg';
                msg.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><line x1="12" y1="8" x2="12" y2="13"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg><span></span>';
                container.appendChild(msg);
            }
            msg.querySelector('span').textContent = text;
            return msg;
        }

        function showError(field, text){
            var container = fieldContainer(field);
            var msg = ensureErrorMsg(container, text);
            msg.classList.add('is-visible');

            if (field.tagName === 'SELECT' && field._ddWrapper) {
                field._ddWrapper.markFieldError();
            } else {
                field.classList.add('has-error');
            }
        }

        function clearError(field){
            var container = fieldContainer(field);
            var msg = container.querySelector('.field-error-msg');
            if (msg) msg.classList.remove('is-visible');

            if (field.tagName === 'SELECT' && field._ddWrapper) {
                field._ddWrapper.clearFieldError();
            } else {
                field.classList.remove('has-error');
            }
        }

        function validateField(field){
            if (!field.checkValidity()) {
                var text = 'Kolom ini wajib diisi.';
                if (field.validity.rangeUnderflow || field.validity.rangeOverflow) {
                    text = 'Nilai harus antara ' + field.min + ' dan ' + field.max + '.';
                } else if (field.validity.valueMissing) {
                    text = 'Kolom ini wajib diisi.';
                }
                showError(field, text);
                return false;
            }
            clearError(field);
            return true;
        }

        var fields = form.querySelectorAll('input[required], select[required]');
        fields.forEach(function(field){
            field.addEventListener('blur', function(){ validateField(field); });
            field.addEventListener('change', function(){ validateField(field); });
            field.addEventListener('input', function(){
                if (field.classList.contains('has-error') || (field._ddWrapper && field._ddWrapper.querySelector('.has-error'))) {
                    validateField(field);
                }
            });
        });

        form.addEventListener('submit', function(e){
            var allValid = true;
            var firstInvalid = null;

            fields.forEach(function(field){
                var ok = validateField(field);
                if (!ok) {
                    allValid = false;
                    if (!firstInvalid) firstInvalid = field;
                }
            });

            if (!allValid) {
                e.preventDefault();
                if (firstInvalid) {
                    var panel = firstInvalid.closest('.panel');
                    if (panel) panel.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    })();
</script>
</body>
</html>