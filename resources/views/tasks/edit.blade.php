<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Task
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow rounded">

                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf
                    @method('PUT')

                    <div>
                        <label>Title</label><br>
                        <input type="text" name="title"
                               value="{{ old('title', $task->title) }}"
                               class="border rounded w-full p-2" required>
                    </div>

                    <br>

                    <div>
                        <label>Description</label><br>
                        <textarea name="description"
                                  class="border rounded w-full p-2">{{ old('description', $task->description) }}</textarea>
                    </div>

                    <br>

                    <div>
                        <label>Status</label><br>
                        <select name="status" class="border rounded w-full p-2">
                            <option value="pending" @selected($task->status === 'pending')>Pending</option>
                            <option value="completed" @selected($task->status === 'completed')>Completed</option>
                        </select>
                    </div>

                    <br>

                    <div>
                        <label>Due Date</label><br>
                        <input type="date" name="due_date"
                               value="{{ old('due_date', $task->due_date) }}"
                               class="border rounded w-full p-2">
                    </div>

                    <br>

                    <button class="bg-blue-600 text-white px-4 py-2 rounded">
                        Update Task
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
