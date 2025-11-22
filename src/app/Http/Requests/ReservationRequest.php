<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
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
            'shop_id' => 'required|exists:shops,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'people' => 'required|integer|min:1',
        ];
    }

    public function messages()
    {
        return [
            'shop_id.required' => '店舗情報が正しく選択されていません。',
            'shop_id.exists' => '選択した店舗が存在しません。',
            'reservation_date.required' => '予約日を選択してください。',
            'reservation_date.date' => '正しい日付を入力してください。',
            'reservation_date.after_or_equal' => '過去の日付は選択できません。',
            'reservation_time.required' => '予約時間を選択してください。',
            'people.required' => '人数を入力してください。',
            'people.integer' => '人数は数字で入力してください。',
            'people.min' => '1名以上で入力してください。',
        ];
    }
}
