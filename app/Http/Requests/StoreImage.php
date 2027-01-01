<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreImage extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
             'title' => 'required|max:250',
            'file' => 'required|max:2000'
        ];
    }
       public function messages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tiêu đề.',
            'title.max' => 'Tiêu đề không được vượt quá 250 ký tự.',

            'file.required' => 'Vui lòng chọn hình ảnh.',
            // 'file.image' => 'File phải là định dạng hình ảnh.',
            'file.max' => 'Dung lượng ảnh tối đa là 2MB.',
        ];
    }
}
