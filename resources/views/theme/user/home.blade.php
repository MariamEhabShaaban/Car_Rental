@include('theme.partials.header')
@include('theme.partials.nav')

<div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-500 text-white h-screen sticky top-0">
        <div class="p-4 text-2xl font-bold border-b border-gray-400">
            Dashboard
        </div>
        <nav class="mt-4 space-y-2">
            <a href="/rent_request" class="block px-4 py-2 hover:bg-gray-700">Rent Requests</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">All Cars</h1>

        <!-- Cards Grid -->

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @if (count($cars) > 0)
                @foreach ($cars as $car)
                    <div class="bg-white shadow-md rounded-lg overflow-hidden">
                        <img src="{{ asset("storage/cars/$car->image") }}" alt=""
                            class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h2 class="text-xl font-bold text-gray-800">{{ $car->name }}</h2>
                            <p class="text-gray-600 mt-2">Price/Day: <span
                                    class="font-semibold">${{ $car->price }}</span></p>
                            <p class="text-green-600 font-medium mt-1">{{ $car->status }}</p>
                            <br>
                            <a href="{{ route('rent.email') }}"
                                class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-sm">
                                Rent
                            </a>

                        </div>
                    </div>
                @endforeach
            @else
                No Available Cars

            @endif

            <!-- Toyota Corolla -->


        </div>
    </main>
</div>

@include('theme.partials.footer')
