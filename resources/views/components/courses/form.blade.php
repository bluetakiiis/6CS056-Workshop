@props([
    'course' => null,
    'submitLabel' => 'Save Course',
])

<x-form-input name="name" label="Course Name" :value="$course?->name ?? ''" required />
<x-form-input name="code" label="Course Code" :value="$course?->code ?? ''" required />
<x-form-textarea name="description" label="Description" :value="$course?->description ?? ''" />
<x-form-input name="credit_hours" label="Credit Hours" type="number" :value="$course?->credit_hours ?? ''" required />

<div class="mt-6 flex flex-col gap-3 sm:flex-row">
    <button
        type="submit"
        class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:w-auto"
    >
        {{ $submitLabel }}
    </button>
</div>