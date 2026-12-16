<x-layouts.app title="Create Course">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Create Course</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
            <form action="{{ route('courses.store') }}" method="POST">
                @csrf

                <x-courses.form submit-label="Create Course" />
            </form>
        </div>

        <p class="mt-4">
            <a
                href="{{ route('courses.index') }}"
                class="text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline"
            >
                Back to Courses
            </a>
        </p>
    </div>
</x-layouts.app>