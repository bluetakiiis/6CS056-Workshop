@props([
    'student' => null,
    'submitLabel' => 'Save Student',
])

<x-form-input
    name="name"
    label="Full Name"
    :value="$student?->name ?? ''"
    required
/>

<x-form-input
    name="email"
    label="Email Address"
    type="email"
    :value="$student?->email ?? ''"
    required
/>

<x-form-input
    name="phone"
    label="Phone Number"
    type="tel"
    :value="$student?->phone ?? ''"
    required
/>

<x-form-textarea
    name="address"
    label="Address"
    :value="$student?->address ?? ''"
/>

<x-form-input
    name="date_of_birth"
    label="Date of Birth"
    type="date"
    :value="$student?->date_of_birth?->format('Y-m-d') ?? ''"
/>

<div class="mt-6 flex flex-col gap-3 sm:flex-row">
    <button
        type="submit"
        class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:w-auto"
    >
        {{ $submitLabel }}
    </button>
</div>