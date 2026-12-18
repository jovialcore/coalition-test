<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderTasksRequest;
use App\Models\Task;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class ReorderTasksController extends Controller
{
    public function __invoke(ReorderTasksRequest $request): Response
    {
        DB::transaction(function () use ($request) {
            foreach ($request->validated('tasks') as $index => $id) {
                Task::whereKey($id)->update(['priority' => $index + 1]);
            }
        });

        return response()->noContent();
    }
}
