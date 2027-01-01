<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Contact;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        return view('backend.admin.home');
    }
    public function login()
    {
        //
        return view('auth.login');
    }
    public function check_login(Request $request)
    {
        $data = $request->all('email', 'password');
        $validate = $request->validate([
            'email' => 'required|email|max:255|exists:users,email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email không được để trống.',
            'email.email' => 'Email phải là một địa chỉ email hợp lệ.',
            'email.max' => 'Email không được vượt quá 255 ký tự.',
            'email.exists' => 'Email không tồn tại trong hệ thống.',
            'password.required' => 'Mật khẩu không được để trống.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
        ]);
        if (Auth::attempt($data)) {;
            return view('backend.admin.home');
        } else {
            return redirect()->back()->with('error', 'Đăng nhập không thành công');
        }
    }

    public function contacts()
    {
        $contacts = Contact::orderBy('created_at', 'ASC')->paginate(4);
        return view('backend.admin.contacts', compact('contacts'));
    }
public function deleteContact($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return redirect()->route('admin.contacts')->with('success', 'Liên hệ đã được xóa thành công.');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        return view('backend.admin.home');
    }
 public function showdashboard()
    {
        //
        return view('backend.admin.home');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
