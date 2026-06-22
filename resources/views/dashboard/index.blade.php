<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-10">

    <form method="POST" action="/logout">

    @csrf

    <button
        type="submit"
        class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded"
    >
        Logout
    </button>

</form>
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Admin Dashboard
        </h1>

        <a
            href="/manage-wishes"
            class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded"
        >
            Manage Wishes
        </a>

    </div>

    <div class="grid grid-cols-3 gap-5">

        <!-- Total Wishes -->
        <div class="bg-pink-500 text-white p-6 rounded shadow">

            <h2 class="text-xl font-bold">
                Total Wishes
            </h2>

            <p class="text-4xl mt-4">
                {{ $totalWishes }}
            </p>

        </div>

        <!-- Hadir -->
        <div class="bg-green-500 text-white p-6 rounded shadow">

            <h2 class="text-xl font-bold">
                Hadir
            </h2>

            <p class="text-4xl mt-4">
                {{ $hadir }}
            </p>

        </div>

        <!-- Tidak Hadir -->
        <div class="bg-red-500 text-white p-6 rounded shadow">

            <h2 class="text-xl font-bold">
                Tidak Hadir
            </h2>

            <p class="text-4xl mt-4">
                {{ $tidakHadir }}
            </p>

        </div>

    </div>

</div>

</body>
</html>