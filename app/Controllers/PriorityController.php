<?php

namespace App\Controllers;

use App\Core\Response;
use App\Models\Priority;

class PriorityController
{
    public function index(): void
    {
        $priorities = Priority::all();
        Response::success($priorities, 200);
    }
}
