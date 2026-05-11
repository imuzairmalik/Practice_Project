<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Php Practice</title>
</head>

<body>
    <header class="sticky top-0 z-50 bg-white shadow-lg h-[70px] border-b border-gray-200">
        <nav class="mx-auto px-6 h-full flex items-center justify-between">

            <a href="#" class="text-xl font-semibold text-gray-800 tracking-tight">
                Php<span class="text-teal-500">Practice</span>
            </a>

            <ul class="hidden md:flex items-center gap-6 text-sm">

                <li>
                    <a href="../views/dashboard.php"
                        class="px-3 py-2 rounded-full text-gray-600 hover:text-teal-500 hover:bg-teal-50 transition">
                        Home
                    </a>
                </li>

                <li>
                    <a href="#"
                        class="px-3 py-2 rounded-full text-gray-600 hover:text-teal-500 hover:bg-teal-50 transition">
                        About
                    </a>
                </li>

                <li>
                    <a href="#"
                        class="px-3 py-2 rounded-full text-gray-600 hover:text-teal-500 hover:bg-teal-50 transition">
                        Services
                    </a>
                </li>

                <li>
                    <a href="#"
                        class="px-3 py-2 rounded-full text-gray-600 hover:text-teal-500 hover:bg-teal-50 transition">
                        Contact
                    </a>
                </li>

            </ul>

            <div class="flex items-center gap-3">

                <a href="#" class="group">
                    <div class="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-lg 
                    bg-white hover:bg-teal-50 transition active:scale-95">



                        <span class="font-semibold text-gray-700 group-hover:text-teal-500">
                            Explore
                        </span>
                    </div>
                </a>

            </div>

        </nav>
    </header>