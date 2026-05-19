<?php

namespace App\Http\Controllers\Api;

use App\Models\Membership;
use Illuminate\Http\Request;

class MembershipController
{
    /**
     * Mes abonnements
     */
    public function myMemberships(Request $request)
    {
        $memberships = $request->user()->memberships()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json($memberships);
    }

    /**
     * Abonnement actif
     */
    public function active(Request $request)
    {
        $membership = $request->user()->activeMembership;

        if (!$membership) {
            return response()->json([
                'membership' => null,
                'message' => 'Pas d\'abonnement actif',
            ]);
        }

        $daysRemaining = $membership->end_date->diffInDays(now());
        $isExpiring = $daysRemaining <= 7;

        return response()->json([
            'membership' => $membership,
            'days_remaining' => $daysRemaining,
            'is_expiring' => $isExpiring,
            'can_renew' => $membership->end_date->isPast(),
        ]);
    }

    /**
     * Créer un abonnement
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'membership_type' => 'required|in:monthly,quarterly,annual,premium,personal_coaching',
            'start_date' => 'required|date',
            'auto_renew' => 'boolean',
        ]);

        // Définir les prix selon le type
        $prices = [
            'monthly' => 49.99,
            'quarterly' => 129.99,
            'annual' => 449.99,
            'premium' => 99.99,
            'personal_coaching' => 199.99,
        ];

        // Calculer la date de fin
        $endDate = match ($validated['membership_type']) {
            'monthly' => now()->addMonth(),
            'quarterly' => now()->addMonths(3),
            'annual' => now()->addYear(),
            'premium' => now()->addMonth(),
            'personal_coaching' => now()->addMonths(3),
        };

        $membership = Membership::create([
            'user_id' => $request->user()->id,
            'membership_type' => $validated['membership_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $endDate,
            'status' => 'active',
            'auto_renew' => $validated['auto_renew'] ?? false,
            'price' => $prices[$validated['membership_type']],
        ]);

        return response()->json($membership, 201);
    }

    /**
     * Renouveler un abonnement
     */
    public function renew(Request $request, Membership $membership)
    {
        if ($membership->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'error' => 'Non autorisé',
            ], 403);
        }

        $prices = [
            'monthly' => 49.99,
            'quarterly' => 129.99,
            'annual' => 449.99,
            'premium' => 99.99,
            'personal_coaching' => 199.99,
        ];

        $newEndDate = match ($membership->membership_type) {
            'monthly' => $membership->end_date->addMonth(),
            'quarterly' => $membership->end_date->addMonths(3),
            'annual' => $membership->end_date->addYear(),
            'premium' => $membership->end_date->addMonth(),
            'personal_coaching' => $membership->end_date->addMonths(3),
        };

        $newMembership = Membership::create([
            'user_id' => $membership->user_id,
            'membership_type' => $membership->membership_type,
            'start_date' => $membership->end_date->addDay(),
            'end_date' => $newEndDate,
            'status' => 'active',
            'auto_renew' => $membership->auto_renew,
            'price' => $prices[$membership->membership_type],
        ]);

        return response()->json([
            'message' => 'Abonnement renouvelé',
            'new_membership' => $newMembership,
        ], 201);
    }

    /**
     * Geler un abonnement
     */
    public function freeze(Request $request, Membership $membership)
    {
        $validated = $request->validate([
            'freeze_until' => 'required|date|after:today',
            'reason' => 'nullable|string|max:255',
        ]);

        $membership->update([
            'freeze_until' => $validated['freeze_until'],
            'freeze_reason' => $validated['reason'] ?? null,
        ]);

        return response()->json([
            'message' => 'Abonnement gelé jusqu\'au ' . $validated['freeze_until'],
            'membership' => $membership,
        ]);
    }

    /**
     * Annuler un abonnement
     */
    public function cancel(Request $request, Membership $membership)
    {
        if ($membership->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'error' => 'Non autorisé',
            ], 403);
        }

        $membership->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Abonnement annulé',
        ]);
    }

    /**
     * Historique des paiements
     */
    public function paymentHistory(Request $request)
    {
        $payments = $request->user()->payments()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($payments);
    }
}
