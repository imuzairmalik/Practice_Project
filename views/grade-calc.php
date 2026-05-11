<?php
include_once '../parts/header.php';
?>
<?php if (isset($_SESSION['current_user_id'])) { ?>

    <main class="bg-gray-50 p-6">
        <div class="w-[60%] mx-auto p-6">
            <form class="bg-white p-6 rounded-lg shadow-lg" action="../includes/tasks.php" method="post">
                <div>
                    <label class="font-bold" for="English">Enter English Marks</label>
                    <input
                        class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="text" name="english" id="" min="0" max="100">
                </div>
                <div>
                    <label class="font-bold" for="Urdu">Enter Urdu Marks</label>
                    <input
                        class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="text" name="urdu" id="" min="0" max="100">
                </div>
                <div>
                    <label class="font-bold" for="ist">Enter Islamic Studies Marks</label>
                    <input
                        class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="text" name="ist" id="" min="0" max="100">
                </div>
                <div>
                    <label class="font-bold" for="pks">Enter Pak Studies Marks</label>
                    <input
                        class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="text" name="pks" id="" min="0" max="100">
                </div>
                <div>
                    <label class="font-bold" for="science">Enter Science Marks</label>
                    <input
                        class="mt-1 block w-full px-4 py-2 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="text" name="science" id="" min="0" max="100">
                </div>
                <button
                    class="px-4 hover:shadow-lg my-4 bg-[#3AADA4] text-white text-xl font-bold justify-center flex py-3 rounded-full focus:scale-95"
                    type="submit" name="calc">Calculate Grade and Percentage</button>
            </form>
            <?php
            if (isset($_SESSION['total'])) {
                echo "Total Marks: " . $_SESSION['total'] . "/500 <br>";
                echo "Percentage: " . $_SESSION['percentage'] . "% <br>";
                echo "Grade: " . $_SESSION['grade'] . "<br>";

                unset($_SESSION['total']);
                unset($_SESSION['percentage']);
                unset($_SESSION['grade']);
            }
            ?>
        </div>

    </main>
    <?php
} else {
    header('location:http://php-practice.test/index.php');
}
?>
<?php
include_once '../parts/footer.php';
?>