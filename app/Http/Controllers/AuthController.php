<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function authorization()
    {
        return view("authorization");
    }

    public function registration()
    {
        return view("registration");
    }

    public function user_create(Request $request)
    {
        if ($request->filled('phone')) {
            $request->merge([
                'phone' => preg_replace('/\D/', '', $request->phone),
            ]);
        }

        $request->validate(
            [
                "avatar" => [
                    "nullable",
                    "image",
                    "mimes:jpeg,png,jpg,webp",
                    "max:2048"
                ],
                "name" => [
                    "required",
                    "min:2",
                    "max:100",
                    "regex:/^[а-яёА-ЯЁa-zA-Z0-9\-\.\_]+$/u"
                ],
                "email" => [
                    "required",
                    "email",
                    "unique:users,email"
                ],
                "phone" => [
                    'nullable',
                    'string',
                    'min:7',
                    'max:20',
                    'regex:/^\+?[0-9\s\-\(\)]{7,20}$/',
                    "unique:users,phone"
                ],

                "password" => [
                    "required",
                    "max:50",
                    "confirmed",
                    Password::defaults()
                ]
            ],
            [
                'avatar.image' => 'Файл должен быть изображением.',
                'avatar.mimes' => 'Допустимые форматы картинки: jpeg, png, jpg, webp.',
                'avatar.max' => 'Размер картинки не должен превышать 2 МБ.',
                'name.required' => 'Введите имя.',
                'name.min' => 'Имя должно содержать минимум 2 символа.',
                'name.max' => 'Имя не должно превышать 100 символов.',
                'name.regex' => 'Имя может содержать кириллицу, латиницу, цифры, тире, точки и нижнее подчёркивание.',
                'email.required' => 'Введите электронную почту.',
                'email.email' => 'Некорректная почта.',
                'email.unique' => 'Такая почта уже занята.',
                'phone.min' => 'Номер телефона должен содержать минимум 7 символов.',
                'phone.max' => 'Номер телефона не должен превышать 20 символов.',
                'phone.unique' => 'Этот номер телефона уже занят.',
                'phone.regex' => 'Номер телефона содержит возможный знак "+", числа, прлбелы, тире и круглые скобки.',
                'password.required' => 'Введите пароль.',
                'password.max' => 'Пароль не должен превышать 50 символов.',
                'password.confirmed' => 'Пароли не совпадают.',
                'password.min' => 'Пароль должен содержать минимум 8 символов.',
            ]
        );

        $avatarPath = null;
        if ($request->hasFile('avatar'))
            $avatarPath = $request->file('avatar')->store('avatars', 'public');

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'avatar' => $avatarPath
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('index');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(
            [
                "email" => [
                    "required",
                    "email",
                    "exists:users,email"
                ],
                "password" => [
                    "required",
                ]
            ],
            [
                'email.required' => 'Введите электронную почту.',
                'email.email' => 'Некорректная почта.',
                'email.exists' => 'Такой почты нет на сайте.',
                'password.required' => 'Введите пароль.',
            ]
        );

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if(Auth::user()->role_id == 1){
                return redirect()->route('index');
            }else{
                return redirect()->route('blocked.video');
            }
        }

        return back()->withErrors([
            'password' => 'Неверный пароль.'
        ])->onlyInput('email');
    }

    public function edit()
    {
        return view('user.edit_user');
    }

    public function edit_user(Request $request)
    {
        $user = auth()->user();

        if ($request->filled('phone')) {
            $request->merge([
                'phone' => preg_replace('/\D/', '', $request->phone),
            ]);
        }

        $request->validate(
            [
                "avatar" => [
                    "nullable",
                    "image",
                    "mimes:jpeg,png,jpg,webp",
                    "max:2048"
                ],
                "name" => [
                    "required",
                    "min:2",
                    "max:100",
                    "regex:/^[а-яёА-ЯЁa-zA-Z0-9\-\.\_]+$/u"
                ],
                "phone" => [
                    'nullable',
                    'string',
                    'min:7',
                    'max:20',
                    Rule::unique('users', 'phone')->ignore($user->id),
                ],

                "password" => [
                    "nullable",
                    "max:50",
                    "confirmed",
                    Password::defaults(),
                    function ($attribute, $value, $fail) use ($user) {
                        if (Hash::check($value, $user->password)) {
                            $fail('Новый пароль не должен совпадать с текущим.');
                        }
                    }
                ]
            ],
            [
                'avatar.image' => 'Файл должен быть изображением.',
                'avatar.mimes' => 'Допустимые форматы картинки: jpeg, png, jpg, webp.',
                'avatar.max' => 'Размер картинки не должен превышать 2 МБ.',
                'name.required' => 'Введите имя.',
                'name.min' => 'Имя должно содержать минимум 2 символа.',
                'name.max' => 'Имя не должно превышать 100 символов.',
                'name.regex' => 'Имя может содержать кириллицу, латиницу, цифры, тире, точки и нижнее подчёркивание.',
                'phone.min' => 'Номер телефона должен содержать минимум 7 символов.',
                'phone.max' => 'Номер телефона не должен превышать 20 символов.',
                'phone.unique' => 'Этот номер телефона уже занят.',
                'phone.regex' => 'Номер телефона содержит возможный знак "+", числа, прлбелы, тире и круглые скобки.',
                'password.max' => 'Пароль не должен превышать 50 символов.',
                'password.confirmed' => 'Пароли не совпадают.',
                'password.min' => 'Пароль должен содержать минимум 8 символов.',
            ]
        );

        $dataToUpdate = [
            'name' => $request->name,
            'phone' => $request->phone,
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $dataToUpdate['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->filled('password')) {
            $dataToUpdate['password'] = Hash::make($request->password);
        }

        $user = User::findOrFail(auth()->id());
        $user->update($dataToUpdate);

        return redirect()->route('profile');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }
}
