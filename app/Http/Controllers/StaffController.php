<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        return view('staff.index', [
            'users' => User::query()->orderBy('role')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $name = trim((string) $request->input('name'));
        $email = strtolower(trim((string) $request->input('email')));
        $password = (string) $request->input('password');
        $confirm = (string) $request->input('password_confirm');
        $errors = $this->passwordErrors($name, $email, $password, $confirm);
        if ($errors === [] && User::query()->where('email', $email)->exists()) {
            $errors[] = 'That email is already used.';
        }
        if ($errors !== []) {
            return back()->withInput($request->only('name', 'email'))->with('form_errors', $errors);
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password_hash' => Hash::make($password),
            'role' => 'recruiter',
            'active' => true,
        ]);

        return back()->with('status', 'Recruiter added.')->with('status_type', 'success');
    }

    public function toggle(User $user): RedirectResponse
    {
        if ($user->role !== 'recruiter') {
            return back()->with('status', 'That recruiter was not found.')->with('status_type', 'danger');
        }
        $user->update(['active' => ! $user->active]);

        return back()->with('status', $user->active ? 'Recruiter enabled.' : 'Recruiter disabled.')->with('status_type', 'success');
    }

    public function reset(Request $request, User $user): RedirectResponse
    {
        $password = (string) $request->input('password');
        $confirm = (string) $request->input('password_confirm');
        $errors = [];
        if ($user->role !== 'recruiter') {
            $errors[] = 'That recruiter was not found.';
        }
        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = 'Use a password of 8 to 72 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }
        if ($errors !== []) {
            return back()->with('form_errors', $errors);
        }
        $user->update(['password_hash' => Hash::make($password)]);

        return back()->with('status', 'Password updated.')->with('status_type', 'success');
    }

    private function passwordErrors(string $name, string $email, string $password, string $confirm): array
    {
        $errors = [];
        if (mb_strlen($name) < 2) {
            $errors[] = 'Enter the recruiter’s name.';
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Email is not valid.';
        }
        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = 'Use a password of 8 to 72 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        return $errors;
    }
}
