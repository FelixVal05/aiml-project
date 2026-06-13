<?php
namespace App\Http\Controllers;

use App\Services\KNNService;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    public function index()
    {
        $knn = new KNNService();
        return view('prediction.index', [
            'total_data' => $knn->getDatasetCount(),
        ]);
    }

    public function predict(Request $request)
    {
        $validated = $request->validate([
            'nilai_midterm'     => 'required|numeric|min:0|max:100',
            'nilai_quiz'        => 'required|numeric|min:0|max:100',
            'kehadiran'         => 'required|numeric|min:0|max:100',
            'tugas_dikumpulkan' => 'required|integer|min:0|max:10',
            'jam_belajar'       => 'required|numeric|min:0|max:8',
            'motivasi'          => 'required|integer|min:1|max:5',
            'jam_tidur'         => 'required|numeric|min:0|max:9',
            'sosmed_jam'        => 'required|numeric|min:0|max:6',
            'pendidikan_ortu'   => 'required|integer|min:1|max:4',
            'akses_internet'    => 'required|integer|min:0|max:1',
        ]);

        $knn = new KNNService();
        $result = $knn->predict($validated);

        return view('prediction.result', [
            'input'  => $validated,
            'result' => $result,
        ]);
    }
}