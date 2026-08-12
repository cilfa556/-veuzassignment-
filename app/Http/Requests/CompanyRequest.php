<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'contact_number' => 'required|string|max:20',
            'annual_turnover' => 'required|numeric|min:0',
        ];

        if ($this->isMethod('POST')) {
            $rules['logo'] = 'required|image|mimes:jpeg,png,jpg|max:2048';
        } else {
            $rules['logo'] = 'nullable|image|mimes:jpeg,png,jpg|max:2048';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Company name is required.',
            'description.required' => 'Company description is required.',
            'logo.required' => 'Company logo is required.',
            'logo.image' => 'Logo must be an image file.',
            'logo.mimes' => 'Logo must be JPG, PNG, or JPEG format.',
            'logo.max' => 'Logo size should not exceed 2MB.',
            'contact_number.required' => 'Contact number is required.',
            'contact_number.max' => 'Contact number should not exceed 20 characters.',
            'annual_turnover.required' => 'Annual turnover is required.',
            'annual_turnover.numeric' => 'Annual turnover must be a number.',
            'annual_turnover.min' => 'Annual turnover must be at least 0.',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('annual_turnover')) {
            $turnover = str_replace(',', '', $this->annual_turnover);
            $this->merge([
                'annual_turnover' => $turnover,
            ]);
        }

        if ($this->has('contact_number')) {
            $contact = preg_replace('/\D/', '', $this->contact_number);
            $this->merge([
                'contact_number' => $contact,
            ]);
        }
    }
}