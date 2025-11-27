<!DOCTYPE html>
<html lang="en" data-theme="business">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" href="{{ asset('icon.png') }}" type="image/x-icon">
    <title>Todo Apps</title>
</head>

<body>

    <div class="navbar bg-base-100 shadow-sm mb-8">
        <a class="btn btn-ghost text-xl">TODO Apps</a>
    </div>

    <form action="/todo" method="POST">
        @error('todo')
        <div role="alert" class="alert alert-error alert-soft">
            <span>{{ $message }}</span>
        </div>
        @enderror
        <div class="container mx-auto flex gap-2">
            <!-- Nothing in life is to be feared, it is only to be understood. Now is the time to understand more, so that we may fear less. - Marie Curie -->
            @csrf
            <textarea class="textarea textarea-xl grow" placeholder="add your todo here" name="todo"></textarea>
            <button class="btn btn-neutral btn-xl self-center" type="submit">
                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 7.757v8.486M7.757 12h8.486M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </button>
        </div>
    </form>

    <div class="container mx-auto my-8">
        <div class="indicator cursor-pointer" onclick="window.location.href='/todo'">
            <span class="indicator-item badge badge-info">{{$todos->count()}}</span>
            <div class="hover:bg-base-200 bg-base-300 grid h-16 px-4 place-items-center rounded-xl">All Taks</div>
        </div>

        <div class="indicator cursor-pointer" onclick="window.location.href='/todo?completed=true'">
            <span class="indicator-item badge badge-info">{{$todos->where('completed', true)->count()}}</span>
            <div class="hover:bg-base-200 bg-base-300 grid h-16 px-4 place-items-center rounded-xl">Completed Taks</div>
        </div>

        <div class="indicator cursor-pointer" onclick="window.location.href='/todo?completed=false'">
            <span class="indicator-item badge badge-info">{{$todos->where('completed', false)->count()}}</span>
            <div class="hover:bg-base-200 bg-base-300 grid h-16 px-4 place-items-center rounded-xl">Uncompleted Taks</div>
        </div>
    </div>


    @foreach ($todos as $todo)

    @if (request()->query('completed') === null
    || request()->query('completed') === 'false' && $todo['completed'] == false
    || request()->query('completed') === 'true' && $todo['completed'] == true)


    <div class="container mx-auto my-10">
        <ul class="list bg-base-100 rounded-box shadow-md">
            <li class="list-row">
                <div class="list-col-grow">
                    <p>{{$todo['message']}}</p>
                </div>

                <form action="/todo/{{$todo['id']}}" method="POST">
                    @method('PUT')
                    @csrf
                    <button class="btn btn-square {{ $todo['completed'] ? 'btn-success' : 'btn-ghost' }}">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                        </svg>
                    </button>
                </form>


                <form action="/todo/{{$todo['id']}}" method="POST">
                    @method('DELETE')
                    @csrf
                    <button class="btn btn-square btn-error" type="submit">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1-1 1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                        </svg>
                    </button>
                </form>
            </li>
        </ul>
    </div>

    @endif
    @endforeach

</body>

</html>