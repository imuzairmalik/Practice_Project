<?php
require_once '../parts/header.php';
include_once '../includes/db-conns.php';
$user_id = $_GET['id'];
$user = mysqli_fetch_assoc(mysqli_query($database, "SELECT * FROM newuser WHERE id=$user_id"));

if (!isset($_SESSION['current_user_id']))
    header('location:http://php-practice.test/login.php');



?>
<main class="w-[60%] mx-auto">
    <div class=" p-6">
        <div>

            <form class="bg-white shadow-xl rounded-xl p-6 h-full" enctype="multipart/form-data"
                action="../includes/update.php" method="post">
                <input type="hidden" name="user_id" value="<?= $_GET['id'] ?? '' ?>">
                <div class="mb-6 text-center">
                    <h1 class="text-2xl font-bold text-gray-800 text-center">
                        Update <span class="text-teal-500">Information</span>
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Update your Information Here
                    </p>
                </div>
                <input type="hidden" name="user_id" value="<?= $user_id ?>">

                <div class="flex gap-[20px]">
                    <div class="my-4 w-[50%]">
                        <label class="font-semibold" for="username">First Name</label><br>
                        <input
                            class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="text" name="f_name" id="" value="<?= $user['f_name'] ?>">
                    </div>
                    <div class="my-4 w-[50%]">
                        <label class="font-semibold" for="username">Last Name</label><br>
                        <input
                            class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="text" name="l_name" id="" value="<?= $user['l_name'] ?>">
                    </div>
                </div>
                <div class="my-4">
                    <label class="font-semibold" for="username">Email</label><br>
                    <input
                        class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="email" name="email" id="" value="<?= $user['email'] ?>" readonly>
                </div>
                <div class="my-4">
                    <label class="font-semibold" for="username">Phone Number</label><br>
                    <input
                        class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="text" name="phone_no" id="" value="<?= $user['phone_no'] ?>">
                </div>
                <div class="flex gap-[20px]">
                    <div class="my-4 w-[50%]">
                        <label class="font-semibold" for="username">Password</label> <br>
                        <input
                            class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="password" name="password" id="" placeholder="Enter User's Password">
                    </div>
                    <div class="my-4 w-[50%]">
                        <label class="font-semibold" for="username">Confirm Password</label> <br>
                        <input
                            class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="password" name="c_password" id="" placeholder="Confirm User's Password">
                    </div>
                </div>
                <div>

                    <p class="font-semibold block">Select User's Skills</p>
                    <div class="flex gap-[20px]">

                        <div
                            class="mt-1 w-fit px-4 py-2 hover:bg-stone-50 hover:shadow-lg border border-gray-200  focus:bg-white outline-none transition-all rounded-full cursor-pointer">
                            <input class="mr-4 cursor-pointer" type="checkbox" name="skill[]" id="c++"
                                value="c++"><label class="cursor-pointer" for="c++">C++</label>
                        </div>
                        <div
                            class="mt-1 w-fit px-4 py-2 hover:bg-stone-50 hover:shadow-lg border border-gray-200 focus:bg-white outline-none transition-all rounded-full cursor-pointer">
                            <input class="mr-4 cursor-pointer" type="checkbox" name="skill[]" id="html"
                                value="html"><label class="cursor-pointer" for="html">HTML</label>
                        </div>
                        <div
                            class="mt-1 w-fit px-4 py-2 hover:bg-stone-50 hover:shadow-lg border border-gray-200 focus:bg-white outline-none transition-all rounded-full cursor-pointer">
                            <input class="mr-4 cursor-pointer" type="checkbox" name="skill[]" id="css"
                                value="css"><label class="cursor-pointer" for="css">CSS</label>
                        </div>
                        <div
                            class="mt-1 w-fit px-4 py-2 hover:bg-stone-50 hover:shadow-lg border border-gray-200 focus:bg-white outline-none transition-all rounded-full cursor-pointer">
                            <input class="mr-4 cursor-pointer" type="checkbox" name="skill[]" id="tailwind"
                                value="tailwind"><label class="cursor-pointer" for="tailwind">Tailwind</label>
                        </div>
                        <div
                            class="mt-1 w-fit px-4 py-2 hover:bg-stone-50 hover:shadow-lg border border-gray-200 focus:bg-white outline-none transition-all rounded-full cursor-pointer">
                            <input class="mr-4 cursor-pointer" type="checkbox" name="skill[]" id="php"
                                value="php"><label class="cursor-pointer" for="php">Php</label>
                        </div>

                    </div>
                    <div class="my-4">
                        <label class="font-bold" for="profile_pic">Choose Profile Picture</label><br>
                        <input
                            class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="file" name="profile_pic" id="" accept="image/png, image/jpeg">
                    </div>
                </div>

                <button
                    class="w-full my-4 bg-[#3AADA4] text-white text-xl font-semibold justify-center flex py-2 rounded-full focus:scale-95"
                    type="submit" name="update">Update</button>

                <?php

                if (isset($_SESSION['upload_err'])) {
                    echo $_SESSION['upload_err'];
                    unset($_SESSION['upload_err']);
                } ?>
            </form>
        </div>
    </div>
</main>
<?php

include_once '../parts/footer.php';
?>