<div class="bg-image min-h-screen" style="background: url('{{ asset('bg.jpg') }}')">
    <div class="flex justify-center items-center min-h-screen">
        <div class="w-full max-w-6xl mx-auto p-5">
            <table class="w-full border-collapse border border-gray-500 text-center text-black">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border border-gray-500 p-3">Base Color</th>
                        <th class="border border-gray-500 p-3">Tints</th>
                        <th class="border border-gray-500 p-3">Hue</th>
                        <th class="border border-gray-500 p-3">Shades</th>
                        <th class="border border-gray-500 p-3">Tones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($uniqueColors as $uniqueColor)
                        <tr class="border border-gray-500">
                            <!-- Base Color -->
                            <td class="border border-gray-500 p-3 font-bold text-lg">
                                {{ ucwords($uniqueColor->color) }}
                            </td>

                            <!-- Tint -->
                            <td class="border border-gray-500 p-3">
                                <div class="flex justify-center space-x-2">
                                    @foreach ($tintColors as $tintColor)
                                        @if ($tintColor->color == $uniqueColor->color)
                                            <img src="{{ asset('storage/' . $tintColor->color_photo_path) }}" 
                                            alt="{{ $tintColor->tint }}" class="rounded-full w-10 h-10 object-cover cursor-pointer border border-4 border-black"
                                            wire:click="tintDetails({{$tintColor->id}})">
                                        @endif
                                    @endforeach
                                </div>
                            </td>

                            <!-- Hue -->
                            <td class="border border-gray-500 p-3">
                                <div class="flex justify-center">
                                    @foreach ($hueColors as $hueColor)
                                        @if ($hueColor->hue == $uniqueColor->color)
                                            <img src="{{ asset('storage/' . $hueColor->color_photo_path) }}"
                                            alt="{{ $hueColor->hue }}" class="rounded-full w-10 h-10 object-cover cursor-pointer border border-4 border-black"
                                            wire:click="hueDetails({{$hueColor->id}})">
                                        @endif
                                    @endforeach
                                </div>
                            </td>

                            <!-- Shade -->
                            <td class="border border-gray-500 p-3">
                                <div class="flex justify-center space-x-2">
                                    @foreach ($shadeColors as $shadeColor)
                                        @if ($shadeColor->color == $uniqueColor->color)
                                            <img src="{{ asset('storage/' . $shadeColor->color_photo_path) }}" 
                                            alt="{{ $shadeColor->shade }}" class="rounded-full w-10 h-10 object-cover cursor-pointer border border-4 border-black"
                                            wire:click="shadeDetails({{$shadeColor->id}})">
                                        @endif
                                    @endforeach
                                </div>
                            </td>

                            <!-- Tone -->
                            <td class="border border-gray-500 p-3">
                                <div class="flex justify-center space-x-2">
                                    @foreach ($toneColors as $toneColor)
                                        @if ($toneColor->color == $uniqueColor->color)
                                            <img src="{{ asset('storage/' . $toneColor->color_photo_path) }}" 
                                            alt="{{ $toneColor->tone }}" class="rounded-full w-10 h-10 object-cover cursor-pointer border border-4 border-black"
                                            wire:click="toneDetails({{$toneColor->id}})">
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if ($showTints)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 text-black">
            <div class="bg-white p-5 rounded-lg w-96">
                <h2 class="text-xl font-bold mb-3">Color Details</h2>
                <img src="{{ asset('storage/' . $selectedColor->color_photo_path) }}" class="w-32 h-32 mx-auto rounded-full">
                <p class="mt-3"><strong>Color:</strong> {{ ucwords($selectedColor->tint) }}</p>
                <p><strong>Base Color:</strong> {{ ucwords($selectedColor->color) }}</p>
                <p><strong>Base Color (%):</strong> {{ ucwords($selectedColor->base) }}</p>
                <p><strong>White (%):</strong> {{$selectedColor->white}}</p>
                <div class="flex justify-center">
                    <button class="mt-3 bg-red-500 text-white px-4 py-2 rounded" wire:click="$set('showTints', false)">Close</button>
                </div>
            </div>
        </div>
    @endif
    @if ($showHues)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 text-black">
            <div class="bg-white p-5 rounded-lg w-96">
                <h2 class="text-xl font-bold mb-3">Color Details</h2>
                <img src="{{ asset('storage/' . $selectedColor->color_photo_path) }}" class="w-32 h-32 mx-auto rounded-full">
                <p class="mt-3"><strong>Color:</strong> {{ ucwords($selectedColor->hue) }}</p>
                <p><strong>Cyan (%):</strong> {{ ucwords($selectedColor->cyan) }}</p>
                <p><strong>Magenta (%):</strong> {{ ucwords($selectedColor->magenta) }}</p>
                <p><strong>Yellow (%):</strong> {{$selectedColor->yellow}}</p>
                <p><strong>Black (%):</strong> {{$selectedColor->black}}</p>
                <div class="flex justify-center">
                    <button class="mt-3 bg-red-500 text-white px-4 py-2 rounded" wire:click="$set('showHues', false)">Close</button>
                </div>
            </div>
        </div>
    @endif
    @if ($showShades)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 text-black">
            <div class="bg-white p-5 rounded-lg w-96">
                <h2 class="text-xl font-bold mb-3">Color Details</h2>
                <img src="{{ asset('storage/' . $selectedColor->color_photo_path) }}" class="w-32 h-32 mx-auto rounded-full">
                <p class="mt-3"><strong>Color:</strong> {{ ucwords($selectedColor->shade) }}</p>
                <p><strong>Base Color:</strong> {{ ucwords($selectedColor->color) }}</p>
                <p><strong>Base Color (%):</strong> {{ ucwords($selectedColor->base) }}</p>
                <p><strong>Black (%):</strong> {{$selectedColor->black}}</p>
                <div class="flex justify-center">
                    <button class="mt-3 bg-red-500 text-white px-4 py-2 rounded" wire:click="$set('showShades', false)">Close</button>
                </div>
            </div>
        </div>
    @endif
    @if ($showTones)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 text-black">
            <div class="bg-white p-5 rounded-lg w-96">
                <h2 class="text-xl font-bold mb-3">Color Details</h2>
                <img src="{{ asset('storage/' . $selectedColor->color_photo_path) }}" class="w-32 h-32 mx-auto rounded-full">
                <p class="mt-3"><strong>Color:</strong> {{ ucwords($selectedColor->tone) }}</p>
                <p><strong>Base Color:</strong> {{ ucwords($selectedColor->color) }}</p>
                <p><strong>Base Color (%):</strong> {{ ucwords($selectedColor->base) }}</p>
                <p><strong>Gray (%):</strong> {{$selectedColor->gray}}</p>
                <div class="flex justify-center">
                    <button class="mt-3 bg-red-500 text-white px-4 py-2 rounded" wire:click="$set('showTones', false)">Close</button>
                </div>
            </div>
        </div>
    @endif
</div>
