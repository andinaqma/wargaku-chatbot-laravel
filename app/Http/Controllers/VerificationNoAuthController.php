<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;

class VerificationNoAuthController extends Controller
{

    public function verify(Request $request, $id, $hash)
    {
        // $request->fulfill();
        
        if (! URL::hasValidSignature($request)) {
            abort(403, 'Invalid or expired verification link.');
        }
    
        $user = User::findOrFail($id);
    
        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            abort(403, 'Invalid hash.');
        }
    
        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return view('pages.auth.verified', compact("user"));
    }

}