<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>ToDoList</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
</head>

<body>
    <div class="bg-white h-screen sm:max-w-[750px] flex flex-col mx-auto">
        <!-- Navbar -->
        <nav class="bg-white p-4 rounded-lg shadow mx-6 mt-6 flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <a href="{{ route('home') }}" class="text-xl font-bold">Hi, {{ $user->name }}!</a>
            </div>

            <!-- Menu -->
            <div class="flex items-center space-x-6">
                <form method="POST" action="{{ route('log_out') }}">
                    @csrf
                    <button type="submit" class="text-gray-500 font-medium hover:text-black">
                        <span class="material-symbols-outlined">
                            logout
                        </span>
                    </button>
                </form>
            </div>
        </nav>
        <!-- End Navbar -->

        <div class="flex justify-between items-center p-6">
            <div>
                <div class="flex items-center">
                    <p class="text-l font-bold mr-1">To Dos: </p>
                    <span class="mr-1 text-l font-bold">
                        {{ $tasks->where('completed', false)->count() }}
                    </span>
                    <span class="text-gray-500">|</span>
                    <p class="text-l font-bold ml-1 mr-1">Completed: </p>
                    <span class="text-l font-bold">
                        {{ $tasks->where('completed', true)->count() }}
                    </span>
                </div>

                <div class="flex items-center mt-2">
                    @if ($tasks->count() === 0)
                        <p class="mt-6 text-xl font-bold">No tasks yet!</p>
                    @elseif ($tasks->where('completed', false)->count() > 0)
                        <p class="mt-6 text-xl font-bold">
                            {{ $tasks->where('completed', false)->count() }} more to go!
                        </p>
                    @elseif ($tasks->where('completed', true)->count() == $tasks->count())
                        <p class="mt-6 text-xl font-bold">Congrats you finished your list!</p>
                    @endif
                </div>
            </div>
            <form method="GET" action="{{ route('home') }}" class="flex gap-2">

                <div class="flex items-center border border-gray-300 rounded-md p-2">
                    <input name="search" value="{{ request('search') }}" class="focus:outline-none" type="text"
                        placeholder="Search tasks...">

                    <button type="submit" class="ml-1">
                        <span class="material-symbols-outlined">search</span>
                    </button>

                    @if (request('search'))
                        <a href="{{ route('home', ['filter' => request('filter')]) }}"
                            class="ml-1 text-gray-400 hover:text-black">
                            <span class="material-symbols-outlined">close</span>
                        </a>
                    @endif
                </div>

                <select name="filter" onchange="this.form.submit()" class="border border-gray-300 rounded-md p-2">
                    <option value="All" {{ request('filter') === 'All' ? 'selected' : '' }}>All</option>
                    <option value="To Dos" {{ request('filter') === 'To Dos' ? 'selected' : '' }}>To Dos</option>
                    <option value="Completed" {{ request('filter') === 'Completed' ? 'selected' : '' }}>Completed
                    </option>
                </select>

            </form>


        </div>


        <div class="flex-1 overflow-y-auto p-6">
            {{-- <p class="mb-8 text-xl font-bold">Hi, {{ $user->name }}!</p> --}}

            @php
                $filter = request('filter', 'All');
                $search = request('search');

                if ($filter === 'To Dos') {
                    $filteredTasks = $tasks->where('completed', false);
                } elseif ($filter === 'Completed') {
                    $filteredTasks = $tasks->where('completed', true);
                } else {
                    $filteredTasks = $tasks;
                }

                if ($search) {
                    $filteredTasks = $filteredTasks->filter(function ($task) use ($search) {
                        return stripos($task->task, $search) !== false;
                    });
                }
            @endphp

            @if ($message = session('success'))
                <div class="mb-4 text-green-600">
                    {{ $message }}
                </div>
            @endif


            @foreach ($filteredTasks as $task)
                <div class="bg-white p-4 rounded-lg shadow mt-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <form action="{{ route('task.toggle', $task->id) }}" method="POST"
                                id="toggle-form-{{ $task->id }}">
                                @csrf
                                @method('PATCH')
                                <input type="checkbox"
                                    onchange="document.getElementById('toggle-form-{{ $task->id }}').submit();"
                                    {{ $task->completed ? 'checked' : '' }}
                                    class="cursor-pointer peer mr-2 h-4 w-4 appearance-none rounded bg-gray-200
                               checked:bg-white checked:before:content-['✓']
                               checked:before:text-black checked:before:text-lg
                               checked:before:flex checked:before:justify-center
                               checked:before:items-center checked:before:w-full
                               checked:before:h-full">
                            </form>
                            <p
                                class="break-words w-full max-w-md ml-2 text-gray-800 text-l {{ $task->completed ? 'line-through' : '' }}">
                                {{ $task->task }}
                            </p>
                        </div>
                        <form action="{{ route('task.delete', $task->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-400 text-xs cursor-pointer">Remove.</button>
                        </form>
                    </div>
                </div>
            @endforeach

        </div>

        <div class="bg-white p-4 rounded-lg shadow mx-6 my-6">
            @if ($errors->any())
                <div class="mb-4 mx-auto flex justify-center">
                    <div class="list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif
            <form action="{{ route('task.create') }}" method="POST">
                @csrf
                <div class="flex items-center">
                    <input name="task" type="text" placeholder="Add to do item" class="flex-1 p-2 mr-2">
                    <button type="submit">
                        <span class="material-symbols-outlined">
                            add_circle
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
