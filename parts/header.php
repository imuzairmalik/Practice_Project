<?php
session_start();
// require_once '../includes/db-conns.php';
?>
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
                Php<span class="text-teal-600">Practice</span>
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

                <a href="../includes/logout.php" class="group inline-block">
                    <div
                        class="flex items-center gap-3 px-3 py-2 rounded-xl border border-gray-200 bg-white shadow-sm hover:shadow-md hover:border-red-200 hover:bg-red-50 transition-all duration-200 active:scale-95">
                        <div
                            class="flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 group-hover:bg-red-100 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 text-gray-500 group-hover:text-red-600 transition" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-700 group-hover:text-red-600 transition">
                            Logout
                        </span>
                    </div>
                </a>

            </div>

        </nav>
    </header>