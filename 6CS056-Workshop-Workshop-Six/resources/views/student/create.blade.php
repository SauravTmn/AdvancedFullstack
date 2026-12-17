<x-layouts.app title="Create Student">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-4 text-2xl font-bold text-gray-900">Create Student</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            @php
                $student = new \App\Models\Student();
            @endphp

            <x-students.form :student="$student" :action="route('students.store')" submit-label="Create Student" />

            <div class="mt-2">
                <a href="{{ route('students.index') }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">Back to Students</a>
            </div>
        </div>
    </div>
</x-layouts.app>
