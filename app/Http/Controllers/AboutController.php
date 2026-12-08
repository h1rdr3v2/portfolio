<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Snippet;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        return view('about', [
            'now' => Snippet::html('now'),
            'roles' => Role::query()->ordered()->get(),
        ]);
    }
}
