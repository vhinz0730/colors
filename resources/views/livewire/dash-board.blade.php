<div>
    <div class="container mx-auto px-4 py-8" x-data="{ showForm: 'form1' }">
        <!-- Tab navigation -->
        <div class="flex flex-col sm:flex-row justify-center mx-auto w-full sm:w-1/3 border border-black rounded-lg overflow-hidden">
            <button 
                x-on:click="showForm = 'form1'" 
                :class="showForm === 'form1' ? 'bg-blue-500 text-white hover:bg-blue-500 hover:text-white' : 'bg-gray-300 text-black hover:bg-blue-300 hover:text-black'"
                class="flex-1 px-4 py-2 rounded-t-lg sm:rounded-l-lg sm:rounded-tr-none sm:rounded-br-none sm:w-1/5">
                Tints
            </button>
            <button 
                x-on:click="showForm = 'form2'" 
                :class="showForm === 'form2' ? 'bg-blue-500 text-white hover:bg-blue-500 hover:text-white' : 'bg-gray-300 text-black hover:bg-blue-300 hover:text-black'"
                class="flex-1 px-4 py-2 sm:w-1/5">
                Hue
            </button>
            <button 
                x-on:click="showForm = 'form3'" 
                :class="showForm === 'form3' ? 'bg-blue-500 text-white hover:bg-blue-500 hover:text-white' : 'bg-gray-300 text-black hover:bg-blue-300 hover:text-black'"
                class="flex-1 px-4 py-2 sm:w-1/5">
                Shades
            </button>
            <button 
                x-on:click="showForm = 'form4'" 
                :class="showForm === 'form4' ? 'bg-blue-500 text-white hover:bg-blue-500 hover:text-white' : 'bg-gray-300 text-black hover:bg-blue-300 hover:text-black'"
                class="flex-1 px-4 py-2 sm:w-1/5">
                Tones
            </button>
        </div>


            <div x-show="showForm === 'form1'" class="bg-transparent min-h-screen mt-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($tintColors as $tintColor)
                <div class="w-full bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 p-2">
                    <div class="flex flex-col items-center pb-10">
                        <img src="{{ asset('storage/' . $tintColor->color_photo_path) }}" alt="{{ $tintColor->tint }}" class="rounded-full w-12 h-12 object-cover">
                        <h5 class="mb-1 text-xl font-medium text-gray-900 dark:text-white">{{ ucwords ($tintColor -> tint) }}</h5>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Base Color(Name): {{ ucwords ($tintColor -> color) }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Base Color(%): {{ $tintColor -> base }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">White(%): {{ $tintColor -> white }}</span>
                            <div class="flex mt-4 md:mt-6">
                                <button wire:click="editTint({{ $tintColor->id }})" class="bg-blue-500 text-white px-4 py-2 rounded-lg">Edit</button>
                                <button wire:click="delete({{ $tintColor->id }})" class="bg-red-500 text-white px-4 py-2 rounded-lg ml-2">Delete</button>
                            </div>
                    </div>
                </div>
                @endforeach
            </div>
            </div>
            <div x-show="showForm === 'form2'" class="bg-transparent min-h-screen mt-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($hueColors as $hueColor)
                <div class="w-full bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 p-2">
                    <div class="flex flex-col items-center pb-10">
                        <img src="{{ asset('storage/' . $hueColor->color_photo_path) }}" alt="{{ $hueColor->hue }}" class="rounded-full w-12 h-12 object-cover">
                        <h5 class="mb-1 text-xl font-medium text-gray-900 dark:text-white">{{ ucwords ($hueColor -> hue) }}</h5>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Cyan(%): {{ $hueColor -> cyan }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Magenta(%): {{ $hueColor -> magenta }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Yellow(%): {{ $hueColor -> yellow }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Black(%): {{ $hueColor -> black }}</span>
                            <div class="flex mt-4 md:mt-6">
                                <button wire:click="editHue({{ $hueColor->id }})" class="bg-blue-500 text-white px-4 py-2 rounded-lg">Edit</button>
                                <button wire:click="delete({{ $hueColor->id }})" class="bg-red-500 text-white px-4 py-2 rounded-lg ml-2">Delete</button>
                            </div>
                    </div>
                </div>
                @endforeach
            </div>
            </div>
            <div x-show="showForm === 'form3'" class="bg-transparent min-h-screen mt-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($shadeColors as $shadeColor)
                <div class="w-full bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 p-2">
                    <div class="flex flex-col items-center pb-10">
                        <img src="{{ asset('storage/' . $shadeColor->color_photo_path) }}" alt="{{ $shadeColor->shade }}" class="rounded-full w-12 h-12 object-cover">
                        <h5 class="mb-1 text-xl font-medium text-gray-900 dark:text-white">{{ ucwords ($shadeColor -> shade) }}</h5>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Base Color(Name): {{ ucwords ($shadeColor -> color) }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Base Color(%): {{ $shadeColor -> base }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Black(%): {{ $shadeColor -> black }}</span>
                            <div class="flex mt-4 md:mt-6">
                                <button wire:click="editShade   ({{ $shadeColor->id }})" class="bg-blue-500 text-white px-4 py-2 rounded-lg">Edit</button>
                                <button wire:click="delete({{ $shadeColor->id }})" class="bg-red-500 text-white px-4 py-2 rounded-lg ml-2">Delete</button>
                            </div>
                    </div>
                </div>
                @endforeach
            </div>
            </div>
            <div x-show="showForm === 'form4'" class="bg-transparent min-h-screen mt-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($toneColors as $toneColor)
                <div class="w-full bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700 p-2">
                    <div class="flex flex-col items-center pb-10">
                        <img src="{{ asset('storage/' . $toneColor->color_photo_path) }}" alt="{{ $toneColor->tone }}" class="rounded-full w-12 h-12 object-cover">
                        <h5 class="mb-1 text-xl font-medium text-gray-900 dark:text-white">{{ ucwords ($toneColor -> tone) }}</h5>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Base Color(Name): {{ ucwords ($toneColor -> color) }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Base Color(%): {{ $toneColor -> base }}</span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Gray(%): {{ $toneColor -> gray }}</span>
                            <div class="flex mt-4 md:mt-6">
                                <button wire:click="editTone({{ $toneColor->id }})" class="bg-blue-500 text-white px-4 py-2 rounded-lg">Edit</button>
                                <button wire:click="delete({{ $toneColor->id }})" class="bg-red-500 text-white px-4 py-2 rounded-lg ml-2">Delete</button>
                            </div>
                    </div>
                </div>
                @endforeach
            </div>
            </div>

            
           

    </div>
@if($editingTint)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 mx-auto">
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-3xl w-full overflow-y-auto flex justify-center">
            <div class="mx-auto w-1/3">
                <h3 class="text-lg font-semibold mb-2 text-black text-center">Edit Color</h3>

                <label for="tint" class="block text-black font-medium">Tint</label>
                <input type="text" id="tint" wire:model="tint" placeholder="Tint" class="w-full p-2 border rounded text-black">

                <label for="color" class="block text-black font-medium mt-2">Color</label>
                <input type="text" id="color" wire:model="color" placeholder="Color" class="w-full p-2 border rounded text-black">

                <label for="base" class="block text-black font-medium mt-2">Base (%)</label>
                <input type="number" id="base" wire:model="base" placeholder="Base (%)" class="w-full p-2 border rounded text-black">

                <label for="white" class="block text-black font-medium mt-2">White (%)</label>
                <input type="number" id="white" wire:model="white" placeholder="White (%)" class="w-full p-2 border rounded text-black">

                <label for="color_picture" class="block text-black font-medium mt-2">Color Picture</label>
                <input type="file" id="color_picture" wire:model="color_picture" class="w-full p-2 border rounded text-black mb-4">

                <button wire:click="updateTint" class="bg-green-500 text-white px-4 py-2 rounded-lg">Save</button>
                <button wire:click="resetForm" class="bg-gray-500 text-white px-4 py-2 rounded-lg ml-2">Cancel</button>
            </div>
        </div>
    </div>
@endif

@if($editingHue)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 mx-auto">
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-3xl w-full overflow-y-auto flex justify-center">
            <div class="mx-auto w-1/3">
                <h3 class="text-lg font-semibold mb-2 text-black text-center">Edit Color</h3>

                <label for="hue" class="block text-black font-medium">Hue</label>
                <input type="text" wire:model="hue" placeholder="Hue" class="w-full p-2 border rounded text-black">

                <label for="Cyan" class="block text-black font-medium">Cyan</label>
                <input type="number" wire:model="cyan" placeholder="Cyan (%)" class="w-full p-2 border rounded text-black mt-2">

                <label for="Magenta" class="block text-black font-medium">Magenta</label>
                <input type="number" wire:model="magenta" placeholder="Magenta (%)" class="w-full p-2 border rounded text-black mt-2">

                <label for="Yellow" class="block text-black font-medium">Yellow</label>
                <input type="number" wire:model="yellow" placeholder="Yellow (%)" class="w-full p-2 border rounded text-black mt-2">

                <label for="Black" class="block text-black font-medium">Black</label>
                <input type="number" wire:model="black" placeholder="Black (%)" class="w-full p-2 border rounded text-black mt-2">

                <label for="Color Picture" class="block text-black font-medium">Color Picture</label>
                <input type="file" wire:model="color_picture" class="w-full p-2 border rounded text-black mt-2 mb-4">

                <button wire:click="updateHue" class="bg-green-500 text-white px-4 py-2 rounded-lg">Save</button>
                <button wire:click="resetForm" class="bg-gray-500 text-white px-4 py-2 rounded-lg ml-2">Cancel</button>
            </div>
        </div>
    </div>
@endif

@if($editingShade)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 mx-auto">
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-3xl w-full overflow-y-auto flex justify-center">
            <div class="mx-auto w-1/3">
                <h3 class="text-lg font-semibold mb-2 text-black text-center">Edit Color</h3>

                <label for="shade" class="block text-black font-medium">Shade</label>
                <input type="text" id="shade" wire:model="shade" placeholder="Shade" class="w-full p-2 border rounded text-black">

                <label for="color" class="block text-black font-medium mt-2">Color</label>
                <input type="text" id="color" wire:model="color" placeholder="Color" class="w-full p-2 border rounded text-black">

                <label for="base" class="block text-black font-medium mt-2">Base (%)</label>
                <input type="number" id="base" wire:model="base" placeholder="Base (%)" class="w-full p-2 border rounded text-black">

                <label for="black" class="block text-black font-medium mt-2">Black (%)</label>
                <input type="number" id="black" wire:model="black" placeholder="Black (%)" class="w-full p-2 border rounded text-black">

                <label for="color_picture" class="block text-black font-medium mt-2">Color Picture</label>
                <input type="file" id="color_picture" wire:model="color_picture" class="w-full p-2 border rounded text-black mb-4">

                <button wire:click="updateShade" class="bg-green-500 text-white px-4 py-2 rounded-lg">Save</button>
                <button wire:click="resetForm" class="bg-gray-500 text-white px-4 py-2 rounded-lg ml-2">Cancel</button>
            </div>
        </div>
    </div>
@endif

@if($editingTone)
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 mx-auto">
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-3xl w-full overflow-y-auto flex justify-center">
            <div class="mx-auto w-1/3">
                <h3 class="text-lg font-semibold mb-2 text-black text-center">Edit Color</h3>

                <label for="tone" class="block text-black font-medium">Tone</label>
                <input type="text" id="tone" wire:model="tone" placeholder="Tone" class="w-full p-2 border rounded text-black">

                <label for="color" class="block text-black font-medium mt-2">Color</label>
                <input type="text" id="color" wire:model="color" placeholder="Color" class="w-full p-2 border rounded text-black">

                <label for="base" class="block text-black font-medium mt-2">Base (%)</label>
                <input type="number" id="base" wire:model="base" placeholder="Base (%)" class="w-full p-2 border rounded text-black">

                <label for="gray" class="block text-black font-medium mt-2">Gray (%)</label>
                <input type="number" id="gray" wire:model="gray" placeholder="Gray (%)" class="w-full p-2 border rounded text-black">

                <label for="color_picture" class="block text-black font-medium mt-2">Color Picture</label>
                <input type="file" id="color_picture" wire:model="color_picture" class="w-full p-2 border rounded text-black mb-4">

                <button wire:click="updateTone" class="bg-green-500 text-white px-4 py-2 rounded-lg">Save</button>
                <button wire:click="resetForm" class="bg-gray-500 text-white px-4 py-2 rounded-lg ml-2">Cancel</button>
            </div>
        </div>
    </div>
@endif

</div>
