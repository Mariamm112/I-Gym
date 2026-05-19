<?php

namespace App\Http\Controllers\Api;

use App\Models\QRCode;
use App\Models\User;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;

class QRCodeController
{
    /**
     * Récupérer le QR code de l'utilisateur
     */
    public function myQRCode(Request $request)
    {
        $qrCode = $request->user()->qrCode;

        if (!$qrCode) {
            $qrCode = $this->generateQRCode($request->user());
        }

        return response()->json([
            'user_id' => $request->user()->id,
            'code' => $qrCode->code,
            'path' => asset('storage/' . $qrCode->path),
            'is_active' => $qrCode->is_active,
            'expires_at' => $qrCode->expires_at,
        ]);
    }

    /**
     * Générer un nouveau QR code
     */
    public function regenerate(Request $request)
    {
        $oldQRCode = $request->user()->qrCode;
        if ($oldQRCode) {
            $oldQRCode->update(['is_active' => false]);
        }

        $newQRCode = $this->generateQRCode($request->user());

        return response()->json([
            'message' => 'QR code régénéré',
            'code' => $newQRCode->code,
            'path' => asset('storage/' . $newQRCode->path),
        ]);
    }

    /**
     * Vérifier un QR code (scan)
     */
    public function verify(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string',
        ]);

        $qrCode = QRCode::where('code', $validated['code'])
            ->where('is_active', true)
            ->first();

        if (!$qrCode) {
            return response()->json([
                'error' => 'QR code invalide ou expiré',
            ], 404);
        }

        if ($qrCode->expires_at && $qrCode->expires_at->isPast()) {
            return response()->json([
                'error' => 'QR code expiré',
            ], 404);
        }

        // Enregistrer l'accès
        $qrCode->accesses()->create([
            'user_id' => $qrCode->user_id,
            'accessed_at' => now(),
            'facility' => $request->facility ?? 'entrance',
            'ip_address' => $request->ip(),
        ]);

        $user = $qrCode->user;

        return response()->json([
            'user_id' => $user->id,
            'full_name' => $user->full_name,
            'membership_active' => $user->activeMembership ? true : false,
            'membership_expires' => $user->activeMembership?->end_date,
            'access_granted' => true,
        ]);
    }

    /**
     * Générateur interne de QR code
     */
    protected function generateQRCode(User $user)
    {
        $code = 'IGYM-' . strtoupper(uniqid($user->id . '-'));

        // Générer l'image QR
        $qrCode = QrCode::create($code);
        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        // Sauvegarder l'image
        $fileName = 'qrcodes/' . $user->id . '_' . time() . '.png';
        $path = storage_path('app/public/' . $fileName);
        $result->saveToFile($path);

        // Enregistrer en base de données
        return QRCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'path' => $fileName,
            'is_active' => true,
            'expires_at' => now()->addYear(),
        ]);
    }

    /**
     * Télécharger le QR code en image
     */
    public function download(Request $request)
    {
        $qrCode = $request->user()->qrCode;

        if (!$qrCode) {
            return response()->json([
                'error' => 'QR code non trouvé',
            ], 404);
        }

        $path = storage_path('app/public/' . $qrCode->path);

        if (!file_exists($path)) {
            return response()->json([
                'error' => 'Fichier QR code non trouvé',
            ], 404);
        }

        return response()->download($path, $request->user()->id . '_qrcode.png');
    }
}
