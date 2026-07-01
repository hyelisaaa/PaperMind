<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function success()
    {
        /** @var User $user */
        $user = Auth::user();

        $user->role = 'premium';
        $user->subscription_status = 'active';
        $user->premium_until = now()->addMonth();

        $user->save();


        return redirect('/dashboard');
    }
}