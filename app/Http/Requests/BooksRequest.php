<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BooksRequest extends FormRequest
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
            'title'=>'required|min:3|unique:books',
            'author'=>'required|min:3',
            'year'=>'required|min:1',
            'genre'=>'required|min:3',
            'description'=>'required|min:3',
            'quantity'=>'required|min:3',
        ];
    }
    public function messages(){
        return[
            'required'=>'Поле обязательно для заполнения',
            'unique:books'=>'Такой логин уже занят',
            'min:3'=>'Минимальная длинна 3 символа',
            'min:3'=>'Минимальная длинна 1 символ',
        ];
    }
}
