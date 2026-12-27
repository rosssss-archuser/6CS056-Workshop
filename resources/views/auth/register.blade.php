<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <main class="flex min-h-screen items-center px-4 py-8 sm:px-6">
        <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Create Account</h1>

            @if ($errors->any())
                <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                    <ul class="list-disc pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-5">
                @csrf
                <x-form-input name="name" label="Name" :value="old('name')" required />
                <x-form-input name="email" label="Email" type="email" :value="old('email')" required />
                <x-form-input name="password" label="Password" type="password" required />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700">Register</button>
            </form>

            <p class="mt-5 text-center text-sm text-gray-600">
                Already registered?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700">Login</a>
            </p>
        </div>
    </main>
</body>
</html>
