<?php
include_once '../parts/header.php';
require_once '../includes/db-conns.php';
$curr_user = $_SESSION['current_user_id'];

$users = mysqli_fetch_all(mysqli_query($database, "SELECT * FROM newuser WHERE id= $curr_user"), MYSQLI_ASSOC);

if (isset($_SESSION['current_user_id'])) {


    ?>
    <main class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen p-8">
        <div class="mx-auto">
            <div class="mb-6 items-center flex gap-4 p-2">
                <h2 class="text-2xl font-semibold text-gray-800">My Profile</h2>
            </div>


            <?php if (!empty($users)) {
                foreach ($users as $user) { ?>

                    <div
                        class="bg-white/80 backdrop-blur-lg border border-gray-200 rounded-2xl shadow-md hover:shadow-xl transition duration-300 p-6">
                        <div class="flex items-center gap-4 mb-4">
                            <img class="rounded-full h-14 w-14 object-cover border-2 border-teal-400"
                                src="http://php-practice.test/assets/uploads/pfps/<?= $user['pfps'] ?>" alt="">
                            <div class="">
                                <h3 class="text-lg font-semibold text-gray-800">
                                    <?= $user['f_name'] . ' ' . $user['l_name'] ?>
                                </h3>
                                <p class="text-xs text-gray-500"><?= ucfirst($user['role']) ?></p>
                            </div>
                        </div>

                        <div class="space-y-2 text-sm text-gray-600">

                            <div>
                                <p class="text-s text-gray-400 mb-1">Email</p>
                                <p class="text-gray-700">
                                    <?= $user['email'] ?>
                                </p>
                            </div>


                            <div>
                                <p class="text-s text-gray-400 mb-1">Phone</p>
                                <p class="text-gray-700 break-words">
                                    <?= $user['phone_no'] ?>
                                </p>
                            </div>

                            <p>
                            <p class="text-s text-gray-400 mb-1">Skills</p>
                            <span class=" mt-1 px-3 py-1 text-xs font-semibold text-gray-400 ">
                                <?= strtoupper($user['skills']) ?>
                            </span>
                            </p>

                            <p class="text-xs text-gray-400 pt-2 border-t border-gray-100">
                                Joined:<?= date('F j, Y, H:i A', strtotime($user['created_at'])) ?>
                            </p>

                        </div>
                        <a href="edit-user.php?id=<?= $user['id'] ?>" class="absolute top-4 right-4 group">

                            <div class="w-11 h-11 flex items-center justify-center 
        bg-white border border-teal-200 
        text-teal-600 rounded-xl 
        shadow-sm hover:shadow-md 
        hover:bg-teal-500 hover:text-white
        transition duration-300">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5 transition-transform duration-300 group-hover:rotate-12" viewBox="0 0 24 24"
                                    fill="currentColor">

                                    <path
                                        d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zm2.92 2.33H5v-.92l9.06-9.06.92.92L5.92 19.58zM20.71 7.04a1.003 1.003 0 000-1.42l-2.34-2.34a1.003 1.003 0 00-1.42 0l-1.83 1.83 3.75 3.75 1.84-1.82z" />
                                </svg>

                            </div>

                        </a>
                    </div>

                <?php }
            } ?>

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