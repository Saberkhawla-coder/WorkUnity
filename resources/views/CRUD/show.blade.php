<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Details</title>
    @vite('resources/css/app.css')
</head>
<body class="flex flex-col">

 
  <!-- Employee Info Section -->
  <main class=" flex items-center justify-center py-24">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md text-center">
        <h2 class="text-2xl font-bold text-amber-500 mb-6">Employee Details</h2>

        <div class="space-y-4 text-left">
            <div class="flex justify-between border-b pb-2">
                <span class="font-semibold text-gray-600">Nom:</span>
                <span class="text-gray-800">{{ $employee->nom }}</span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="font-semibold text-gray-600">Prénom:</span>
                <span class="text-gray-800">{{ $employee->prenom }}</span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="font-semibold text-gray-600">Poste:</span>
                <span class="text-gray-800">{{ $employee->post }}</span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="font-semibold text-gray-600">Email:</span>
                <span class="text-gray-800">{{ $employee->email }}</span>
            </div>
        </div>

        <div class="mt-8 flex justify-center">
            <a href="{{ route('employee.index') }}"
               class="flex items-center gap-2 text-amber-500 font-medium hover:underline">
                ← Back to Employees
            </a>
        </div>
    </div>
  </main>

</body>
</html>
