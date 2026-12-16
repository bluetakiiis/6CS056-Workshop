<x-layouts.app title="Course Details">
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Course Details</h1>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <dt class="text-sm text-gray-500">Name</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $course->name }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Code</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $course->code }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Credit Hours</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $course->credit_hours }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Description</dt>
                <dd class="mt-1 text-gray-900">
                    {{ $course->description ?: 'No description provided' }}
                </dd>
            </div>
        </dl>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-3">
        <a
            href="{{ route('courses.index') }}"
            class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
            Back to Courses
        </a>

        @can('manage-course', $course)
            <a
                href="{{ route('courses.edit', $course) }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                Edit Course
            </a>

            <x-delete-form
                :action="route('courses.destroy', $course)"
                message="Are you sure you want to delete this course?"
            />
        @endcan
    </div>
</x-layouts.app>