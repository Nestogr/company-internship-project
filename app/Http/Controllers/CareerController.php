<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class CareerController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Careers', [
            'vacancies' => config('site.vacancies'),
        ]);
    }
}
