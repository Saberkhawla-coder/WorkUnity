<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
     @vite('resources/css/app.css')
</head>
<body>
  <header class="bg-amber-400 shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-white text-2xl font-bold tracking-wide">WorkUnity</a>
        <nav class="flex items-center gap-6 text-white">
            <a href="{{ route('home') }}" class="hover:text-amber-100">Home</a>
            <a href="{{ route('employee.index') }}" class="hover:text-amber-100">Employees</a>
            <a href="{{ route('employee.create') }}"
               class="ml-4 bg-white text-amber-600 px-4 py-2 rounded-lg hover:bg-amber-50 transition">
                + Add
            </a>
        </nav>
    </div>
</header>

<main class="max-w-7xl mx-auto px-6 py-10">
    <div class="sm:flex sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">List of employees</h1>
        <a href="{{ route('employee.create') }}"
           class="inline-flex items-center gap-2 mt-4 sm:mt-0 bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl shadow ring-1 ring-black/5">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-linear-to-r from-amber-400 to-amber-500 text-white">
                <tr>
                    <th class="px-4 py-3 text-center text-sm font-semibold">ID</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold">Nom</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold">Prénom</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold">Email</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse ($users as $user)
                    <tr class="hover:bg-amber-50 transition">
                        <td class="px-4 py-3 text-center text-sm text-gray-700">{{ $user->id }}</td>
                        <td class="px-4 py-3 text-center text-sm text-gray-900">{{ $user->nom }}</td>
                        <td class="px-4 py-3 text-center text-sm text-gray-900">{{ $user->prenom }}</td>
                        <td class="px-4 py-3 text-center text-sm text-gray-600">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-center text-sm flex justify-center items-center gap-3">
                            <a href="{{route('employee.show',$user->id)}}" class="text-indigo-600 hover:text-indigo-800 font-medium"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                </a>
                                <a href="{{route('employee.edit', $user->id)}}" class="text-amber-600 hover:text-amber-800 font-medium"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                                </a> 
                                <form action="{{route('employee.destroy',$user->id)}}" method="POST" >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                    </svg>

                                </button>
                                </form>
                               
                           
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-gray-500">Aucun employé trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
  
       

</body>
</html>