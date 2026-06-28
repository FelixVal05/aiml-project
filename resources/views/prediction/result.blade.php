<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Prediksi</title>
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

            /* Score bands, kept in the same cool family as the form's tokens */
            --band-great:#36B8B0;   /* cyan      — Sangat Baik */
            --band-great-bg:#E3F6F3;
            --band-good:#6C8EF5;    /* violet    — Baik */
            --band-good-bg:#EAEFFD;
            --band-mid:#D9A35C;     /* warm amber — Cukup */
            --band-mid-bg:#FBF1E2;
            --band-low:#E2897E;     /* soft coral — Perlu Ditingkatkan */
            --band-low-bg:#FDF4F3;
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

        @media (prefers-reduced-motion: reduce){
            *{ transition:none !important; animation:none !important; }
        }
    </style>
</head>
<body class="min-h-screen">

@php
    $score = $result['predicted_score'];
    if ($score >= 80) {
        $band = ['color' => 'var(--band-great)', 'bg' => 'var(--band-great-bg)', 'label' => 'Sangat Baik'];
    } elseif ($score >= 70) {
        $band = ['color' => 'var(--band-good)', 'bg' => 'var(--band-good-bg)', 'label' => 'Baik'];
    } elseif ($score >= 60) {
        $band = ['color' => 'var(--band-mid)', 'bg' => 'var(--band-mid-bg)', 'label' => 'Cukup'];
    } else {
        $band = ['color' => 'var(--band-low)', 'bg' => 'var(--band-low-bg)', 'label' => 'Perlu Ditingkatkan'];
    }

    $neighbors = $result['neighbors'];
    $totalScore = collect($neighbors)->sum('exam_score');
    $k = $result['k'];

    function bandFor($val){
        if ($val >= 80) return ['color' => 'var(--band-great)', 'bg' => 'var(--band-great-bg)'];
        if ($val >= 70) return ['color' => 'var(--band-good)', 'bg' => 'var(--band-good-bg)'];
        if ($val >= 60) return ['color' => 'var(--band-mid)', 'bg' => 'var(--band-mid-bg)'];
        return ['color' => 'var(--band-low)', 'bg' => 'var(--band-low-bg)'];
    }
@endphp

<div class="max-w-4xl mx-auto px-5 md:px-8 py-10 md:py-14">

    {{-- HERO RESULT --}}
    <div class="rounded-2xl p-7 md:p-10 mb-8" style="background:var(--surface); border:1px solid var(--border)">
        <div class="flex items-center gap-2 mb-6 justify-center">
            <span class="w-1.5 h-1.5 rounded-full" style="background:var(--cyan)"></span>
            <p class="font-mono text-xs tracking-widest uppercase" style="color:var(--cyan)">Hasil &middot; KNN Regression</p>
        </div>

        <div class="text-center mb-2">
            <div class="font-display font-bold leading-none" style="font-size:5.5rem; color:{{ $band['color'] }}">
                {{ $score }}
            </div>
            <p class="text-sm mt-3" style="color:var(--muted)">
                Prediksi nilai ujian berdasarkan
                <span class="font-mono" style="color:var(--text)">{{ $result['k'] }}</span>
                tetangga terdekat
            </p>
            <div class="mt-4 inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-semibold"
                 style="background:{{ $band['bg'] }}; color:{{ $band['color'] }}">
                {{ $band['label'] }}
            </div>
        </div>
    </div>

    {{-- KNN CALCULATION — shows exactly how the predicted score was derived --}}
    <div class="rounded-2xl p-6 md:p-7 mb-8" style="background:var(--surface); border:1px solid var(--border)">
        <div class="flex items-center gap-3 mb-5 pb-4" style="border-bottom:1px solid var(--border)">
            <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background:rgba(54,184,176,0.12)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--cyan)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17h2v4H3zM7 13h2v8H7zM11 9h2v12h-2zM15 5h2v16h-2z"></path></svg>
            </div>
            <div>
                <p class="font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">Transparansi Model</p>
                <h3 class="font-display text-lg font-semibold" style="color:var(--text)">Cara Perhitungan KNN Regression</h3>
            </div>
        </div>

        <p class="text-sm leading-relaxed mb-6" style="color:var(--muted)">
            Sistem mengurutkan seluruh data mahasiswa berdasarkan jarak (kemiripan profil) ke data kamu,
            lalu mengambil <span class="font-mono" style="color:var(--text)">{{ $k }}</span> data dengan jarak paling kecil.
            Nilai ujian prediksi didapat dari rata-rata nilai ujian {{ $k }} tetangga tersebut.
        </p>

        {{-- running formula --}}
        <div class="rounded-xl p-5 md:p-6 flex flex-col md:flex-row items-center justify-center gap-4 md:gap-6 text-center"
             style="background:var(--surface-2); border:1px solid var(--border)">

            <div>
                <p class="font-mono text-[10px] tracking-widest uppercase mb-1.5" style="color:var(--muted)">Total Nilai {{ $k }} Tetangga</p>
                <p class="font-display text-2xl font-semibold" style="color:var(--violet)">{{ number_format($totalScore, 0) }}</p>
                <p class="text-[11px] mt-1" style="color:var(--muted)">&Sigma; nilai_ujian</p>
            </div>

            <span class="font-display text-2xl shrink-0" style="color:var(--muted)">&divide;</span>

            <div>
                <p class="font-mono text-[10px] tracking-widest uppercase mb-1.5" style="color:var(--muted)">Jumlah Tetangga (K)</p>
                <p class="font-display text-2xl font-semibold" style="color:var(--text)">{{ $k }}</p>
                <p class="text-[11px] mt-1" style="color:var(--muted)">nilai K</p>
            </div>

            <span class="font-display text-2xl shrink-0" style="color:var(--muted)">=</span>

            <div>
                <p class="font-mono text-[10px] tracking-widest uppercase mb-1.5" style="color:var(--muted)">Prediksi Nilai</p>
                <p class="font-display text-2xl font-semibold" style="color:{{ $band['color'] }}">{{ $score }}</p>
                <p class="text-[11px] mt-1" style="color:var(--muted)">hasil akhir</p>
            </div>
        </div>

        <p class="text-xs mt-4 font-mono text-center" style="color:var(--muted)">
            {{ number_format($totalScore, 0) }} &divide; {{ $k }} = {{ $score }}
        </p>
    </div>

    {{-- NEIGHBORS TABLE --}}
    <div class="rounded-2xl p-6 md:p-7 mb-8" style="background:var(--surface); border:1px solid var(--border)">
        <div class="flex items-center gap-3 mb-5 pb-4" style="border-bottom:1px solid var(--border)">
            <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background:rgba(108,142,245,0.12)">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--violet)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="2.5"></circle><circle cx="18" cy="6" r="2.5"></circle><circle cx="12" cy="16" r="2.5"></circle><circle cx="12" cy="12" r="1.2" fill="var(--violet)"></circle></svg>
            </div>
            <div>
                <p class="font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">Detail Tetangga</p>
                <h3 class="font-display text-lg font-semibold" style="color:var(--text)">{{ $result['k'] }} Tetangga Terdekat</h3>
            </div>
        </div>

        <div class="overflow-x-auto -mx-2">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr style="border-bottom:1px solid var(--border)">
                        <th class="px-3 py-2.5 font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">#</th>
                        <th class="px-3 py-2.5 font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">Jarak</th>
                        <th class="px-3 py-2.5 font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">Nilai Ujian</th>
                        <th class="px-3 py-2.5 font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">Jam Belajar</th>
                        <th class="px-3 py-2.5 font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">Motivasi</th>
                        <th class="px-3 py-2.5 font-mono text-[11px] tracking-widest uppercase" style="color:var(--muted)">Stres</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($neighbors as $i => $neighbor)
                        @php $nBand = bandFor($neighbor['exam_score']); @endphp
                        <tr style="border-bottom:1px solid var(--border); background:{{ $i % 2 === 0 ? 'transparent' : 'var(--surface-2)' }}">
                            <td class="px-3 py-3 font-mono text-xs" style="color:var(--muted)">{{ $i + 1 }}</td>
                            <td class="px-3 py-3 font-mono text-xs" style="color:var(--muted)">{{ number_format($neighbor['distance'], 4) }}</td>
                            <td class="px-3 py-3">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold" style="background:{{ $nBand['bg'] }}; color:{{ $nBand['color'] }}">
                                    {{ $neighbor['exam_score'] }}
                                </span>
                            </td>
                            <td class="px-3 py-3" style="color:var(--text)">{{ $neighbor['data']['study_hours_per_day'] }} jam</td>
                            <td class="px-3 py-3" style="color:var(--text)">{{ $neighbor['data']['motivation_level'] }}/10</td>
                            <td class="px-3 py-3" style="color:var(--text)">{{ $neighbor['data']['stress_level'] }}/10</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- CTA --}}
    <div class="text-center">
        <a href="{{ route('predict.index') }}"
            class="inline-flex items-center gap-2 font-semibold text-sm px-7 py-3.5 rounded-xl transition-opacity"
            style="background:linear-gradient(90deg, var(--violet), var(--cyan)); color:#FFFFFF;"
            onmouseover="this.style.opacity='0.9'"
            onmouseout="this.style.opacity='1'">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Prediksi Lagi</span>
        </a>
    </div>

</div>
</body>
</html>