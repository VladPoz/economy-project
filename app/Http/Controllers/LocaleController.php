<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, SetLocale::SUPPORTED, true), 404);

        if ($request->user()) {
            $request->user()->update(['locale' => $locale]);
        }

        return redirect()->back()->withCookie(cookie()->forever('locale', $locale));
    }
}
