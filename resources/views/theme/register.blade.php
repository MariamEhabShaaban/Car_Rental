@include('theme.partials.header')

<body class="bg-gray-200 text-gray-800 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Create an Account</h2>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block font-semibold mb-1">Name</label>
                <input type="text" name="name" id="name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <label for="email" class="block font-semibold mb-1">Email Address</label>
                <input type="text" name="email" id="email"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <div>
                <label for="email" class="block font-semibold mb-1">Phone Number</label>
                <input type="text" name="phone" id="phone"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500">
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>
            {{-- <?php if (isset($errors['email'])): ?>
            <p class="text-red-500 text-xs">
                <?= $errors['email'] ?>
            </p>
            <?php endif ?> --}}

            <div>
                <label for="password" class="block font-semibold mb-1">Password</label>
                <input type="password" name="password" id="password"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="block font-semibold mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500">
            </div>
            {{-- <?php if (isset($errors['password'])): ?>
            <p class="text-red-500 text-xs">
                <?= $errors['password'] ?>
            </p>
            <?php endif ?> --}}

            <button type="submit"
                class="w-full bg-gray-700 hover:bg-gray-800 text-white py-2 rounded-lg font-semibold">
                Sign Up
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-4">
            Already have an account?
            <a href="{{ route('login') }}" class="text-gray-700 font-semibold hover:underline">Login</a>
        </p>
    </div>
</body>

@include('theme.partials.footer')
