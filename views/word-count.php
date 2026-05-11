<?php
include_once '../parts/header.php';
if (isset($_SESSION['current_user_id'])) {

    ?>
    <main class="bg-gray-50 p-6">
        <div class="w-[86%] mx-auto p-6">
            <form action="#" method="post">
                <div>
                    <label class="font-bold" for="palindrome">Enter any word or Sentence</label>
                    <input
                        class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="text" name="word" id="">
                </div>
                <button
                    class="w-[20%] my-4 bg-[#3AADA4] text-white text-xl font-extrabold justify-center flex py-3 rounded-full focus:scale-95"
                    type="submit" name="palindrome">Check</button>
            </form>
            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $string = $_POST['word'];
                $alphabet = strlen($string);
                $words = str_word_count($string);
                echo "Total Alphabets : $alphabet <br>";
                echo "Total Word :  $words";

            } ?>
        </div>

    </main>
    <?php
} else {
    header('location:http://php-practice.test/index.php');
}
include_once '../parts/footer.php';
?>