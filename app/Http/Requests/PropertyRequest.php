<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PropertyRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'city_id'=>'required',
            'title'=>'required|string',
            'type'=>'required|in:apartment,villa,office,land',
            'bathrooms'=>'required|integer',
            'bedrooms'=>'required|integer',
            'floor'=>'required|integer',
            'area'=>'required',
            'is_furnished'=>'required',
            'description'=>'required|string|min:10',
            'price'=>'required',
            'address'=>'required|string',
            'purpose'=>'required|in:rent,ownership'

        ];

    }
}
