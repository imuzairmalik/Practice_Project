<?php
include_once '../parts/header.php';
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $temp = implode(', ', $_POST['skills']);
    var_dump($temp);
}
?>
<?php if (isset($_SESSION['current_user_id'])) { ?>

    <main class="bg-gray-50 p-6">
        <div class="w-[86%] mx-auto p-6">
            <form method="post">
                <div>
                    <p class="font-bold">Radio Button Handling</p>
                    <p>Please Select your age:</p>
                    <input
                        class="mt-1 mr-4 px-4 py-3 bg-stone-50 border border-gray-200 focus:bg-white outline-none transition-all"
                        type="radio" name="age" value="20-30" id="op1"><label for="op1">20-30</label><br>
                    <input
                        class="mt-1 mr-4 px-4 py-3 bg-stone-50 border border-gray-200 focus:bg-white outline-none transition-all"
                        type="radio" name="age" value="30-40" id="op2"><label for="op2">30-40</label><br>
                    <input
                        class="mt-1 mr-4 px-4 py-3 bg-stone-50 border border-gray-200 focus:bg-white outline-none transition-all"
                        type="radio" name="age" value="40-50" id="op3"><label for="op3">40-50</label>

                </div>
                <div>
                    <label for="skills">Select Skills:</label><br>
                    <input type="checkbox" name="skills[]" value="php" id="php"><label for="php">PHP</label><br>
                    <input type="checkbox" name="skills[]" value="html" id="html"><label for="html">HTML</label><br>
                    <input type="checkbox" name="skills[]" value="python" id="python"><label for="python">Python</label><br>
                    <input type="checkbox" name="skills[]" value="C++" id="c++"><label for="c++">C++</label><br>

                </div>
                <button
                    class="w-[20%] my-4 bg-[#3AADA4] text-white text-xl font-bold justify-center flex py-3 rounded-full focus:scale-95"
                    type="submit" name="submit">Submit</button>
            </form>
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