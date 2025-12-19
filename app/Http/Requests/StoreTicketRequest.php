<?php

namespace App\Http\Requests;

use App\DTO\CreateTicketData;
use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:5', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Ticket title is required.',
            'title.max' => 'Ticket title must be less than 255 characters.',
            'description.required' => 'Ticket description is required.',
            'description.min' => 'Ticket description must be longer than 5 characters.',
            'description.max' => 'Ticket description must be less than 5000 characters.',
        ];
    }

    public function toCreateTicketData(): CreateTicketData
    {
        return CreateTicketData::fromArray([
            'title' => (string) $this->validated('title'),
            'description' => (string) $this->validated('description'),
        ]);
    }
}
