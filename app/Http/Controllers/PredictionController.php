<?php

namespace App\Http\Controllers;

use App\Services\KNNService;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    public function index()
    {
        $knn = new KNNService();
        return view('prediction.index', ['total_data' => $knn->getDatasetCount()]);
    }

    public function predict(Request $request)
    {
        $validated = $request->validate([
            'age'                           => 'required|integer|min:16|max:28',
            'gender'                        => 'required|in:Male,Female,Other',
            'major'                         => 'required|in:Arts,Biology,Business,Computer Science,Engineering,Psychology',
            'study_hours_per_day'           => 'required|numeric|min:0|max:24',
            'social_media_hours'            => 'required|numeric|min:0|max:24',
            'netflix_hours'                 => 'required|numeric|min:0|max:4',
            'part_time_job'                 => 'required|in:Yes,No',
            'attendance_percentage'         => 'required|numeric|min:0|max:100',
            'sleep_hours'                   => 'required|numeric|min:0|max:24',
            'diet_quality'                  => 'required|in:Poor,Fair,Good',
            'exercise_frequency'            => 'required|integer|min:0|max:7',
            'parental_education_level'      => 'required|in:High School,Some College,Bachelor,Master,PhD',
            'internet_quality'              => 'required|in:Low,Medium,High',
            'mental_health_rating'          => 'required|numeric|min:1|max:10',
            'extracurricular_participation' => 'required|in:Yes,No',
            'stress_level'                  => 'required|numeric|min:1|max:10',
            'social_activity'               => 'required|integer|min:0|max:24',
            'screen_time'                   => 'required|numeric|min:0|max:24',
            'study_environment'             => 'required|in:Dorm,Cafe,Co-Learning Group,Library,Quiet Room',
            'access_to_tutoring'            => 'required|in:Yes,No',
            'family_income_range'           => 'required|in:Low,Medium,High',
            'parental_support_level'        => 'required|integer|min:1|max:10',
            'motivation_level'              => 'required|integer|min:1|max:10',
            'exam_anxiety_score'            => 'required|integer|min:1|max:10',
            'learning_style'                => 'required|in:Auditory,Kinesthetic,Reading,Visual',
            'time_management_score'         => 'required|numeric|min:1|max:10',
        ]);

        $knn = new KNNService();
        $result = $knn->predict($validated);

        return view('prediction.result', ['input' => $validated, 'result' => $result]);
    }
}