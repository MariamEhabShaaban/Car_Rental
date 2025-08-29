@include('theme.partials.header')
@include('theme.partials.nav')

<body class="bg-gray-300 text-gray-800">

    <div class="max-w-3xl mx-auto px-4 py-10">
        <!-- Back Button -->
        <a href="javascript:history.back()" class="text-blue-600 hover:underline mb-4 inline-block">&larr; Back</a>


        <!-- Card Form -->
        @if (session('add_status'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                {{ session('add_status') }}
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg p-8">


            <h2 class="text-2xl font-bold mb-6">Edit Car</h2>

            <form action="{{ route('car.update', ['car' => $car]) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Car Name -->
                <div>
                    <label for="car_name" class="block font-semibold mb-1">Car Name</label>
                    <input type="text" name="name" id="car_name" value="{{ $car->name }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-gray-400">
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block font-semibold mb-1">Price/Day ($)</label>
                    <input type="number" name="price" id="price" min="1" value="{{ $car->price }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-gray-400">
                </div>

                <!-- Car Image -->
                <div>
                    <label for="photo" class="block font-semibold mb-1">Car Image</label>
                    <input type="file" name="image" id="photo" accept="image/*"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md bg-white focus:outline-none focus:ring focus:ring-gray-400">
                </div>


                <!-- Submit Button -->
                <div>
                    <button type="submit"
                        class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-2 rounded-md transition">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

    @include('theme.partials.footer')
