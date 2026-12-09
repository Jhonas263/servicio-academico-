<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;

class PasswordResetLinkResponse implements
    FailedPasswordResetLinkRequestResponse,
    SuccessfulPasswordResetLinkRequestResponse
{
    public function toResponse($request)
    {
        $message = 'Si el correo está registrado, recibirás un enlace para restablecer tu contraseña.';

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message,
            ], 200);
        }

        return back()->with('status', $message);
    }
}
