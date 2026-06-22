<!DOCTYPE html>
<html>

<head>
    <title>Wedding Wishes Book</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="max-w-3xl mx-auto mt-10 p-5">

        <!-- LOGIN BUTTON -->
        <div class="flex justify-end mb-5">

            <a href="/login" class="bg-black hover:bg-gray-800 text-white px-5 py-2 rounded-lg">
                Login Admin
            </a>

        </div>

        <!-- TITLE -->
        <div class="text-center mb-8">

            <h1 class="text-5xl font-bold text-gray-800 mb-3">
                Drop Your Wishes!
            </h1>

            <p class="text-gray-500">
                Send your congratulations and love for the happy couple. ✨
            </p>

        </div>

        <!-- FORM -->
        <form action="/store-wish" method="POST" class="bg-white p-6 rounded-2xl shadow-lg mb-8">

            @csrf

            <h2 class="text-2xl font-bold mb-5 text-gray-800">
                Send Your Wishes
            </h2>

            <!-- NAME -->
            <input type="text" name="guest_name" placeholder="Your Name"
                class="border border-gray-300 p-3 rounded-lg w-full mb-4" required>

            <!-- MESSAGE -->
            <textarea name="message" placeholder="Write your wishes..." rows="4"
                class="border border-gray-300 p-3 rounded-lg w-full mb-4" required></textarea>

            <!-- ATTENDANCE -->
            <select name="attendance_status" class="border border-gray-300 p-3 rounded-lg w-full mb-4" required>

                <option value="Hadir">
                    Hadir
                </option>

                <option value="Tidak Hadir">
                    Tidak Hadir
                </option>

            </select>

            <!-- BUTTON -->
            <button type="submit" class="bg-black hover:bg-gray-800 text-white px-6 py-3 rounded-lg w-full">
                Send Wishes
            </button>

        </form>

        <!-- GUEST WISHES -->
        <div class="bg-white p-6 rounded-2xl shadow-lg">

            <h2 class="text-2xl font-bold mb-5 text-gray-800">
                Guest Wishes
            </h2>

            @foreach($wishes as $wish)

                <div class="border-b border-gray-200 pb-4 mb-4">

                    <div class="flex justify-between items-center">

                        <strong class="text-lg text-gray-800">
                            {{ $wish->guest_name }}
                        </strong>

                        <span class="text-sm text-gray-500">
                            {{ $wish->attendance_status }}
                        </span>

                    </div>

                    <p class="text-gray-700 mt-2">
                        {{ $wish->message }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>

</body>

</html>