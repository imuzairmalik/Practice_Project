<?php
include_once '../parts/header.php';
if (isset($_SESSION['current_user_id'])) {

    ?>
    <main class="w-[86%] mx-auto">
        <div class="bg-gray-50 p-6">
            <div>

                <form class="bg-white shadow-lg rounded-r-lg p-6 h-full" action="../includes/mailer.php" method="post">
                    <h1 class="text-2xl font-extrabold text-[#3AADA4] justify-center items-center flex">USER FEEDBACK!</h1>
                    <div class="flex gap-[20px]">
                        <div class="my-4 w-[50%]">
                            <label class="font-bold" for="f_name">First Name</label><br>
                            <input
                                class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                                type="text" name="f_name" id="" placeholder="Enter Your First Name">
                        </div>
                        <div class="my-4 w-[50%]">
                            <label class="font-bold" for="l_name">Last Name</label><br>
                            <input
                                class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                                type="text" name="l_name" id="" placeholder="Enter Your Last Name">
                        </div>
                    </div>
                    <div class="my-4">
                        <label class="font-bold" for="email">Email</label><br>
                        <input
                            class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="email" name="email" id="" placeholder="Enter Your Email">
                    </div>
                    <div class="my-4">
                        <label class="font-bold" for="phone_no">Phone Number</label><br>
                        <input
                            class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                            type="text" name="phone_no" id="" placeholder="Enter Your Phone Number">
                    </div>
                    <div class="my-4">
                        <label class="font-bold" for="message">Message</label><br>
                        <textarea
                            class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-lg"
                            type="text" name="message" id=""> </textarea>
                    </div>



                    <button
                        class="w-full my-4 bg-[#3AADA4] text-white text-xl font-extrabold justify-center flex py-3 rounded-full focus:scale-95"
                        type="submit" name="submit">Submit Feedback</button>

                </form>
            </div>
        </div>
    </main>
    <?php
} else {
    header('location:http://php-practice.test/index.php');
}
include_once '../parts/footer.php';
?>