<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OwnerShopRequest extends FormRequest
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
            'name' => 'required|string|max:100',
            'area' => 'nullable|string|max:100',
            'genre' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|max:10240',

        ];
    }

    public function messages()
    {
        return [
            'name.required' => '店舗名を入力してください。',
            'name.string' => '店舗名は文字列で入力してください。',
            'name.max' => '店舗名は100文字以内で入力してください。',
            'area.string' => '地域は文字列で入力してください。',
            'area.max' => '地域は100文字以内で入力してください。',
            'genre.string' => 'ジャンルは文字列で入力してください。',
            'genre.max' => 'ジャンルは100文字以内で入力してください。',
            'description.string' => '説明は文字列で入力してください。',
            'description.max' => '説明は500文字以内で入力してください。',
            'address.string' => '住所は文字列で入力してください。',
            'address.max' => '住所は255文字以内で入力してください。',
            'phone.string' => '電話番号は文字列で入力してください。',
            'phone.max' => '電話番号は20文字以内で入力してください。',
            'image.image' => 'アップロードできるのは画像ファイルのみです。',
            'image.max' => '画像サイズは10MB以下にしてください。',
        ];
    }
}
