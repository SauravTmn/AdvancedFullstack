<x-layouts.app title="Course Details">
    <div class="mx-auto w-full max-w-3xl">
        <h1 class="mb-4 text-2xl font-bold text-gray-900">Course Details</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <p class="text-sm text-gray-500">ID</p>
                    <p class="font-medium text-gray-900">{{ $course->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="font-medium text-gray-900">{{ $course->name }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="font-medium text-gray-900">{{ $course->description }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Duration</p>
                    <p class="font-medium text-gray-900">{{ $course->duration }} weeks</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Fee</p>
                    <p class="font-medium text-gray-900">{{ $course->fee }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Difficulty</p>
                    <p class="font-medium text-gray-900">{{ $course->difficulty }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Active</p>
                    <p class="font-medium text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</p>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('courses.edit', $course) }}" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit Course</a>
                <a href="{{ route('courses.index') }}" class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Back to Courses</a>
            </div>
        </div>
    </div>
</x-layouts.app>
