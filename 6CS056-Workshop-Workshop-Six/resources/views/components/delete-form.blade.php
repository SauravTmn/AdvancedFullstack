@props(['action'])

<form action="{{ $action }}" method="POST" class="inline" onsubmit="return confirm('Delete this record?');">
    @csrf
    @method('DELETE')

    <button type="submit" class="cursor-pointer text-sm font-medium text-red-600 hover:underline">Delete</button>
</form>
