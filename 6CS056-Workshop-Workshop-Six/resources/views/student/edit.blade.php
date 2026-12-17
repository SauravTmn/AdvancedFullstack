<x-layouts.app title="Edit Student">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-4 text-2xl font-bold text-gray-900">Edit Student</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <x-students.form :student="$student" :action="route('students.update', $student)" submit-label="Update Student" />

            <div class="mt-2 flex flex-wrap gap-4 text-sm text-gray-600">
                <a href="{{ route('students.show', $student) }}" class="hover:text-gray-900 hover:underline">View</a>
                <a href="{{ route('students.index') }}" class="hover:text-gray-900 hover:underline">Back to Students</a>
            </div>
        </div>
    </div>
</x-layouts.app>
