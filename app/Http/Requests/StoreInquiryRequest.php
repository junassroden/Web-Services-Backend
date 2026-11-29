<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $trim = fn ($v) => is_string($v) ? trim($v) : $v;

        $this->merge([
            'name' => $trim($this->input('name')),
            'email' => $trim($this->input('email')),
            'phone' => $trim($this->input('phone')) ?: null,
            'business_name' => $trim($this->input('business_name')) ?: null,
            'budget' => $trim($this->input('budget')) ?: null,
            'message' => $trim($this->input('message')),
            'package_id' => $this->input('package_id') ?: null,
            'source' => $this->input('source') ?: 'contact_form',
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,30}$/'],
            'business_name' => ['nullable', 'string', 'max:150'],
            'package_id' => ['nullable', 'integer', Rule::exists('packages', 'id')->where('is_active', true)],
            'budget' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'source' => ['required', Rule::in(\App\Models\Inquiry::SOURCES)],
            // The "website" honeypot is checked in InquiryController (silently ignored).
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'message.min' => 'Please tell me a little more (at least 10 characters).',
            'package_id.exists' => 'Please choose a service from the list.',
        ];
    }
}
