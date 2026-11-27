<x-layouts.app title="Login">
    <h1>Login</h1>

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

        <button type="submit" class="btn btn-primary">Login</button>
    </form>
</x-layouts.app>
