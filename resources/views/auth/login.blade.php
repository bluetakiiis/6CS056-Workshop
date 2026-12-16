<x-layouts.app title="Login">
    <div class="mx-auto w-full max-w-md py-4 md:py-8">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Login</h1>

            <form action="{{ route('login.attempt') }}" method="POST">
                @csrf

                <x-form-input
                    name="email"
                    label="Email"
                    type="email"
                    required
                />

                <x-form-input
                    name="password"
                    label="Password"
                    type="password"
                    required
                />

                <button
                    type="submit"
                    class="mt-2 inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    Login
                </button>
            </form>

            <p class="mt-4 text-center text-sm text-gray-600">
                Don't have an account?
                <a
                    href="{{ route('register') }}"
                    class="font-medium text-blue-600 hover:text-blue-800 hover:underline"
                >
                    Register
                </a>
            </p>
        </div>
    </div>
</x-layouts.app>