<x-layouts.app title="Edit Student">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Student</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
            <form
                action="{{ route('students.update', $student) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <x-students.form
                    :student="$student"
                    submit-label="Update Student"
                />
            </form>
        </div>

        <p class="mt-4">
            <a
                href="{{ route('students.show', $student) }}"
                class="text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline"
            >
                Back to Student Details
            </a>
        </p>
    </div>
</x-layouts.app>