<x-guest-layout>
    <style>
        
        body {
            height: 100vh;
            background: url("/background.png") no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 350px;
            padding: 30px;
            border-radius: 16px;
            background: rgba(10, 25, 40, 0.85);
            backdrop-filter: blur(10px);
            color: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo h1 {
            font-size: 26px;
            letter-spacing: 2px;
        }

        .logo span {
            color: #4CAF50;
        }

        .title {
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
            opacity: 0.8;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            font-size: 13px;
            margin-bottom: 5px;
            display: block;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            outline: none;
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .options {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .options a {
            color: #4CAF50;
            text-decoration: none;
        }
    </style>

    <div class="login-container">
        <div class="logo">
            <h1>AGRO <span>ERP</span></h1>
        </div>

        <div class="title">
            Вітаємо з поверненням!<br>
            Увійдіть у свій акаунт
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="input-group">
                <label>Email</label>
                <x-text-input id="email"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required autofocus
                    class="w-full bg-transparent text-white border-none outline-none"/>
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <!-- Password -->
            <div class="input-group">
                <label>Пароль</label>
                <x-text-input id="password"
                    type="password"
                    name="password"
                    required
                    class="w-full bg-transparent text-white border-none outline-none"/>
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <!-- Remember + Forgot -->
            <div class="options">
                <label>
                    <input type="checkbox" name="remember">
                    Запам'ятати
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        Забули пароль?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn">
                Увійти
            </button>
        </form>
    </div>
</x-guest-layout>