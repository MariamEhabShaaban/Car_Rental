@include('theme.partials.header')
@include('theme.partials.nav')
<!-- Wrapper to center the form -->
<div class="flex items-center justify-center min-h-screen px-4 sm:px-6 lg:px-10">
    <form action="/store_id" method="POST" enctype="multipart/form-data"
        class="bg-white shadow-lg rounded-2xl p-6 sm:p-8 w-full max-w-md space-y-6 border border-gray-200 form-container">



        <h2 class="text-2xl font-bold text-center text-gray-700">Upload National ID</h2>

        <!-- Front of ID -->
        <div>
            <label for="id_front" class="block text-sm font-medium text-gray-700 mb-1">Front of ID</label>
            <input type="file" name="id_front" id="id_front"
                class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-blue-500 file-input py-2 px-3">
            @error('id_front')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Back of ID -->
        <div>
            <label for="id_back" class="block text-sm font-medium text-gray-700 mb-1">Back of ID</label>
            <input type="file" name="id_back" id="id_back"
                class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-blue-500 file-input py-2 px-3">
            @error('id_back')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        @if (isset($errors) && $errors->has('id_uploads'))
            <p class="text-red-500 text-xs">
                {{ $errors->first('id_uploads') }}
            </p>
        @endif

        <!-- Submit Button -->
        <button type="submit"
            class="w-full bg-gray-600 text-white py-3 px-4 rounded-lg hover:bg-gray-700 transition font-semibold submit-btn">
            Next
        </button>
    </form>
</div>
@include('theme.partials.footer')
