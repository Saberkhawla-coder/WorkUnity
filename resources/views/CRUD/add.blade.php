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
   <header class="bg-amber-300 px-6 py-5 shadow-sm ">
    <div class="mx-auto flex max-w-7xl items-center justify-between">
        <h1 class="text-2xl font-bold text-white tracking-wide">
            <a href="{{ route('home') }}" class="outline-none focus-visible:ring-2 focus-visible:ring-amber-700 rounded-sm">
                WorkUnity
            </a>
        </h1>

        <nav aria-label="Primary">
            <ul class="flex items-center gap-6 text-white md:gap-10">
                <li>
                    <a href="{{ route('home') }}"
                       class="text-lg hover:text-amber-700 transition-colors duration-200 outline-none focus-visible:ring-2 focus-visible:ring-amber-700 rounded-sm">
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('index') }}"
                       class="text-lg hover:text-amber-700 transition-colors duration-200 outline-none focus-visible:ring-2 focus-visible:ring-amber-700 rounded-sm">
                        Employees
                    </a>
                </li>
                <li>
                    <a href="{{ route('add') }}"
                       class="text-lg hover:text-amber-700 transition-colors duration-200 outline-none focus-visible:ring-2 focus-visible:ring-amber-700 rounded-sm">
                        Add
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>
    <h1>Add</h1>
</body>
</html>