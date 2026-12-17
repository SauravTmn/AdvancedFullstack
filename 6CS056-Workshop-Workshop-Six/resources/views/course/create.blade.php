<x-layouts.app title="Create Course">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-4 text-2xl font-bold text-gray-900">Create Course</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            @php
                $course = new \App\Models\Course();
            @endphp

            <x-courses.form :course="$course" :action="route('courses.store')" submit-label="Create Course" />

            <div class="mt-2">
                <a href="{{ route('courses.index') }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">Back to Courses</a>
            </div>
        </div>
    </div>
</x-layouts.app>
