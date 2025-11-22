<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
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
            'reservation_id' => 'required|exists:reservations,id',
            'shop_id'        => 'required|exists:shops,id',
            'rating'         => 'required|integer|min:1|max:5',
            'comment'        => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'rating.required' => '星の評価を選択してください。',
            'rating.min'      => '評価は1〜5の範囲で選択してください。',
            'rating.max'      => '評価は1〜5の範囲で選択してください。',
            'comment.max'     => 'コメントは500文字以内で入力してください。',
        ];
    }
}
