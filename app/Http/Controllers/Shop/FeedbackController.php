<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\FeedbackRequest;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function store(FeedbackRequest $request)
    {
        Feedback::create($request->validated());

        return redirect()->to(route('shop.contact').'#kirim-pesan')
            ->with('success', 'Terima kasih, masukan Anda sudah kami terima.');
    }
}
