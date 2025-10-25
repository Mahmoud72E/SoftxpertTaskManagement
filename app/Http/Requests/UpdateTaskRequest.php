<?php

namespace App\Http\Requests;

use App\Models\Task;
use App\Models\User;
use App\Rules\DependenciesAreCompleted;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
       return $this->user()->can('update', $this->route('task'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
      public function rules(): array
    {
        $user = $this->user();

        if ($user->role === 'manager') {
            return [
                'title' => ['sometimes', 'string', 'max:255'],
                'description' => ['sometimes', 'string', 'nullable'],
                'assignee_id' => ['sometimes', 'exists:users,id'],
                'due_date' => ['sometimes', 'date', 'after_or_equal:today'],
                'status' => ['sometimes', Rule::in(['pending', 'completed', 'canceled']), new DependenciesAreCompleted($this->route('task')?->id)],
            ];
        }

        // Regular user can only update status
        return [
           'status' => ['sometimes', Rule::in(['pending', 'completed', 'canceled']), new DependenciesAreCompleted($this->route('task')?->id)],
        ];
    }

    public function messages(): array
    {
        return [
            'title.string' => 'The title must be a valid string.',
            'due_date.after_or_equal' => 'Due date cannot be in the past.',
            'status.in' => 'Invalid status provided.',
        ];
    }
}
