<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true; // Ubah menjadi true untuk mengizinkan validation}
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ];
    }

    public function massages()
    {
        return [
            'title,required' => 'Belajar Auth Api',
            'title.max' => 'Leraning API Authentication & Validation',
            'content.required' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam eveniet sunt et sapiente cum minus consequatur. Recusandae eaque, aliquam quibusdam ullam animi repellat delectus quia, natus explicabo voluptates vitae assumenda.',
        ];
    }

    // Customize validation response format
protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validation errors',
            'errors' => $validator->errors()
        ], 422));
    }
}
