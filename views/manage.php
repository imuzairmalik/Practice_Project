<?php
include_once '../parts/header.php';
require_once '../includes/db-conns.php';
$users = mysqli_fetch_all(mysqli_query($database, 'SELECT * FROM newuser'), MYSQLI_ASSOC);

if (isset($_SESSION['current_user_id'])) {
    if ($_SESSION['current_user_role'] == 'admin') {

        ?>
        <main class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen p-8">
            <div class="mx-auto bg-white/70 backdrop-blur-lg shadow-xl rounded-2xl border border-gray-200 overflow-hidden">

                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-800">Users Data</h2>
                    <a href="#">
                        <button
                            class="px-5 py-2.5 border border-teal-500 text-teal-600 text-sm font-medium rounded-lg hover:bg-teal-50 transition-all duration-200">
                            + Add User
                        </button>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                            <tr>
                                <th class="p-4">First Name</th>
                                <th class="p-4">Last Name</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Phone</th>
                                <th class="p-4">Skills</th>
                                <th class="p-4 text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            <?php if (!empty($users)) {
                                foreach ($users as $user) { ?>
                                    <tr class="hover:bg-gray-50 transition duration-200">

                                        <td class="p-6 font-medium text-gray-800">
                                            <?= $user['f_name'] ?>
                                        </td>

                                        <td class="p-6 text-gray-600">
                                            <?= $user['l_name'] ?>
                                        </td>

                                        <td class="p-6 text-gray-600">
                                            <?= $user['email'] ?>
                                        </td>

                                        <td class="p-6 text-gray-600">
                                            <?= $user['phone_no'] ?>
                                        </td>

                                        <td class="p-6">
                                            <span class="px-3 py-1 text-xs font-semibold p-1">
                                                <?= strtoupper($user['skills']) ?>
                                            </span>
                                        </td>

                                        <td class="p-4 text-center">
                                            <div class="flex justify-center gap-3">

                                                <a href="edit-user.php?id=<?= $user['id'] ?>"
                                                    class="text-gray-600 hover:text-teal-600 transition">

                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24"
                                                        fill="currentColor">
                                                        <path
                                                            d="M16.862 3.487a2.25 2.25 0 113.182 3.182L8.25 18.463 3 21l2.537-5.25L16.862 3.487z" />
                                                    </svg>
                                                </a>

                                                <a href="../includes/delete-user.php?id=<?= $user['id'] ?>"
                                                    class="text-gray-600 hover:text-red-500 transition"
                                                    onclick="return confirmDelete()">

                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24"
                                                        fill="currentColor">
                                                        <path
                                                            d="M9 3h6a1 1 0 011 1v1h4v2H4V5h4V4a1 1 0 011-1zm1 6h2v9h-2V9zm4 0h2v9h-2V9zM7 9h2v9H7V9z" />
                                                    </svg>
                                                </a>

                                            </div>
                                        </td>
                                    </tr>
                                <?php }
                            } ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </main>
        <?php
    }
    @header('location:http://php-practice.test/views/dashboard.php');
} else {
    header('location:http://php-practice.test/index.php');
}
?>
<?php
include_once '../parts/footer.php';
?>