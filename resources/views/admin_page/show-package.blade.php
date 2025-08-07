<div>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        {{-- Hero Image --}}
        <div class="h-[280px] bg-gray-100">
            <img src="/storage/{{ $package->package_photo }}" class="w-full h-full object-cover object-center"
                alt="Package Image">
        </div>

        {{-- Content --}}
        <div class="p-6 space-y-6">
            {{-- Title & Price --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">Title</h2>
                    <p class="text-gray-700 leading-relaxed text-justify">
                        {{ $package->title }}
                    </p>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">Days</h2>
                    <p class="text-gray-700 leading-relaxed text-justify">
                        {{ $package->days }}
                    </p>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">Min People</h2>
                    <p class="text-gray-700 leading-relaxed text-justify">
                        {{ $package->min_people }}
                    </p>
                </div>
                <div>
                    <span class="text-xl font-semibold text-indigo-600">
                        Rp. {{ $package->price_per_person }}
                    </span>
                </div>
            </div>

            {{-- Destinations --}}
            <div class="mb-4" style="margin-bottom: 20px">
                <h2 class="text-lg font-semibold text-gray-700 mb-4">Destination</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach ($package->destinations as $dest)
                        <div class="">
                            <span class="px-3 py-1 mx-2 my-4 text-xl text-black text-sm font-medium shadow-sm">
                                {{ $dest->destination_name }}
                            </span>
                            <img src="/storage/{{ $dest->destination_photo }}" style="width: 250px"
                                class="w-full h-full object-cover object-center" alt="Image">
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="mt-4">
                <h2 class="text-lg font-semibold text-gray-700">Deskripsi</h2>
                <p class="text-gray-700 leading-relaxed text-justify">
                    {{ $package->description }}
                </p>
            </div>

            {{-- Created Info --}}
            <div class="text-sm text-gray-400">
                Dibuat pada: 12/12/12
            </div>

            {{-- Back Button --}}
            <div>
                <a href="{{ route('package') }}"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gray-800 hover:bg-gray-700 rounded-md">
                    ← Back
                </a>
            </div>
        </div>
    </div>
</div>
