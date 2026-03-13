<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tailwind List Layout</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">

  <div class="max-w-5xl mx-auto p-6">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-semibold text-slate-800">Items List</h1>
      <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
        Add New
      </button>
    </div>

    <!-- List Container -->
    <div class="bg-white rounded-xl shadow divide-y">

      <!-- List Item -->
      <div class="flex items-center justify-between p-4 hover:bg-slate-50">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center font-bold text-indigo-600">
            A
          </div>

          <div>
            <h3 class="font-medium text-slate-800">All Students</h3>
            <p class="text-sm text-slate-500">View all students here</p>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <span class="text-sm px-3 py-1 rounded-full bg-green-100 text-green-700">
            Active
          </span>
          <a href="{{route('student.index')}}" class="text-slate-500 hover:text-indigo-600">View</a>
        </div>
      </div>

      <!-- List Item -->
      <div class="flex items-center justify-between p-4 hover:bg-slate-50">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-full bg-pink-100 flex items-center justify-center font-bold text-pink-600">
            B
          </div>

          <div>
            <h3 class="font-medium text-slate-800">Item Title Two</h3>
            <p class="text-sm text-slate-500">Another short description</p>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <span class="text-sm px-3 py-1 rounded-full bg-yellow-100 text-yellow-700">
            Pending
          </span>
          <button class="text-slate-500 hover:text-indigo-600">View</button>
        </div>
      </div>

      <!-- List Item -->
      <div class="flex items-center justify-between p-4 hover:bg-slate-50">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-full bg-sky-100 flex items-center justify-center font-bold text-sky-600">
            C
          </div>

          <div>
            <h3 class="font-medium text-slate-800">Item Title Three</h3>
            <p class="text-sm text-slate-500">More details about this item</p>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <span class="text-sm px-3 py-1 rounded-full bg-red-100 text-red-700">
            Disabled
          </span>
          <button class="text-slate-500 hover:text-indigo-600">View</button>
        </div>
      </div>

    </div>
  </div>

</body>
</html>