<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Role::firstOrCreate(['name' => 'parent']);
        $user->assignRole('parent');

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('verification.notice')->with('success', 'Registrasi berhasil. Silakan verifikasi email Anda terlebih dahulu.');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // 🔥 REDIRECT BERDASARKAN ROLE (SPATIE)
            if ($user instanceof User && $user->hasRole('admin')) {
                return redirect('/admin');
            }

            if ($user instanceof User && $user->hasRole('midwife')) {
                return redirect('/dashboard');
            }

            if ($user instanceof User && $user->hasRole('parent') && ! $user->hasVerifiedEmail()) {
                $intendedUrl = $request->session()->get('url.intended');

                if (is_string($intendedUrl) && str_contains($intendedUrl, '/email/verify/')) {
                    return redirect()->to($intendedUrl);
                }

                $user->sendEmailVerificationNotification();

                return redirect()->route('verification.notice')->with('success', 'Akun Anda belum aktif. Link verifikasi sudah dikirim ulang ke email Anda.');
            }

            return redirect('/parent/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // FORGOT PASSWORD - show form to request reset link
    public function showForgotForm()
    {
        return view('auth.passwords.email');
    }

    // Send reset link to user's email
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', __($status));
        }

        return back()->withErrors(['email' => __($status)]);
    }

    // Show reset password form with token
    public function showResetForm($token)
    {
        $email = request('email');
        return view('auth.passwords.reset', compact('token', 'email'));
    }

    // Reset the user's password
    public function reset(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $validated,
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru Anda.');
        }

        return back()->withErrors(['email' => __($status)]);
    }
}
