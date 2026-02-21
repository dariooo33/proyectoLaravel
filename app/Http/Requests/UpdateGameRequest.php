<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGameRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:225',
            'slug'=>'required|unique:dames|max225',
            'desarrollador' => 'required|string|max:225',
            'lanzamiento' => 'required|integer|min:1970|max:'.date('Y'),
            'plataforma' => 'required',
            'genero' => 'required',
            'descripcion' => 'required',
        ];
    }
}
