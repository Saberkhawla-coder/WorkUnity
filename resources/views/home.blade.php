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
  
    <!-- paste after the closing </header> -->
<main class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-10 items-center">
    <!-- text block -->
    <div class="space-y-6">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 leading-tight">
            Manage your team <span class="text-amber-500">the easy way.</span>
        </h1>
        <p class="text-gray-600 text-lg">
            WorkUnity lets you add, edit and organise employee records in seconds—no spreadsheets, no hassle.
        </p>

        <div class="flex flex-wrap gap-4 pt-2">
            <a href="{{ route('employee.create') }}"
               class="inline-block bg-amber-500 text-white px-5 py-3 rounded-lg hover:bg-amber-600 transition shadow">
                Add Employee
            </a>
            <a href="{{ route('employee.index') }}"
               class="inline-block bg-white text-amber-600 border border-amber-300 px-5 py-3 rounded-lg hover:bg-amber-50 transition">
                Browse Employees
            </a>
        </div>
    </div>

    <!-- decorative graphic / placeholder -->
    <div class="flex justify-center">
        <svg class="w-72 h-72 text-amber-200" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
        </svg>
    </div>
</main>

<!-- optional footer -->
<footer class="mt-24 border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-6 py-8 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} WorkUnity. All rights reserved.
    </div>
</footer>
</body>
</html>