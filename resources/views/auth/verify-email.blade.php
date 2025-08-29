@include('theme.partials.header')

<body class="bg-gray-300">
    <div class="py-16">
        <div class="flex bg-white rounded-lg shadow-lg overflow-hidden mx-auto max-w-sm lg:max-w-4xl">
            <!-- Left Image -->
            <div class="hidden lg:block lg:w-1/2 bg-cover bg-center"
                style="background-image: url('https://bluesky.cdn.imgeng.in/cogstock-images/volvo-487536c0d02d18ddb96e37966fb42db90e498ec6.jpg?width=1110.jpg');">
            </div>

            <!-- Right Content -->
            <div class="w-full p-8 lg:w-1/2">
                <h2 class="text-2xl font-semibold text-gray-700 text-center mb-6">Car Rent Website</h2>

                <div class="mb-4 text-sm text-gray-600 text-center">
                    {{ __('Thanks for signing up! Before getting started, please verify your email address by clicking on the link we just emailed to you. If you didn\'t receive the email, we will gladly send you another.') }}
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-4 font-medium text-sm text-green-600 text-center">
                        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                    </div>
                @endif

                <div class="mt-6">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit"
                            class="w-full bg-gray-600 text-white font-bold py-2 px-4 rounded hover:bg-gray-500">
                            {{ __('Resend Verification Email') }}
                        </button>
                    </form>
                </div>

                <div class="mt-4 text-center">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="underline text-sm text-gray-600 hover:text-gray-900 focus:outline-none">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('theme.partials.footer')
