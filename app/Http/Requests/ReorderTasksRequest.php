<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReorderTasksRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'tasks' => ['required', 'array'],
            'tasks.*' => [
                'integer',
                'distinct',
                Rule::exists('tasks', 'id')->where('project_id', $this->integer('project_id')),
            ],
        ];
    }
}
