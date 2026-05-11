<?php
include_once '../parts/header.php';
require_once '../includes/db-conns.php';
$users = mysqli_fetch_all(mysqli_query($database, 'SELECT * FROM newuser'), MYSQLI_ASSOC);

if (isset($_SESSION['current_user_id'])) {
    if ($_SESSION['current_user_role'] == 'admin') {
        ?>

        <main class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen p-8">
            <div class="mb-10">

                <div class="flex items-center justify-between">

                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">
                            Dashboard
                        </h1>

                        <p class="text-gray-500 mt-1 text-sm italic">
                            <span class=" font-medium"> WELCOME BACK 👋</span> Manage your system efficiently
                        </p>
                    </div>

                </div>

                <div class="mt-5 h-[2px] w-full bg-gradient-to-r from-teal-500/30 via-gray-200 to-transparent rounded-full">
                </div>

            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                <a href="manage.php" class="group">
                    <div class="h-[150px] bg-white rounded-2xl border border-gray-200 
                    shadow-sm hover:shadow-md hover:-translate-y-[2px]
                    transition duration-300 overflow-hidden">

                        <div class="h-1 w-full bg-gradient-to-r from-teal-400 via-teal-500 to-teal-600"></div>

                        <div class="p-6 flex items-center justify-between h-full">
                            <div>
                                <h3
                                    class="text-base  text-xl font-bold text-gray-800 tracking-tight text-gray-800 group-hover:text-teal-700 transition">
                                    Manage Users
                                </h3>
                                <p class="text-sm italic font-medium text-gray-500 mt-2">
                                    Edit or delete users
                                </p>
                            </div>

                            <div class="bg-teal-50 p-3 rounded-xl group-hover:bg-teal-100 transition">
                                <svg class="w-5 h-5 text-teal-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                    class="w-6 h-6 text-teal-700" fill="currentColor">

                                    <circle cx="150" cy="150" r="70"></circle>
                                    <path d="M40 320c0-70 60-120 130-120 35 0 65 10 90 30-40 25-65 65-65 110H40z"></path>

                                    <circle cx="362" cy="150" r="70"></circle>
                                    <path d="M472 320c0-70-60-120-130-120-35 0-65 10-90 30 40 25 65 65 65 110h155z"></path>

                                    <circle cx="256" cy="230" r="65"></circle>
                                    <path d="M130 440c0-80 70-130 126-130s126 50 126 130v20H130v-20z"></path>

                                </svg>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="../register.php" class="group">
                    <div class="h-[150px] bg-white rounded-2xl border border-gray-200 
                    shadow-sm hover:shadow-md hover:-translate-y-[2px]
                    transition duration-300 overflow-hidden">

                        <div class="h-1 w-full bg-gradient-to-r from-teal-400 via-teal-500 to-teal-600"></div>

                        <div class="p-6 flex items-center justify-between h-full">
                            <div>
                                <h3
                                    class="text-base text-xl font-bold text-gray-800 tracking-tight text-gray-800 group-hover:text-teal-700 transition">
                                    Add User
                                </h3>
                                <p class="text-sm italic font-medium text-gray-500 mt-2">
                                    Create new user
                                </p>
                            </div>

                            <div class="bg-teal-50 p-3 rounded-xl group-hover:bg-teal-100 transition">
                                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 5v14M5 12h14" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </a>

                <?php
                $result = mysqli_query($database, "SELECT COUNT(*) AS total_users FROM newuser");
                $row = mysqli_fetch_assoc($result);
                $total_users = $row['total_users'];
                ?>

                <div
                    class="h-[150px] bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md hover:-translate-y-[2px] transition duration-300 overflow-hidden">

                    <div class="h-1 w-full bg-gradient-to-r from-teal-400 via-teal-500 to-teal-600"></div>

                    <div class="p-6 flex items-center justify-between h-full">
                        <div>
                            <h3 class="text-3xl font-bold text-gray-900 tracking-tight 
                group-hover:text-teal-700 transition">
                                <?= $total_users ?>
                            </h3>

                            <p class="text-sm italic font-medium text-gray-500 mt-2">
                                Total Users
                            </p>
                        </div>

                        <div class="bg-teal-50 p-3 rounded-xl group-hover:bg-teal-100 transition">
                            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 11c1.66 0 3-1.79 3-4s-1.34-4-3-4-3 1.79-3 4 1.34 4 3 4z"></path>
                                <path d="M8 11c1.66 0 3-1.79 3-4S9.66 3 8 3 5 4.79 5 7s1.34 4 3 4z"></path>
                                <path d="M2 20c0-2.21 2.69-4 6-4"></path>
                                <path d="M22 20c0-2.21-2.69-4-6-4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <a href="admin.php" class="group">
                    <div class="h-[150px] bg-white rounded-2xl border border-gray-200 
                    shadow-sm hover:shadow-md hover:-translate-y-[2px]
                    transition duration-300 overflow-hidden">

                        <div class="h-1 w-full bg-gradient-to-r from-teal-400 via-teal-500 to-teal-600"></div>

                        <div class="p-6 flex items-center justify-between h-full">
                            <div>
                                <h3
                                    class="text-base text-xl font-bold text-gray-800 tracking-tight text-gray-800 group-hover:text-teal-700 transition">
                                    Settings
                                </h3>
                                <p class="text-sm italic font-medium text-gray-500 mt-2">
                                    Visit Profile
                                </p>
                            </div>

                            <div class="bg-teal-50 p-3 rounded-xl group-hover:bg-teal-100 transition">
                                <svg class="w-5 h-5 text-teal-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2">
                                        <path
                                            d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0a2.34 2.34 0 0 0 3.319 1.915a2.34 2.34 0 0 1 2.33 4.033a2.34 2.34 0 0 0 0 3.831a2.34 2.34 0 0 1-2.33 4.033a2.34 2.34 0 0 0-3.319 1.915a2.34 2.34 0 0 1-4.659 0a2.34 2.34 0 0 0-3.32-1.915a2.34 2.34 0 0 1-2.33-4.033a2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915" />
                                        <circle cx="12" cy="12" r="3" />
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>
                </a>

            </div>

            <div class="mx-auto bg-white/70 backdrop-blur-lg shadow-xl rounded-2xl border border-gray-300/50 overflow-hidden">

                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Users Data</h2>


                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left p-6">

                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                            <tr>
                                <th class="p-4">Full Name</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Phone</th>
                                <th class="p-4">Skills</th>
                                <th class="p-4">Role</th>
                                <th class="p-4 text-center">Created At</th>
                            </tr>
                        </thead>

                        <tbody class="">
                            <?php if (!empty($users)) {
                                foreach ($users as $user) { ?>

                                    <tr class="hover:bg-gray-50 transition duration-200">
                                        <td class="p-4 font-medium text-gray-800"> <?= $user['f_name'] . ' ' . $user['l_name'] ?> </td>
                                        <td class="p-4 text-gray-600"> <?= $user['email'] ?> </td>
                                        <td class="p-4 text-gray-600"> <?= $user['phone_no'] ?> </td>

                                        <td class="">
                                            <span class="px-3 py-1 text-xs font-semibold bg-teal-50 text-teal-700 rounded-full">
                                                <?= strtoupper($user['skills']) ?>
                                            </span>
                                        </td>

                                        <td class="p-4 text-gray-600 text-xs"> <?= strtoupper($user['role']) ?> </td>

                                        <td class="p-4 text-gray-600 text-center">
                                            <?= date('F j, Y, H:i A', strtotime($user['created_at'])) ?>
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
    } else {
        header('location:http://php-practice.test/views/dashboard.php');
    }
} else {
    header('location:http://php-practice.test/index.php');
}
?>

<?php include_once '../parts/footer.php'; ?>