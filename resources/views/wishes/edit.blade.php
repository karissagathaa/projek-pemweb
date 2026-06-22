<!DOCTYPE html>
<html>
<head>
    <title>Edit Wish</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-10 max-w-3xl mx-auto">

    <div class="bg-white p-5 rounded shadow">

        <h1 class="text-3xl font-bold mb-5">
            Edit Wish
        </h1>

        <form action="/update-wish/{{ $wish->id }}" method="POST">

            @csrf
            @method('PUT')

            <input
                type="text"
                name="guest_name"
                value="{{ $wish->guest_name }}"
                class="border p-3 rounded w-full mb-3"
            >

            <textarea
                name="message"
                class="border p-3 rounded w-full mb-3"
            >{{ $wish->message }}</textarea>

            <select
                name="attendance_status"
                class="border p-3 rounded w-full mb-3"
            >

                <option value="Hadir"
                    {{ $wish->attendance_status == 'Hadir' ? 'selected' : '' }}>
                    Hadir
                </option>

                <option value="Tidak Hadir"
                    {{ $wish->attendance_status == 'Tidak Hadir' ? 'selected' : '' }}>
                    Tidak Hadir
                </option>

            </select>

            <button
                class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded"
            >
                Update Wish
            </button>

        </form>

    </div>

</div>

</body>
</html>