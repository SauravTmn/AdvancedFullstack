<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-4 text-2xl font-bold text-gray-900">Edit Course</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <x-courses.form :course="$course" :action="route('courses.update', $course)" submit-label="Update Course" />

            <div class="mt-2 flex flex-wrap gap-4 text-sm text-gray-600">
                <a href="{{ route('courses.show', $course) }}" class="hover:text-gray-900 hover:underline">View</a>
                <a href="{{ route('courses.index') }}" class="hover:text-gray-900 hover:underline">Back to Courses</a>
            </div>
        </div>
    </div>
</x-layouts.app>
