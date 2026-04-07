<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /** รายชื่อผู้ใช้ */
    public function index()
    {
        $users = User::orderBy('id', 'desc')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /** ฟอร์มเพิ่มผู้ใช้ */
    public function create()
    {
        return view('admin.users.create');
    }

    /** บันทึกผู้ใช้ใหม่ */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'role'     => ['required', 'in:admin,librarian,student'],
        ]);

        try {
            User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => bcrypt($request->password),
                'role'     => $request->role,
            ]);

            return redirect()
                ->route('admin.users.index')
                ->with('ok', 'ผู้ใช้ใหม่ถูกเพิ่มเรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'เพิ่มผู้ใช้ไม่สำเร็จ กรุณาลองใหม่');
        }
    }

    /** ฟอร์มแก้ไข */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /** อัปเดตข้อมูล */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'role'  => ['required', 'in:admin,librarian,student'],
            // password ไม่บังคับถ้าไม่เปลี่ยน
            'password' => ['nullable', 'min:6'],
        ]);

        try {
            $data = [
                'name'  => $request->name,
                'email' => $request->email,
                'role'  => $request->role,
            ];
            if ($request->filled('password')) {
                $data['password'] = bcrypt($request->password);
            }

            $user->update($data);

            return redirect()
                ->route('admin.users.index')
                ->with('ok', 'อัปเดตผู้ใช้เรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'อัปเดตไม่สำเร็จ กรุณาลองใหม่');
        }
    }

    /** ลบผู้ใช้ */
    public function destroy(User $user)
    {
        try {
            $user->delete();

            return redirect()
                ->route('admin.users.index')
                ->with('ok', 'ลบผู้ใช้เรียบร้อยแล้ว');
        } catch (\Throwable $e) {
            return back()->with('error', 'ลบผู้ใช้ไม่สำเร็จ กรุณาลองใหม่');
        }
    }
}
