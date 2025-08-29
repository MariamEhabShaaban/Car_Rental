@include('theme.partials.header')
@include('theme.partials.nav')

<div class="bg-white rounded-lg shadow p-6 space-y-8">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <a href="{{ route('admin.panel') }}" class="text-blue-600 hover:underline">&larr; Back</a>

        <a href="{{ route('car.create') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-700">Add New
            Car</a>
    </div>



    <!-- Available Cars -->
    @if (session('status'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @if (count($cars) > 0)
            @foreach ($cars as $car)
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <img src="{{ asset("storage/cars/$car->image") }}" alt="" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h2 class="text-xl font-bold text-gray-800">{{ $car->name }}</h2>
                        <p class="text-gray-600 mt-2">Price/Day: <span
                                class="font-semibold">$={{ $car->price }}</span></p>
                        <p class="text-green-600 font-medium mt-1">{{ $car->status }}</p>

                        <div class="flex space-x-2 mt-4">
                            <a href="{{ route('car.edit', ['car' => $car]) }}"
                                class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-sm">
                                Edit
                            </a>
                            <form action="{{ route('car.destroy', ['car' => $car]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="openDeleteModal()"
                                    class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 text-sm">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            No Cars

        @endif

    </div>


</div>
<div id="deleteModal"
    style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5);">
    <div
        style="background:white; padding:20px; max-width:400px; margin:100px auto; border-radius:10px; text-align:center;">
        <h3>Are you sure you want to delete this car?</h3>
        <button style="background:red; color:white; padding:10px; border:none; border-radius:5px;"
            onclick="confirmDelete()">Delete</button>
        <button style="background:gray; color:white; padding:10px; border:none; border-radius:5px;"
            onclick="closeDeleteModal()">Cancel</button>
    </div>
</div>

<script>
    let formToSubmit = null;

    function openDeleteModal(form) {
        formToSubmit = form;
        document.getElementById("deleteModal").style.display = "block";
    }

    function closeDeleteModal() {
        document.getElementById("deleteModal").style.display = "none";
        formToSubmit = null;
    }

    function confirmDelete() {
        if (formToSubmit) {
            formToSubmit.submit();
        }
    }
</script>
@include('theme.partials.footer')
