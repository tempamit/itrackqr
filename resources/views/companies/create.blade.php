<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Company - iTrack QR</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-3xl mx-auto px-6 py-8">

    <div class="mb-6">
        <a href="{{ route('companies.index') }}"
           class="text-gray-600 hover:text-gray-900">
            ← Back to Companies
        </a>

        <h1 class="text-3xl font-bold mt-4">Add Company</h1>
    </div>

    @if($errors->any())
        <div class="bg-red-100 text-red-800 px-4 py-3 rounded-lg mb-5">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('companies.store') }}"
          class="bg-white rounded-xl shadow-sm p-6 space-y-5">

        @csrf

        <div class="grid md:grid-cols-2 gap-5">

            <div>
                <label class="block font-medium mb-2">
                    Company Short Name *
                </label>

                <input
                    type="text"
                    name="short_name"
                    value="{{ old('short_name') }}"
                    placeholder="ABC"
                    required
                    class="w-full border rounded-lg px-4 py-3 uppercase"
                >

                <p class="text-xs text-gray-500 mt-1">
                    Used for employee QR filenames, e.g. ABC_Rahul_Sharma.svg
                </p>
            </div>

            <div>
                <label class="block font-medium mb-2">
                    Company / Organisation *
                </label>

                <input
                    type="text"
                    name="organisation"
                    value="{{ old('organisation') }}"
                    required
                    class="w-full border rounded-lg px-4 py-3"
                >
            </div>

        </div>

        <div>
            <label class="block font-medium mb-2">Street</label>
            <input
                type="text"
                name="street"
                value="{{ old('street') }}"
                class="w-full border rounded-lg px-4 py-3"
            >
        </div>

        <div class="grid md:grid-cols-3 gap-5">

            <div>
                <label class="block font-medium mb-2">Zip Code</label>
                <input
                    type="text"
                    name="zip_code"
                    value="{{ old('zip_code') }}"
                    class="w-full border rounded-lg px-4 py-3"
                >
            </div>

            <div>
                <label class="block font-medium mb-2">City</label>
                <input
                    type="text"
                    name="city"
                    value="{{ old('city') }}"
                    class="w-full border rounded-lg px-4 py-3"
                >
            </div>

            <div>
                <label class="block font-medium mb-2">Country</label>
                <input
                    type="text"
                    name="country"
                    value="{{ old('country') }}"
                    class="w-full border rounded-lg px-4 py-3"
                    value="India"
                >
            </div>

        </div>

        <div>
            <label class="block font-medium mb-2">Website</label>
            <input
                type="url"
                name="website"
                value="{{ old('website') }}"
                placeholder="https://example.com"
                class="w-full border rounded-lg px-4 py-3"
            >
        </div>

        <label class="flex items-center gap-3">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                checked
                class="w-5 h-5"
            >
            <span>Company is active</span>
        </label>

        <div class="flex justify-end gap-3 pt-3">
            <a href="{{ route('companies.index') }}"
               class="px-5 py-3 border rounded-lg">
                Cancel
            </a>

            <button
                type="submit"
                class="bg-gray-900 text-white px-6 py-3 rounded-lg">
                Save Company
            </button>
        </div>

    </form>

</div>

</body>
</html>