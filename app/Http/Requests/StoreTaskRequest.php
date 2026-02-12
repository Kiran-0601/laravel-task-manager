<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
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
            'title' => 'required|string|min:3',
            'description' => 'nullable|string',
            'status_id' => 'nullable|exists:statuses,id',
            'priority_id' => 'required|exists:priorities,id',
            'due_date' => 'required|date',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Rule: If priority = high → due_date must be within the next 7 days
            if ($this->priority_id && $this->due_date) {
                $priority = \App\Models\Priority::find($this->priority_id);
                
                if ($priority && $priority->name === 'high') {
                    $dueDate = Carbon::parse($this->due_date);
                    $maxDate = Carbon::now()->addDays(7);
                    
                    if ($dueDate->isAfter($maxDate)) {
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
            'title.required' => 'The task title is required.',
            'title.min' => 'The task title must be at least 3 characters.',
            'priority_id.required' => 'Please select a priority level.',
            'priority_id.exists' => 'Invalid priority selected.',
            'status_id.exists' => 'Invalid status selected.',
        ];
    }
}

