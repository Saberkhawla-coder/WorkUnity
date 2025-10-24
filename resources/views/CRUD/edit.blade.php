<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    @vite('resources/css/app.css')
</head>
<body class=" min-h-screen flex flex-col">



  <!-- Form Section -->
   <main class="flex  items-center justify-center  my-24">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-lg">
        <h2 class="text-2xl font-bold text-amber-500 mb-6 text-center">Edit Employee</h2>
        
        <form action="{{route('employee.update', $employee)}}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-medium mb-2">Nom</label>
                <input type="text" name="nom" value="{{ $employee->nom }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400 transition" />
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Prénom</label>
                <input type="text" name="prenom" value="{{ $employee->prenom }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400 transition" />
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Poste</label>
                <input type="text" name="post" value="{{ $employee->post }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400 transition" />
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" value="{{ $employee->email }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400 transition" />
            </div>

            <div class="flex justify-between items-center pt-4">
                <a href="{{ route('employee.index') }}" 
                   class="text-amber-500 font-medium hover:underline">← Back</a>

                <button type="submit" 
                        class="bg-amber-500 hover:bg-amber-600 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
                    Update
                </button>
            </div>
        </form>
    </div>
  </main>

</body>
</html>
