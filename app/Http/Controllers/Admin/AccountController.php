<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAccountRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.account.edit', ['user' => $request->user()]);
    }

    public function update(UpdateAccountRequest $request): RedirectResponse
    {
        // The auth.session middleware signs out this account's other sessions when the password changes.
        $request->user()->update(array_filter($request->safe()->only(['name', 'email', 'password'])));

        return to_route('admin.account.edit')->with('success', 'Akun Anda berhasil diperbarui.');
    }
}
