<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nup' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nup' => 'NUP atau Email',
            'password' => 'Password',
        ];
    }

    /**
     * Attempt to authenticate the request's credentials using NUP (or email fallback).
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credential = $this->string('nup')->trim()->toString();

        $user = null;

        // 1. Jika credential berupa numerik / angka, prioritaskan pencarian NUP pada relasi employees
        if (is_numeric($credential)) {
            $user = User::with('employee')
                ->whereHas('employee', function ($query) use ($credential) {
                    $query->where('nup', (int) $credential);
                })
                ->first();
        }

        // 2. Fallback: Cari berdasarkan email jika input bukan NUP atau tidak ditemukan di tabel employees
        if (! $user) {
            $user = User::with('employee')
                ->where('email', $credential)
                ->first();
        }

        // 3. Verifikasi user dan password
        if (! $user || ! Hash::check($this->string('password')->toString(), $user->password)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'nup' => 'NUP / Email atau password yang dimasukkan tidak sesuai.',
            ]);
        }

        // 4. Verifikasi status keaktifan pegawai jika data employee terhubung
        if ($user->employee && $user->employee->employee_status !== 'active') {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'nup' => 'Akun karyawan Anda berstatus ' . $user->employee->employee_status . '. Silakan hubungi tim IT Helpdesk.',
            ]);
        }

        // 5. Berhasil login
        Auth::login($user, $this->boolean('remember'));

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'nup' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('nup')).'|'.$this->ip());
    }
}
