<?php

namespace App\Http\Requests;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        if ($this->user()->isAdmin()) {
            return [
                'title' => ['required', 'string', 'max:255'],
                'description' => ['required', 'string'],
                'priority' => ['required', new Enum(TaskPriority::class)],
                'status' => ['required', new Enum(TaskStatus::class)],
                'due_date' => ['required', 'date'],
                'assigned_to' => ['required', 'exists:users,id'],
            ];
        }

        return [
            'status' => ['required', new Enum(TaskStatus::class)],
        ];
    }
}
