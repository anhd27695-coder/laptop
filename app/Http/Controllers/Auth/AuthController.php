<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Cart;
use App\Services\UserProfileStatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            // Track login
            /** @var \App\Models\User $u */
            $u = User::findOrFail(auth()->id());
            $u->forceFill(['last_login_at' => now()])->save();
            $u->increment('login_count');
            
            // Create cart if doesn't exist
            if (!auth()->user()->cart) {
                Cart::create(['user_id' => auth()->id()]);
            }

            // Redirect admin to dashboard, regular users to home
            if (auth()->user()->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Chào mừng quay trở lại, Admin!');
            }

            return redirect()->intended(route('home'))
                ->with('success', 'Đăng nhập thành công!');
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'role' => 'user',
        ]);

        // Create cart for new user
        Cart::create(['user_id' => $user->id]);

        Auth::login($user);

        // Track login for new user
        /** @var \App\Models\User $freshUser */
        $freshUser = User::findOrFail($user->id);
        $freshUser->forceFill(['last_login_at' => now()])->save();
        $freshUser->increment('login_count');

        // Send email verification notification
        $user->sendEmailVerificationNotification();

        return redirect()->route('verification.notice')
            ->with('success', 'Đăng ký thành công! Vui lòng kiểm tra email để xác thực tài khoản.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Đăng xuất thành công!');
    }

    public function profile()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $stats = app(UserProfileStatsService::class)->statsForUser($user, 6);

        return view('auth.profile', compact('stats'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        // Update basic info
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
        ]);

        // Update password if provided
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);
            }
            
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);
        }

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

    // Google Login
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            /** @var \Laravel\Socialite\Contracts\User $googleUser */
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Lỗi đăng nhập bằng Google. Vui lòng thử lại.');
        }

        /** @var \App\Models\User|null $user */
        $user = User::where('email', $googleUser->email)->first();

        if ($user) {
            // Update google_id if not present
            if (empty($user->google_id)) {
                $user->update([
                    'google_id' => $googleUser->id,
                    'is_active' => true // Ensure account is active
                ]);
            }
            
            Auth::login($user);

            // Track login
            /** @var \App\Models\User $freshUser */
            $freshUser = User::findOrFail($user->id);
            $freshUser->forceFill(['last_login_at' => now()])->save();
            $freshUser->increment('login_count');
            
            // Redirect logic same as normal login
             if (!auth()->user()->cart) {
                Cart::create(['user_id' => auth()->id()]);
            }

            if (auth()->user()->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Chào mừng quay trở lại, Admin!');
            }

            return redirect()->intended(route('home'))->with('success', 'Đăng nhập thành công!');
        } else {
            // Create new user
            /** @var \App\Models\User $newUser */
            $newUser = User::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'password' => Hash::make(Str::random(16)), // Dummy password
                'avatar' => $googleUser->avatar, // Assuming avatar column exists or will be ignored if fillable not set
                'email_verified_at' => now(), // Google emails are verified
                'role' => 'user'
            ]);

            Cart::create(['user_id' => $newUser->id]);
            
            Auth::login($newUser);

            // Track login
            /** @var \App\Models\User $freshUser */
            $freshUser = User::findOrFail($newUser->id);
            $freshUser->forceFill(['last_login_at' => now()])->save();
            $freshUser->increment('login_count');
            
            return redirect()->route('home')->with('success', 'Đăng ký và đăng nhập thành công!');
        }
    }
}
