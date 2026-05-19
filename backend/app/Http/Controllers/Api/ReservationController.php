<?php

namespace App\Http\Controllers\Api;

use App\Models\Reservation;
use App\Models\Course;
use App\Models\CourseSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReservationController
{
    /**
     * Mes réservations
     */
    public function myReservations(Request $request)
    {
        $reservations = $request->user()->reservations()
            ->with('course', 'schedule')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json($reservations);
    }

    /**
     * Créer une réservation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'course_schedule_id' => 'required|exists:course_schedules,id',
        ]);

        $course = Course::find($validated['course_id']);
        $schedule = CourseSchedule::find($validated['course_schedule_id']);

        // Vérifier que la planification appartient au cours
        if ($schedule->course_id !== $course->id) {
            return response()->json([
                'error' => 'La planification n\'appartient pas à ce cours',
            ], 422);
        }

        // Vérifier la capacité
        if ($course->isAtCapacity()) {
            throw ValidationException::withMessages([
                'course' => ['Ce cours est complet.'],
            ]);
        }

        // Vérifier si l'utilisateur a déjà une réservation
        $existing = Reservation::where('user_id', $request->user()->id)
            ->where('course_schedule_id', $validated['course_schedule_id'])
            ->where('status', '!=', 'cancelled')
            ->first();

        if ($existing) {
            return response()->json([
                'error' => 'Vous avez déjà une réservation pour ce créneau',
            ], 422);
        }

        // Vérifier l'abonnement actif
        if (!$request->user()->activeMembership) {
            throw ValidationException::withMessages([
                'membership' => ['Vous devez avoir un abonnement actif.'],
            ]);
        }

        $reservation = Reservation::create([
            'user_id' => $request->user()->id,
            'course_id' => $course->id,
            'course_schedule_id' => $schedule->id,
            'status' => 'confirmed',
            'reserved_at' => now(),
        ]);

        return response()->json($reservation->load('course', 'schedule'), 201);
    }

    /**
     * Annuler une réservation
     */
    public function cancel(Request $request, Reservation $reservation)
    {
        if ($reservation->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'error' => 'Non autorisé',
            ], 403);
        }

        if (!$reservation->canBeCancelled()) {
            return response()->json([
                'error' => 'Cette réservation ne peut pas être annulée',
            ], 422);
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:255',
        ]);

        $reservation->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $validated['reason'] ?? null,
        ]);

        return response()->json([
            'message' => 'Réservation annulée',
            'reservation' => $reservation,
        ]);
    }

    /**
     * Détails d'une réservation
     */
    public function show(Reservation $reservation, Request $request)
    {
        if ($reservation->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'error' => 'Non autorisé',
            ], 403);
        }

        return response()->json(
            $reservation->load('course', 'schedule', 'user', 'attendance')
        );
    }

    /**
     * Réservations disponibles pour un créneau
     */
    public function availableSlots(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $course = Course::find($validated['course_id']);
        $schedules = CourseSchedule::where('course_id', $course->id)
            ->where('is_active', true)
            ->get();

        $slots = [];
        foreach ($schedules as $schedule) {
            $reserved = $schedule->reservations()->where('status', 'confirmed')->count();
            $slots[] = [
                'schedule_id' => $schedule->id,
                'day' => ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'][$schedule->day_of_week],
                'time' => $schedule->start_time . ' - ' . $schedule->end_time,
                'available_slots' => $course->capacity - $reserved,
                'is_full' => $reserved >= $course->capacity,
            ];
        }

        return response()->json($slots);
    }
}
