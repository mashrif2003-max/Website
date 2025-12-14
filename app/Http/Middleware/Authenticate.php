<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Redirect the user to the given path.
     */
  protected function redirectTo($request)
{
    if (! $request->expectsJson()) {
        // send guests to the registration page
        return route('register');
    }
}


}
