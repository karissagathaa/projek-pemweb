<!DOCTYPE html>
<html>
<head>
    <title>Manage Wishes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-10">

    <div class="mb-5">
        <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded inline-block font-medium">
            &laquo; Back to Dashboard
        </a>
    </div>

    <div class="flex justify-between items-center mb-5">
        <h1 class="text-3xl font-bold">
            Manage Wishes
        </h1>
        <button class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded">
            + Add Wish
        </button>
    </div>

<form action="/store-wish" method="POST" class="bg-white p-5 rounded shadow mb-5">
    @csrf
    <h2 class="text-2xl font-bold mb-4">
        Add New Wish
    </h2>
    <input
        type="text"
        name="guest_name"
        placeholder="Guest Name"
        class="border p-3 rounded w-full mb-3"
        required
    >
    <textarea
        name="message"
        placeholder="Write wishes..."
        class="border p-3 rounded w-full mb-3"
        required
    ></textarea>
    <select
        name="attendance_status"
        class="border p-3 rounded w-full mb-3"
    >
        <option value="Hadir">
            Hadir
        </option>
        <option value="Tidak Hadir">
            Tidak Hadir
        </option>
    </select>
    <button class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded">
        Save Wish
    </button>
</form>

    <input
        type="text"
        id="searchInput"
        placeholder="Search guest..."
        class="border p-3 rounded w-full mb-5"
    >

    <table class="w-full bg-white shadow rounded overflow-hidden">
        <thead class="bg-pink-500 text-white">
            <tr>
                <th class="p-3">No</th>
                <th class="p-3">Guest Name</th>
                <th class="p-3">Message</th>
                <th class="p-3">Attendance</th>
                <th class="p-3">Action</th>
            </tr>
        </thead>
        <tbody>
@foreach($wishes as $wish)
<tr class="guestRow text-center border-b hover:bg-gray-50">
    <td class="p-3">
        {{ $loop->iteration }}
    </td>
    <td class="p-3">
        {{ $wish->guest_name }}
    </td>
    <td class="p-3">
        {{ $wish->message }}
    </td>
    <td class="p-3">
        {{ $wish->attendance_status }}
    </td>
    <td class="p-3">
        <a href="/edit-wish/{{ $wish->id }}" class="bg-yellow-400 px-3 py-1 rounded inline-block mb-1 sm:mb-0">
            Edit
        </a>
        <form action="/delete-wish/{{ $wish->id }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Delete this wish?')" class="bg-red-500 text-white px-3 py-1 rounded">
                Delete
            </button>
        </form>
    </td>
</tr>
@endforeach
        </tbody>
    </table>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function(){
    $("#searchInput").on("keyup", function(){
        let value = $(this).val().toLowerCase();
        $(".guestRow").filter(function(){
            $(this).toggle(
                $(this).text().toLowerCase().indexOf(value) > -1
            );
        });
    });
});
</script>

</body>
</html>