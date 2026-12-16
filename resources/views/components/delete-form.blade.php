@props([
    'action',
    'message' => 'Are you sure you want to delete this record?',
])

<form
    action="{{ $action }}"
    method="POST"
    onsubmit="return confirm(@js($message))"
>
    @csrf
    @method('DELETE')
    <button
        type="submit"
        class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500"
    >
        Delete
    </button>
</form>