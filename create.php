<?php
include_once 'parts/header.php';



?>
<main class="w-[86%] mx-auto">
    <div class="bg-gray-50 p-6">
        <div>

            <form class="bg-white shadow-lg rounded-r-lg p-6 h-full" action="includes/create.php" method="post">
                <h1 class="text-2xl font-extrabold text-[#3AADA4] justify-center items-center flex">NEW USER
                    REGISTRATION!</h1>
                <div class="flex gap-[20px]">
                    <div class="my-4 w-[50%]">
                        <label class="font-bold" for="username">First Name</label><br>
                        <input
                            class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="text" name="f_name" id="" placeholder="Enter your First Name">
                    </div>
                    <div class="my-4 w-[50%]">
                        <label class="font-bold" for="username">Last Name</label><br>
                        <input
                            class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="text" name="l_name" id="" placeholder="Enter your Last Name">
                    </div>
                </div>
                <div class="my-4">
                    <label class="font-bold" for="username">Email</label><br>
                    <input
                        class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="email" name="email" id="" placeholder="Enter your Email">
                </div>
                <div class="my-4">
                    <label class="font-bold" for="username">Phone Number</label><br>
                    <input
                        class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="text" name="phone_no" id="" placeholder="Enter your Phone Number">
                </div>
                <div class="flex gap-[20px]">
                    <div class="my-4 w-[50%]">
                        <label class="font-bold" for="username">Password</label> <br>
                        <input
                            class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="password" name="password" id="" placeholder="Enter your Password">
                    </div>
                    <div class="my-4 w-[50%]">
                        <label class="font-bold" for="username">Password</label> <br>
                        <input
                            class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="password" name="c_password" id="" placeholder="Confirm your Password">
                    </div>
                </div>

                <div>
                    <p class="font-bold block">Select your Skills</p>
                    <div class="flex gap-[20px]">

                        <div
                            class="mt-1 w-fit px-4 py-3 bg-stone-50 border border-gray-200  focus:bg-white outline-none transition-all rounded-full cursor-pointer">
                            <input class="mr-4 cursor-pointer" type="checkbox" name="skill[]" id="c++"
                                value="c++"><label class="cursor-pointer" for="c++">C++</label>
                        </div>
                        <div
                            class="mt-1 w-fit px-4 py-3 bg-stone-50 border border-gray-200 focus:bg-white outline-none transition-all rounded-full cursor-pointer">
                            <input class="mr-4 cursor-pointer" type="checkbox" name="skill[]" id="html"
                                value="html"><label class="cursor-pointer" for="html">HTML</label>
                        </div>
                        <div
                            class="mt-1 w-fit px-4 py-3 bg-stone-50 border border-gray-200 focus:bg-white outline-none transition-all rounded-full cursor-pointer">
                            <input class="mr-4 cursor-pointer" type="checkbox" name="skill[]" id="css"
                                value="css"><label class="cursor-pointer" for="css">CSS</label>
                        </div>
                        <div
                            class="mt-1 w-fit px-4 py-3 bg-stone-50 border border-gray-200 focus:bg-white outline-none transition-all rounded-full cursor-pointer">
                            <input class="mr-4 cursor-pointer" type="checkbox" name="skill[]" id="tailwind"
                                value="tailwind"><label class="cursor-pointer" for="tailwind">Tailwind</label>
                        </div>
                        <div
                            class="mt-1 w-fit px-4 py-3 bg-stone-50 border border-gray-200 focus:bg-white outline-none transition-all rounded-full cursor-pointer">
                            <input class="mr-4 cursor-pointer" type="checkbox" name="skill[]" id="php"
                                value="php"><label class="cursor-pointer" for="php">Php</label>
                        </div>

                    </div>
                    <div class="my-4">
                        <label class="font-bold" for="profile_pic">Choose Profile Picture</label><br>
                        <input
                            class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="file" name="profile_pic" id="" accept="image/png, image/jpeg">
                    </div>
                </div>

                <button
                    class="w-full my-4 bg-[#3AADA4] text-white text-xl font-extrabold justify-center flex py-3 rounded-full focus:scale-95"
                    type="submit" name="create">Sign Up</button>
                <div class="my-2">
                    <a class="my-2 hover:underline underline-offset-4 hover:text-[#3AADA4]" href="login.php">Already
                        Have
                        an
                        <span class="text-[#3AADA4] font-bold"> Account? </span></a>
                </div>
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

include_once 'parts/footer.php';
?>