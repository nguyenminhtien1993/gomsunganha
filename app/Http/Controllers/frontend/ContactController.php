<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;  
use App\Models\Banner;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;
class ContactController extends Controller
{
    //
    public function index(){
        $banner_static = Banner::where('type', 'static')->where('status', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->first();
            return view('frontend.contact', compact('banner_static'));
    }
    
    public function createContact(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'subject' => 'required|string|max:100',
            'message' => 'required|string'
        ], [
            'name.required' => 'Vui lòng nhập họ tên',
            'name.max' => 'Họ tên không được quá 100 ký tự',
            'email.required' => 'Vui lòng nhập địa chỉ email',
            'email.email' => 'Địa chỉ email không hợp lệ',
            'email.max' => 'Email không được quá 100 ký tự',
            'subject.required' => 'Vui lòng nhập chủ đề',
            'subject.max' => 'Chủ đề không được quá 100 ký tự',
            'message.required' => 'Vui lòng nhập nội dung tin nhắn'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ]);
        }

        try {
            // Create new contact
            Contact::create([
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->subject,
                'message' => $request->message
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất có thể.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Có lỗi xảy ra, vui lòng thử lại sau.'
            ]);
        }
    }
     
}
