<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'company_id' => 'required|exists:companies,id',
            'mobile_number' => 'required|string|max:20',
            'join_date' => 'required|date',
        ];

        if ($this->isMethod('POST')) {
            $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        } else {
            $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        }

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['email'] .= ',' . $this->route('employee')?->id;
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Employee name is required.',
            'name.string' => 'Employee name must be a valid string.',
            'name.max' => 'Employee name should not exceed 255 characters.',
            
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered with another employee.',
            
            'company_id.required' => 'Please select a company.',
            'company_id.exists' => 'Selected company does not exist.',
            
            'mobile_number.required' => 'Mobile number is required.',
            'mobile_number.max' => 'Mobile number should not exceed 20 characters.',
            
            'image.required' => 'Employee image is required.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be JPG, PNG, JPEG, GIF, or WebP format.',
            'image.max' => 'Image size should not exceed 2MB.',
            
            'join_date.required' => 'Join date is required.',
            'join_date.date' => 'Please enter a valid date.',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('mobile_number')) {
            $mobile = preg_replace('/\D/', '', $this->mobile_number);
            $this->merge([
                'mobile_number' => $mobile,
            ]);
        }
    }
}