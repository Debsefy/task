<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Task
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow rounded">

                {{-- ✅ SHOW VALIDATION ERRORS --}}
                @if ($errors->any())
                    <div class="mb-4 text-red-600">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf

                    <div>
                        <label>Title</label><br>
                        <input type="text" name="title"
                               class="border rounded w-full p-2"
                               value="{{ old('title') }}" required>
                    </div>

                    <br>

                    <div>
                        <label>Description</label><br>
                        <textarea name="description"
                                  class="border rounded w-full p-2">{{ old('description') }}</textarea>
                    </div>

                    <br>

                    {{-- ✅ THIS WAS MISSING --}}
                    <div>
                        <label>Status</label><br>
                        <select name="status" class="border rounded w-full p-2" required>
                            <option value="">-- Select status --</option>
                            <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>
                        </select>
                    </div>

                    <br>

                    <div>
                        <label>Due Date</label><br>
                        <input type="date" name="due_date"
                               class="border rounded w-full p-2"
                               value="{{ old('due_date') }}">
                    </div>

                    <br>

                    <button class="bg-blue-600 text-white px-4 py-2 rounded">
                        Save Task
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
