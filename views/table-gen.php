<?php
include_once '../parts/header.php';
include_once '../includes/tasks.php';
if (isset($_SESSION['current_user_id'])) {

    ?>

    <main class="bg-gray-50 p-6">
        <div class="w-[86%] mx-auto p-6">
            <form action="../includes/tasks.php" method="post">
                <div>
                    <label class="font-bold" for="no-check">Enter any No To Generate Table:</label>
                    <input
                        class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="number" name="number" id="">
                </div>
                <button
                    class="w-[20%] my-4 bg-[#3AADA4] text-white text-xl font-extrabold justify-center flex py-3 rounded-full focus:scale-95"
                    type="submit" name="gen-table">Generate</button>
            </form>
            <?php
            if (isset($_SESSION['table'])) {
                echo $_SESSION['table'];
                unset($_SESSION['table']);
            }
            ?>
        </div>

    </main>

    <?php
} else {
    header('location:http://php-practice.test/index.php');
}
include_once '../parts/footer.php';
?>