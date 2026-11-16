<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class ContactController extends Controller
{
    public function __invoke()
    {
        $shop = Setting::shop();

        return view('shop.contact', compact('shop'));
    }
}
