
    <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                <!-- Total Tasks -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Total Tasks</h3>
                    <p class="text-3xl font-bold">{{ $totalTasks }}</p>
                </div>

                <!-- Pending Tasks -->
                <div class="bg-yellow-100 p-6 rounded-lg shadow">
                    <h3 class="text-gray-600">Pending</h3>
                    <p class="text-3xl font-bold">{{ $pendingTasks }}</p>
                </div>

                <!-- Completed Tasks -->
                <div class="bg-green-100 p-6 rounded-lg shadow">
                    <h3 class="text-gray-600">Completed</h3>
                    <p class="text-3xl font-bold">{{ $completedTasks }}</p>
                </div>

                <!-- Overdue Tasks -->
                <div class="bg-red-100 p-6 rounded-lg shadow">
                    <h3 class="text-gray-600">Overdue</h3>
                    <p class="text-3xl font-bold">{{ $overdueTasks }}</p>
                </div>

            </div>

            <!-- Quick Action -->
            <div class="mt-8">
                <a href="{{ route('tasks.index') }}"
                   class="px-6 py-3 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    View My Tasks
                </a>
            </div>

        </div>
    </div>
</x-app-layout>             


