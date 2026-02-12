<?php

namespace App\Http\Requests;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|min:3',
            'description' => 'nullable|string',
            'status_id' => 'sometimes|exists:statuses,id',
            'priority_id' => 'sometimes|exists:priorities,id',
            'due_date' => 'sometimes|date',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $task = $this->route('task');
            
            // Rule: Check status transition validity
            if ($this->has('status_id') && $task) {
                $newStatus = \App\Models\Status::find($this->status_id);
                
                if ($newStatus && !$task->canTransitionTo($newStatus->name)) {
                    $validator->errors()->add(
                        'status_id',
                        "Cannot transition from '{$task->status->label}' to '{$newStatus->label}'. Invalid status transition."
                    );
                }
            }

            // Rule: If priority = high → due_date must be within the next 7 days
            $priorityId = $this->priority_id ?? $task->priority_id ?? null;
            $dueDate = $this->due_date ?? $task->due_date ?? null;
            
            if ($priorityId) {
                $priority = \App\Models\Priority::find($priorityId);
                
                if ($priority && $priority->name === 'high' && $dueDate) {
                    $dueDateCarbon = $dueDate instanceof Carbon ? $dueDate : Carbon::parse($dueDate);
                    $maxDate = Carbon::now()->addDays(7);
                    
                    if ($dueDateCarbon->isAfter($maxDate)) {
                        $validator->errors()->add(
                            'due_date',
                            'For high priority tasks, due date must be within the next 7 days.'
                        );
                    }
                }
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.min' => 'The task title must be at least 3 characters.',
            'priority_id.exists' => 'Invalid priority selected.',
            'status_id.exists' => 'Invalid status selected.',
        ];
    }
}

