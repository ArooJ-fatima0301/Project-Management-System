<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        $project = $this->route('project');
        $user    = auth()->user();
        return $user->isAdmin() || ($user->isManager() && $project->created_by === $user->id);
    }

    public function rules(): array
    {
        return [
            'name'        => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'sometimes|required|date',
            'end_date'    => 'sometimes|required|date|after_or_equal:start_date',
            'status'      => 'sometimes|required|in:planning,active,on_hold,completed,cancelled',
            'members'     => 'nullable|array',
            'members.*'   => 'exists:users,id',
        ];
    }
}
