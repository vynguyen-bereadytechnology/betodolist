<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Sign Up</h2>

            @if ($message = session('success'))
                <div class="mb-4 text-green-600">
                    {{ $message }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-4">
                    <ul class="text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sign_up.post')}}" method="post" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input name="name" type="text" value="{{ old('name') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition-all"
                        placeholder="name" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition-all"
                        placeholder="your@email.com" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input name="password" type="password" value="{{ old('password') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition-all"
                        placeholder="••••••••" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Comfirm Password</label>
                    <input name="password_confirmation" type="password" value="{{ old('password_confirmation') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition-all"
                        placeholder="••••••••" />
                </div>

                <button
                    class="w-full bg-gray-800 hover:bg-black text-white font-medium py-2.5 rounded-lg transition-colors">
                    Sign Up
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-800">
                You have an account?
                <a href="{{ route('sign_in') }}" class="text-gray-800 hover:text-black font-medium">Sign In</a>
            </div>
        </div>
    </div>

</body>

</html>
