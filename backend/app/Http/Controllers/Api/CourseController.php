<?php

namespace App\Http\Controllers\Api;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseSchedule;
use Illuminate\Http\Request;

class CourseController
{
    /**
     * Liste tous les cours disponibles
     */
    public function index(Request $request)
    {
        $query = Course::query()->where('is_active', true)
            ->with('category', 'coach');

        if ($request->has('category')) {
            $query->where('course_category_id', $request->category);
        }

        if ($request->has('difficulty')) {
            $query->where('difficulty_level', $request->difficulty);
        }

        $courses = $query->paginate(15);

        return response()->json($courses);
    }

    /**
     * Détails d'un cours
     */
    public function show(Course $course)
    {
        return response()->json(
            $course->load('category', 'coach', 'schedules', 'reservations')
        );
    }

    /**
     * Catégories de cours
     */
    public function categories()
    {
        return response()->json(
            CourseCategory::all()
        );
    }

    /**
     * Horaires d'un cours
     */
    public function schedules(Course $course)
    {
        return response()->json(
            $course->schedules()->where('is_active', true)->get()
        );
    }

    /**
     * Créer un nouveau cours (Admin/Manager)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'course_category_id' => 'required|exists:course_categories,id',
            'coach_id' => 'required|exists:coaches,id',
            'capacity' => 'required|integer|min:1',
            'duration_minutes' => 'required|integer|min:1',
            'difficulty_level' => 'in:beginner,intermediate,advanced',
            'room' => 'nullable|string|max:100',
        ]);

        $course = Course::create($validated);

        return response()->json($course, 201);
    }

    /**
     * Mettre à jour un cours
     */
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => 'string|max:150',
            'description' => 'nullable|string',
            'capacity' => 'integer|min:1',
            'difficulty_level' => 'in:beginner,intermediate,advanced',
            'room' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        $course->update($validated);

        return response()->json($course);
    }

    /**
     * Supprimer un cours
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return response()->json([
            'message' => 'Cours supprimé',
        ]);
    }

    /**
     * Créer un horaire de cours
     */
    public function addSchedule(Request $request, Course $course)
    {
        $validated = $request->validate([
            'day_of_week' => 'required|integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $schedule = $course->schedules()->create($validated);

        return response()->json($schedule, 201);
    }

    /**
     * Taux de remplissage d'un cours aujourd'hui
     */
    public function capacityStatus(Course $course)
    {
        $currentCapacity = $course->getCurrentCapacity();
        $percentage = ($currentCapacity / $course->capacity) * 100;

        return response()->json([
            'course_id' => $course->id,
            'capacity' => $course->capacity,
            'current_registrations' => $currentCapacity,
            'availability' => $course->capacity - $currentCapacity,
            'percentage' => round($percentage, 2),
            'is_full' => $course->isAtCapacity(),
            'is_near_capacity' => $course->isNearCapacity(),
        ]);
    }
}
