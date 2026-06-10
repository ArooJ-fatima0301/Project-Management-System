<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreProjectRequest extends FormRequest
{
    // Only managers and admins can create projects
    public function authorize(): bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isManager();
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'status'      => 'required|in:planning,active,on_hold,completed,cancelled',
            'members'     => 'nullable|array',
            'members.*'   => 'exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'End date must be on or after the start date.',
            'members.*.exists'        => 'One or more selected members do not exist.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (in_array(auth()->id(), $this->input('members', []))) {
                return;
            }

            $this->merge([
                'members' => array_values(array_unique([
                    ...$this->input('members', []),
                    auth()->id(),
                ])),
            ]);
        });
    }
}
