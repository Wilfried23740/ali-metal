<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.account', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'confirmed', 'max:200', Password::defaults()],
        ], ['current_password.current_password' => __('auth.password')], ['current_password' => 'mot de passe actuel']);

        $user = $request->user();
        $user->forceFill(['password' => $data['password'], 'remember_token' => null])->save();

        // Les autres appareils connectés sont déconnectés.
        $request->session()->regenerate();
        DB::table(config('session.table'))->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
        Auth::login($user);

        return redirect()->route('admin.account.edit')->with('status', 'Votre mot de passe est changé. Vos autres appareils sont déconnectés.');
    }
}
