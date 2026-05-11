<?php
include_once '../parts/header.php';


if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['check'])) {
    $string = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890@$-";
    $password = substr(str_shuffle($string), 0, 8);
    $username = $_POST['username'];
}
if (isset($_SESSION['current_user_id'])) {

    ?>
    <main class="bg-gray-50 p-6">
        <div class="w-[86%] mx-auto p-6">
            <form action="#" method="post">
                <div>
                    <label class="font-bold" for="palindrome">Type Your Username</label>
                    <input
                        class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="text" name="username" id="" value="<?php echo $username ?>">
                </div>
                <div>
                    <label class="font-bold" for="palindrome">Your Random Password is:</label>
                    <input
                        class="mt-1 block w-full px-4 py-3 bg-stone-50 border border-gray-200 focus:ring-2 focus:ring-[#3AADA4] focus:bg-white outline-none transition-all rounded-full"
                        type="text" name="password" id="" value="<?php echo $password ?>" readonly>
                </div>
                <button class=" w-[20%] my-4 bg-[#3AADA4] text-white text-xl font-bold justify-center flex py-3 rounded-full
                    focus:scale-95" type="submit" name="check">Generate Password</button>
            </form>
            <?php echo "Your Username is:" . ' ' . $username . "<br>";
            echo "Your Password  is:" . ' ' . $password; ?>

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