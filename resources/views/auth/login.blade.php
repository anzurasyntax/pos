<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .bg-waves {
            background: linear-gradient(180deg, #4f8bff, #2e6ee6);
            position: relative;
            overflow: hidden;
        }
        .bg-waves::before,
        .bg-waves::after {
            content: "";
            position: absolute;
            width: 180%;
            height: 180%;
            top: -40%;
            left: -40%;
            background: radial-gradient(circle, rgba(255,255,255,0.15), transparent 60%);
            border-radius: 40%;
            animation: rotate 20s linear infinite;
        }
        .bg-waves::after { animation-duration: 35s; opacity: .6; }
        @keyframes rotate { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        .input-field {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid #d2dce7;
            transition: 0.25s;
        }
        .input-field:focus { background: white; border-color: #4f8bff; }

        .btn-login {
            background: linear-gradient(90deg, #4f8bff, #2e6ee6);
            transition: 0.25s;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0px 8px 20px rgba(40, 90, 200, 0.25); }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100">

<div class="flex w-[900px] h-[520px] bg-white rounded-3xl shadow-xl overflow-hidden">

    <!-- Left Blue Section -->
    <div class="bg-waves w-1/2 flex flex-col items-center justify-center text-white px-10">
        <h1 class="text-4xl font-bold mb-4">BLUEBACK</h1>
        <p class="text-lg opacity-90">We make it for you</p>
    </div>

    <!-- Right Login Section -->
    <div class="w-1/2 bg-white flex items-center justify-center p-10">
        <div class="w-full">

            <h2 class="text-3xl font-bold text-center text-blue-600 mb-1">Welcome</h2>
            <p class="text-center text-gray-500 mb-6">Login to continue</p>

            <!-- Error (Invalid credentials) -->
            @if ($errors->has('login'))
                <p class="text-red-600 text-center mb-4">{{ $errors->first('login') }}</p>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="space-y-5">

                    <!-- Username -->
                    <div>
                        <label class="text-gray-700 text-sm mb-2 block">Username</label>
                        <input
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            placeholder="Enter Username"
                            class="input-field w-full px-4 py-3 rounded-xl"
                        />
                        @error('username')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="text-gray-700 text-sm mb-2 block">Password</label>
                        <input
                            name="password"
                            type="password"
                            placeholder="Enter Password"
                            class="input-field w-full px-4 py-3 rounded-xl"
                        />
                        @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between -mt-2">
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" name="remember" class="w-4 h-4">
                            <span class="text-sm text-gray-600">Remember me</span>
                        </label>
                        <a href="#" class="text-sm text-gray-500 hover:text-blue-500">Forgot password?</a>
                    </div>

                    <!-- Login Button -->
                    <button
                        type="submit"
                        class="btn-login w-full text-white py-3 rounded-xl font-semibold text-lg"
                    >
                        LOGIN
                    </button>

                    <p class="text-center text-sm text-gray-600">
                        Don’t have an account?
                        <a href="#" class="text-blue-600 font-semibold">Sign Up</a>
                    </p>

                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>
