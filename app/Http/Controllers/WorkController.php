<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class WorkController extends Controller
{
    /** Every project on one board: the featured ones first, in their own order. */
    public function __invoke(): View
    {
        return view('work', [
            'projects' => Project::query()
                ->orderByDesc('is_featured')
                ->orderBy('featured_order')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }
}
