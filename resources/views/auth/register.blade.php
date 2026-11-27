<x-layouts.app title="Register">
    <h1>Register</h1>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <x-form-input
            name="name"
            label="Name"
            required
        />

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

        <x-form-input
            name="password_confirmation"
            label="Confirm Password"
            type="password"
            required
        />

        <button type="submit" class="btn btn-primary">Register</button>
    </form>
</x-layouts.app>
