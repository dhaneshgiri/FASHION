<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OrganizationSignupOtp;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'max:20'],
            'institution_type' => ['required', 'in:institution,college'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $email = strtolower($request->email);
        $otp = (string) random_int(1000, 9999);
        

        $pendingData = [
            'name' => $request->name,
            'email' => $email,
            'phone' => $request->phone,
            'institution_type' => $request->institution_type,
            'password' => $request->password,
        ];

        session([
            'registration_data' => $pendingData,
            'registration_otp' => $otp,
            'registration_otp_expires' => now()->addMinutes(10),
            'registration_attempts' => 0,
        ]);

        try {
            Mail::to($email)->send(new OrganizationSignupOtp($otp, $pendingData['name']));
        } catch (\Throwable $exception) {
            Log::error('Failed to send OTP email', [
                'email' => $email,
                'error' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString(),
            ]);
            
            $this->clearPendingRegistration();

            return back()->withErrors([
                'email' => 'Unable to send verification code: ' . $exception->getMessage() . '. Please check your email configuration or try again later.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        Log::info('Registration OTP generated', [
            'email' => $email,
            'otp' => $otp,
        ]);

        return redirect()
            ->route('register.verify')
            ->with([
                'status' => 'We have sent a 4-digit verification code to '.$email.'. Please enter it below to complete your registration.',
            ]);
    }

    /**
     * Show the OTP verification form.
     */
    public function showOtpForm(): RedirectResponse|View
    {
        if (! session()->has('registration_data')) {
            return redirect()->route('register');
        }

        return view('auth.verify-otp', [
            'email' => session('registration_data')['email'] ?? null,
        ]);
    }

    /**
     * Verify the submitted OTP and complete registration.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        if (! session()->has('registration_data')) {
            return redirect()->route('register');
        }

        $request->validate([
            'otp' => ['required', 'digits:4'],
        ]);

        $storedOtp = session('registration_otp');
        $expiresAt = session('registration_otp_expires');

        if (! $storedOtp || ! $expiresAt || now()->greaterThan($expiresAt)) {
            $this->clearPendingRegistration();

            return redirect()
                ->route('register')
                ->withErrors(['email' => 'Your verification code expired. Please start again.']);
        }

        if ($request->otp !== $storedOtp) {
            $attempts = session('registration_attempts', 0) + 1;
            session(['registration_attempts' => $attempts]);

            if ($attempts >= 5) {
                $this->clearPendingRegistration();

                return redirect()
                    ->route('register')
                    ->withErrors(['otp' => 'Too many incorrect attempts. Please start the registration again.']);
            }

            return back()->withErrors([
                'otp' => 'The verification code you entered is incorrect.',
            ])->withInput();
        }

        $pendingData = session('registration_data');

        if (User::where('email', $pendingData['email'])->exists()) {
            $this->clearPendingRegistration();

            return redirect()
                ->route('login')
                ->with('status', 'An account with this email already exists. Please login.');
        }

        $user = null;

        DB::transaction(function () use ($pendingData, &$user) {
            $institution = Institution::create([
                'name' => $pendingData['name'],
                'slug' => $this->generateUniqueSlug($pendingData['name']),
                'institution_type' => $pendingData['institution_type'],
                'phone' => $pendingData['phone'] ?? null,
            ]);

            $user = User::create([
                'name' => $pendingData['name'],
                'email' => $pendingData['email'],
                'password' => Hash::make($pendingData['password']),
                'institution_id' => $institution->id,
            ]);
        });

        event(new Registered($user));

        $this->clearPendingRegistration();

        Auth::login($user);

        return redirect()->route('admin.dashboard')->with('status', 'Welcome! Please complete your profile to get started.');
    }

    /**
     * Clear any pending registration data from the session.
     */
    protected function clearPendingRegistration(): void
    {
        session()->forget([
            'registration_data',
            'registration_otp',
            'registration_otp_expires',
            'registration_attempts',
        ]);
    }

    protected function generateUniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name) ?: 'institution';
        $slug = $baseSlug;
        $counter = 1;

        while (Institution::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
