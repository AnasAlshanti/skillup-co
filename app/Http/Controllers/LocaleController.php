<?php

namespace App\Http\Controllers;

class LocaleController extends Controller
{
    public function switch(string $locale)
    {
        abort_unless(in_array($locale, ['ar', 'en']), 404);

        session(['locale' => $locale]);

        return back();
    }
}
