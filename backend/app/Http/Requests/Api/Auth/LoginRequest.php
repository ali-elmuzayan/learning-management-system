<?php

namespace App\Http\Requests\Api\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class LoginRequest extends FormRequest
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
            'email' => ['string', 'required', 'email'],
            'password' => ['string', 'required'],
        ];
    }

    public function authenticate()
    {
        // first you need to check that the user is not throttle; 
        
        if (!Auth::attempt($this->only('email', 'password'))){
            // return validation error; 

        }


        $user = Auth::user();
        
        return [
            'user' => $user,
            'token' => $user->createToken('auth-token')->plainTextToken
        ];
    }
}
