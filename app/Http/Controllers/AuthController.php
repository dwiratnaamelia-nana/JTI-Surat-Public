<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Enums\VerificationType;
use App\Exceptions\BadRequest;
use App\Services\StudentService;
use App\Services\StudyProgramService;
use App\Services\UserService;
use App\Services\VerificationService;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use App\Mail\UserForgotPassword;
use App\Mail\UserResetPassword;

class AuthController extends Controller
{
    private UserService $userService;
    private StudyProgramService $studyProgramService;
    private StudentService $studentService;
    private VerificationService $verificationService;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->studyProgramService = new StudyProgramService();
        $this->studentService = new StudentService();
        $this->verificationService = new VerificationService();
    }

    public function register(Request $request)
    {
        $studyPrograms = $this->studyProgramService->repository->model
            ->select([
                'study_programs.*',
            ])
            ->orderBy('study_programs.name', 'asc')
            ->get();
        return view('auth.register', ['study_programs' => $studyPrograms]);
    }

    public function registerSubmit(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'number' => [
                'required',
                'string',
                'max:40',
                Rule::unique($this->studentService->repository->model->getTable()),
            ], // nim
            'study_program_id' => [
                'required',
                Rule::exists($this->studyProgramService->repository->model->getTable(), 'id'),
            ], // program studi
            'email' => [
                'required',
                'email',
                'max:125',
                Rule::unique($this->userService->repository->model->getTable()),
            ],
            'phone' => ['nullable', 'string', 'max:25'],
            'password' => ['required', 'string', 'max:255', 'confirmed', app()->isProduction() ? 'min:8' : 'min:1',],
        ]);
        $user = $this->userService->create([
            ...$request->only(['name', 'number', 'study_program_id', 'email', 'phone', 'password']),
            'email_verified_at' => now(),
            'role' => UserRole::User->value,
        ]);
        $user->student()->create([
            'number'  => $request->number,
            'study_program_id' => $request->study_program_id,
        ]);
        return redirect('/login')->with([
            'email' => $user->email,
            'success' => __('auth.register.registered')
        ]);
    }
    
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('landing');
    }

    public function loginAdmin(Request $request)
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        return view('auth.login');
    }

    public function loginSubmit(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:125'],
            'password' => ['required', 'string', 'max:255'],
        ]);
        $user = $this->userService->getByEmail($request->input('email'), false);
        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            return back()->with([
                'error' => __('auth.login.incorrect_email_or_password'),
            ])->onlyInput('email');
        }
        Auth::login($user);
        $request->session()->regenerate();
        $redirectRoute = $user->role == UserRole::Admin->value ? 'admin.dashboard' : 'dashboard';
        return redirect()->route($redirectRoute);
    }

    public function forgot(Request $request)
    {
        return view('auth.forgot');
    }

    public function forgotSubmit(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:125'],
        ]);
        $user = $this->userService->getByEmail($request->input('email'), false);
        if (!$user) {
            return back()->withErrors([
                'email' => __('auth.forgot_password.not_found_by_email'),
            ]);
        }
        $verification = $this->verificationService->getModelVerification($user->id, VerificationType::UserForgotPassword, $user->email, false);
        $md5Code = md5($user->email);
        $sha1Token = sha1($user->email . Str::random(10));
        $now = Carbon::now();
        if (!$verification) {
            $verification = $this->verificationService->create([
                'id' => $sha1Token,
                'type' => VerificationType::UserForgotPassword->value,
                'model_id' => $user->id,
                'code' => $user->email,
                'created_at' => $now,
                'updated_at' => null,
            ]);
        }
        $cooldownSeconds = 1800;
        if (!blank($verification->updated_at)) {
            $elapsedSeconds = abs($now->diffInSeconds($verification->updated_at));
            if ($elapsedSeconds < $cooldownSeconds) {
                $remainingSeconds = $cooldownSeconds - $elapsedSeconds;
                return redirect('/login')->with([
                    'success' => __('auth.forgot_password.already_sent_reset_password_email', [
                        'cooldown_time' => CarbonInterval::seconds($remainingSeconds)->cascade()->forHumans(['short' => true]),
                    ])
                ]);
            }
        }
        $verification = $this->verificationService->update($verification, [
            'id' => $sha1Token,
            'model_id' => $user->id,
            'verified_at' => null,
            'updated_at' => $now,
        ]);
        Mail::to($user->email)->send(new UserForgotPassword([
            'user_name' => $user->name,
            'redirect_url' => config('app.url') . '/atur-ulang-kata-sandi?token=' . $sha1Token . $md5Code,
        ]));
        return redirect('/login')->with([
            'success' => __('auth.forgot_password.reset_password_email_sent')
        ]);
    }

    public function reset(Request $request)
    {
        return view('auth.reset');
    }

    public function resetSubmit(Request $request)
    {
        $request->validate([
            'token' => ['nullable'],
            'password' => ['required', 'string', 'max:255', 'confirmed'],
        ]);
        $token = $request->input('token');
        if (Auth::check()) {
            $user = Auth::user();
            $verification = $this->verificationService->getModelVerification($user->id, VerificationType::UserForgotPassword, $user->email, false);
            $md5Code = md5($user->email);
            $sha1Token = sha1($user->email . Str::random(10));
            $now = Carbon::now();
            if (!$verification) {
                $verification = $this->verificationService->create([
                    'id' => $sha1Token,
                    'type' => VerificationType::UserForgotPassword->value,
                    'model_id' => $user->id,
                    'code' => $user->email,
                    'created_at' => $now,
                    'updated_at' => null,
                ]);
            }
            $verification = $this->verificationService->update($verification, [
                'id' => $sha1Token,
                'model_id' => $user->id,
                'verified_at' => null,
                'updated_at' => $now,
            ]);
            $token = $sha1Token . $md5Code;
        }
        try {
            [$user, $verification] = $this->checkUserToken($token);
        } catch (BadRequest $e) {
            return back()->with([
                'error' => $e->getJson()['detail']
            ]);
        }
        $verifiedAt = Carbon::now();
        $this->verificationService->update($verification, [
            'model_id' => $user->id,
            'verified_at' => $verifiedAt,
            'updated_at' => $verifiedAt,
        ]);
        $this->userService->update($user, [
            'password' => $request->input('password'),
        ]);
        Mail::to($user->email)->send(new UserResetPassword([
            'user_name' => $user->name,
        ]));
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
        return redirect('/login')->with([
            'email' => $user->email,
            'success' => __('auth.reset_password.password_changed')
        ]);
    }

    private function checkUserToken(mixed $token)
    {
        if (blank($token)) {
            throw new BadRequest(__('auth.invalid_token'));
        }
        $sha1Token = substr($token, 0, 40);
        $md5Code = substr($token, 40);
        $verification = $this->verificationService->get($sha1Token, false);
        if (!$verification || !blank($verification->verified_at)) {
            throw new BadRequest(__('auth.invalid_token'));
        }
        if ($md5Code != md5($verification->code)) {
            throw new BadRequest(__('auth.resource_does_not_match'));
        }
        $user = $this->userService->get($verification->model_id);
        return [$user, $verification];
    }
}
