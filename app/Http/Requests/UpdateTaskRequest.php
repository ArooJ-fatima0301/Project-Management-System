<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Policy handles the detailed check
    }

    public function rules(): array
    {
        $user = auth()->user();

        // Employees can only update their task's status
        if ($user->isEmployee()) {
            return [
                'status' => 'required|in:to_do,in_progress,completed',
            ];
        }

        return [
            'title'           => 'sometimes|required|string|max:255',
            'project_id'      => 'sometimes|required|exists:projects,id',
            'description'     => 'nullable|string',
            'priority'        => 'sometimes|required|in:low,medium,high',
            'status'          => 'sometimes|required|in:to_do,in_progress,completed',
            'due_date'        => 'sometimes|required|date',
            'estimated_hours' => 'nullable|numeric|min:0|max:9999',
            'assigned_to'     => 'nullable|exists:users,id',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $user = auth()->user();

            if (! $user || $user->isEmployee()) {
                return;
            }

            $task = $this->route('task');
            $projectId = $this->input('project_id', $task?->project_id);
            $assigneeId = $this->input('assigned_to', $task?->assigned_to);
            $project = Project::find($projectId);

            if ($project && $user->isManager()
                && $project->created_by !== $user->id
                && ! $project->members()->whereKey($user->id)->exists()) {
                $validator->errors()->add('project_id', 'You can only manage tasks within your project team.');
            }

        });
    }
}
