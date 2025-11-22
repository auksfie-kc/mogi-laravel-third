<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOwnerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'  => 'required|string|max:50',
            'email' => 'required|email|unique:owners,email',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => '代表者名を入力してください。',
            'email.required' => 'メールアドレスを入力してください。',
            'email.email'    => '正しいメールアドレス形式で入力してください。',
            'email.unique'   => 'このメールアドレスはすでに登録されています。',
        ];
    }
}
