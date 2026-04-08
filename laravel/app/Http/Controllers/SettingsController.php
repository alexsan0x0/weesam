<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('settings', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only('name', 'email'));

        return back()->with('success', t('Profile updated successfully!', 'تم تحديث الملف الشخصي بنجاح!'));
    }

    public function changePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => t('Current password is incorrect.', 'كلمة المرور الحالية غير صحيحة.')]);
        }

        $user->update(['password' => $request->new_password]);

        return back()->with('success', t('Password changed successfully!', 'تم تغيير كلمة المرور بنجاح!'));
    }

    public function updatePreferences(Request $request)
    {
        $request->validate([
            'preferences' => 'nullable|array',
            'preferences.*' => 'string|in:Historical,Nature,Religious,Adventure',
        ]);

        $request->user()->update(['preferences' => $request->preferences ?? []]);

        return back()->with('success', t('Preferences saved successfully!', 'تم حفظ التفضيلات بنجاح!'));
    }
}
