<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Membership;
use App\Models\Course;
use App\Models\Reservation;
use App\Models\Product;
use App\Models\Order;
use App\Models\Access;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function memberDashboard(Request $request)
    {
        $user = $request->user();

        $activeMembership = $user->memberships()
            ->where('status', 'active')
            ->latest('end_date')
            ->first();

        $upcomingReservations = $user->reservations()
            ->where('status', 'confirmed')
            ->count();

        $completedSessions = $user->attendances()
            ->where('check_in_time', '>=', now()->startOfMonth())
            ->count();

        $totalReservations = $user->reservations()->count();

        return response()->json([
            'active_membership' => $activeMembership ? [
                'type' => $activeMembership->membership_type,
                'expires_at' => $activeMembership->end_date,
                'days_remaining' => now()->diffInDays($activeMembership->end_date),
                'is_expiring' => now()->diffInDays($activeMembership->end_date) <= 7,
            ] : null,
            'upcoming_reservations' => $upcomingReservations,
            'completed_sessions_month' => $completedSessions,
            'progress_percentage' => min((int)(($completedSessions / 12) * 100), 100),
            'total_reservations_lifetime' => $totalReservations,
        ]);
    }

    public function coachDashboard(Request $request)
    {
        $user = $request->user();

        // Vérifier que c'est un coach
        if (!$user->hasRole('coach')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $coursesToday = $user->coach->courses()
            ->whereHas('schedules', function ($query) {
                $today = today()->dayOfWeek;
                $query->where('day_of_week', $today);
            })
            ->count();

        $totalParticipants = $user->coach->courses()
            ->withCount('reservations')
            ->get()
            ->sum('reservations_count');

        $attendances = $user->coach->courses()
            ->with(['attendances' => function ($query) {
                $query->where('check_in_time', '>=', now()->startOfMonth());
            }])
            ->get();

        $totalAttendances = $attendances->sum(fn($c) => $c->attendances->count());
        $expectedAttendances = $totalParticipants > 0 ? $totalParticipants : 1;
        $attendanceRate = min((int)(($totalAttendances / $expectedAttendances) * 100), 100);

        return response()->json([
            'courses_today' => $coursesToday,
            'total_participants' => $totalParticipants,
            'attendance_rate_percent' => $attendanceRate,
            'courses' => $user->coach->courses()
                ->select('id', 'name', 'duration_minutes', 'room')
                ->limit(5)
                ->get(),
        ]);
    }

    public function adminDashboard(Request $request)
    {
        $user = $request->user();

        // Vérifier que c'est un admin
        if (!$user->hasRole('admin') && !$user->hasRole('manager')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $totalMembers = User::whereHas('roles', function ($q) {
            $q->where('name', 'member');
        })->count();

        $activeMemberships = Membership::where('status', 'active')->count();

        $monthlyRevenue = Membership::where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->sum('price');

        $courses = Course::where('is_active', true)
            ->withCount('reservations')
            ->get();

        $totalCapacity = $courses->sum('capacity');
        $totalReservations = $courses->sum('reservations_count');
        $occupancyRate = $totalCapacity > 0 ? min((int)(($totalReservations / $totalCapacity) * 100), 100) : 0;

        // Alertes
        $alerts = [];

        // Surfréquentation
        $fullCourses = $courses->filter(fn($c) => $c->reservations_count >= $c->capacity);
        if ($fullCourses->count() > 0) {
            $alerts[] = [
                'type' => 'capacity',
                'severity' => 'warning',
                'message' => "{$fullCourses->count()} cours à capacité maximale",
            ];
        }

        // Abonnements expirant
        $expiringCount = Membership::where('end_date', '<=', now()->addDays(7))
            ->where('status', 'active')
            ->count();

        if ($expiringCount > 0) {
            $alerts[] = [
                'type' => 'expiring_memberships',
                'severity' => 'info',
                'message' => "{$expiringCount} abonnements expirent cette semaine",
            ];
        }

        // Stock faible
        $lowStock = Product::where('status', 'low_stock')->count();
        if ($lowStock > 0) {
            $alerts[] = [
                'type' => 'low_stock',
                'severity' => 'warning',
                'message' => "{$lowStock} produits en stock faible",
            ];
        }

        return response()->json([
            'total_members' => $totalMembers,
            'active_memberships' => $activeMemberships,
            'monthly_revenue' => $monthlyRevenue,
            'occupancy_rate_percent' => $occupancyRate,
            'alerts' => $alerts,
        ]);
    }
}
