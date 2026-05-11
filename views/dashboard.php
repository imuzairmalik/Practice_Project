<?php
include_once '../parts/header.php';
?>
<?php if (isset($_SESSION['current_user_id'])) {
    if ($_SESSION['current_user_role'] == 'admin') {
        header('location:http://php-practice.test/views/admindashboard.php');

    } ?>
    <main class="bg-stone-50">
        <div class="mb-10 p-10">

            <div class="flex items-center justify-between">

                <div>
                    <h1 class="text-3xl font-bold text-gray-800 tracking-tight">
                        Dashboard
                    </h1>

                    <p class="text-gray-500 mt-1 italic text-sm">
                        <span class="font-semibold"> Welcome back 👋</span> Explore our Services
                    </p>
                </div>

            </div>

            <div class="mt-5 h-[2px] w-full bg-gradient-to-r from-teal-500/30 via-gray-200 to-transparent rounded-full">
            </div>

        </div>
        <section class="w-[86%] mx-auto">

            <div class="bg-stone-50 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[20px] my-4 p-6">
                <a class="active:scale-95" href="usersdata.php">
                    <div
                        class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                        <div>
                            <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                My Profile
                            </h1>
                            <p class="text-sm text-gray-500">
                                Visit my profile
                            </p>
                        </div>

                        <div
                            class="text-2xl transform transition duration-300 group-hover:translate-x-1 group-hover:scale-110">
                            →
                        </div>
                    </div>
                </a>
                <a class="active:scale-95" href="no-check.php">
                    <div
                        class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                        <div>
                            <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                Even Odd Numbers
                            </h1>
                            <p class="text-sm text-gray-500">
                                Check even odd instantly
                            </p>
                        </div>

                        <div
                            class="text-2xl transform transition duration-300 group-hover:translate-x-1 group-hover:scale-110">
                            →
                        </div>
                    </div>
                </a>
                <a class="active:scale-95" href="grade-calc.php">
                    <div
                        class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                        <div>
                            <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                Grade Calculator
                            </h1>
                            <p class="text-sm text-gray-500">
                                Calculate Your Grades Quickly
                            </p>
                        </div>

                        <div
                            class="text-2xl transform transition duration-300 group-hover:translate-x-1 group-hover:scale-110">
                            →
                        </div>
                    </div>
                </a>
                <a class="active:scale-95" href="table-gen.php">
                    <div
                        class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                        <div>
                            <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                Table Genrator
                            </h1>
                            <p class="text-sm text-gray-500">
                                Generate Table Quickly
                            </p>
                        </div>

                        <div
                            class="text-2xl transform transition duration-300 group-hover:translate-x-1 group-hover:scale-110">
                            →
                        </div>
                    </div>
                </a>
                <a class="active:scale-95" href="palindrome.php">
                    <div
                        class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                        <div>
                            <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                Palindrome
                            </h1>
                            <p class="text-sm text-gray-500">
                                Check wether palindrome or Not
                            </p>
                        </div>

                        <div
                            class="text-2xl transform transition duration-300 group-hover:translate-x-1 group-hover:scale-110">
                            →
                        </div>
                    </div>
                </a>

                <a class="active:scale-95" href="file-handling.php">
                    <div
                        class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                        <div>
                            <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                Profile Picture
                            </h1>
                            <p class="text-sm text-gray-500">
                                Change your DP
                            </p>
                        </div>

                        <div
                            class="text-2xl transform transition duration-300 group-hover:translate-x-1 group-hover:scale-110">
                            →
                        </div>
                    </div>
                </a>
                <a class="active:scale-95" href="rpg.php">
                    <div
                        class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                        <div>
                            <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                Randrom Password Generator
                            </h1>
                            <p class="text-sm text-gray-500">
                                Generate a random password for your account
                            </p>
                        </div>

                        <div
                            class="text-2xl transform transition duration-300 group-hover:translate-x-1 group-hover:scale-110">
                            →
                        </div>
                    </div>
                </a>
                <a href="word-count.php" class="group block">
                    <div
                        class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                        <div>
                            <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                Word Counter
                            </h1>
                            <p class="text-sm text-gray-500">
                                Count words instantly
                            </p>
                        </div>

                        <div
                            class="text-2xl transform transition duration-300 group-hover:translate-x-1 group-hover:scale-110">
                            →
                        </div>
                    </div>
                </a>
                <a class="active:scale-95" href="radio.php">
                    <div
                        class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                        <div>
                            <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                Radio and CheckBoxes
                            </h1>
                            <p class="text-sm text-gray-500">
                                Practice
                            </p>
                        </div>

                        <div
                            class="text-2xl transform transition duration-300 group-hover:translate-x-1 group-hover:scale-110">
                            →
                        </div>
                    </div>
                </a>
                <a class="active:scale-95" href="mailer.php">
                    <div
                        class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                        <div>
                            <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                Feedback
                            </h1>
                            <p class="text-sm text-gray-500">
                                We value your words
                            </p>
                        </div>

                        <div
                            class="text-2xl transform transition duration-300 group-hover:translate-x-1 group-hover:scale-110">
                            →
                        </div>
                    </div>
                </a>

                <a class="active:scale-95" href="#">
                    <div
                        class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                        <div>
                            <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                File Uplaod System
                            </h1>
                            <p class="text-sm text-gray-500">
                                Practice
                            </p>
                        </div>

                        <div
                            class="text-2xl transform transition duration-300 group-hover:translate-x-1 group-hover:scale-110">
                            →
                        </div>
                    </div>
                </a>
                <?php if ($_SESSION['current_user_role'] == 'admin') { ?>

                    <a class="active:scale-95" href="../register.php">
                        <div
                            class="h-[110px] px-6 rounded-2xl bg-white/70 backdrop-blur-md  border border-gray-200/50 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between">

                            <div>
                                <h1 class="text-gray-800 text-lg font-semibold group-hover:text-black transition">
                                    New Users
                                </h1>
                                <p class="text-sm text-gray-500">
                                    Add New Users
                                </p>
                            </div>

                            <div
                                class="text-2xl transform transition duration-300  group-hover:translate-x-1 group-hover:scale-110">
                                →
                            </div>
                        </div>
                    </a>
                <?php } ?>
            </div>



        </section>
    </main>
    <?php
} else {
    header('location:http://php-practice.test/index.php');
}
?>
<?php
include_once '../parts/footer.php'
    ?>