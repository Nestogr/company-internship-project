<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobApplicationRequest;
use App\Mail\JobApplicationReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class JobApplicationController extends Controller
{
    public function store(StoreJobApplicationRequest $request): RedirectResponse
    {
        Mail::to(config()->string('site.careers_email'))
            ->send(new JobApplicationReceived($request->validated()));

        return back();
    }
}
