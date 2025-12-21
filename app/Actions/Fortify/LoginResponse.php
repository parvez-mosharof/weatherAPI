<?php

namespace App\Actions\Fortify;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * Handle the login response.
     */
    public function toResponse($request)
    {
        // Always redirect to React home (SPA entry)
        return redirect('/');
    }
}
