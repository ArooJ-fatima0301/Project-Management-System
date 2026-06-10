<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = auth()->user();

        if (!$user || (!$user->isAdmin() && !$user->isManager())) {
            return false;
        }

        // Admin can create tasks in any project
        if ($user->isAdmin()) {
            return true;
        }

        // Manager can only create tasks in their own projects
        $project = Project::find($this->input('project_id'));
        if (!$project) {
            return false;
        }

        // Manager must be the creator of the project
        return $project->created_by === $user->id;
    }

    public function rules(): array
    {
        return [
            'project_id'      => 'required|exists:projects,id',
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string',
            'priority'        => 'required|in:low,medium,high',
            'status'          => 'required|in:to_do,in_progress,completed',
            'due_date'        => 'required|date',
            'estimated_hours' => 'nullable|numeric|min:0|max:9999',
            'assigned_to'     => 'nullable|exists:users,id',
        ];
    }

}
