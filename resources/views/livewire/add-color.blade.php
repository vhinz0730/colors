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
                <form wire:submit.prevent="create" enctype="multipart/form-data" class="w-1/3 mx-auto mt-10 bg-sky-200 rounded-lg shadow-lg p-5">
                    @csrf            
                    <div class="block">
                        <div class="block mt-4">
                            <label for="profile_picture" class="block text-sm font-medium text-gray-700">Color Picture</label>
                                <input type="file" id="color_picture" wire:model="color_picture" class="block mt-1 w-full text-black" accept="image/*" onchange="previewImage(event)"/>
                                    <div class="mt-4">
                                        <img id="profile_picture_preview" src="" alt="Profile Picture Preview" class="hidden w-32 h-32 object-cover border border-gray-300 rounded"/>
                                    </div>
                        </div>
                    </div>

                    <div class="block mt-4">
                        <x-label for="name" value="{{ __('Tint Name') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="tint" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="base" value="{{ __('Base Color Name') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="color" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="base" value="{{ __('Base Color(%)') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="base" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="white" value="{{ __('White(%)') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="white" required />
                    </div>

                    <div class="flex flex-wrap justify-center mt-5 ml-8">
                        <div x-data="{ hover: false }" class="flex-1">
                            <button x-on:mouseover="hover = true" x-on:mouseout="hover = false" class="btn min-w-[10rem] min-h-[3rem] bg-green-600 font-medium text-black hover:bg-green-700 focus:bg-green-700 active:bg-primary-focus/90 rounded-full" type="submit" aria-label="Save changes" :class="{ 'bg-green-700': hover }">
                                <i class="fa fa-save" aria-hidden="true"></i>
                                    <span x-show="hover" class="ml-2">Save</span>
                            </button>
                        </div>
                        <div x-data="{ hover: false }" class="flex-1">
                            <button x-on:mouseover="hover = true" x-on:mouseout="hover = false" type="button" wire:click="resetpage" class="btn min-w-[10rem] min-h-[3rem] bg-red-600 font-medium text-black hover:bg-red-700 focus:bg-red-700 active:bg-primary-focus/90 rounded-full">
                                <i class="fa fa-refresh"></i>
                                    <span x-show="hover">Reset</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div x-show="showForm === 'form2'" class="bg-transparent min-h-screen mt-6">
                <form wire:submit.prevent="create" enctype="multipart/form-data" class="w-1/3 mx-auto mt-10 bg-sky-200 rounded-lg shadow-lg p-5">
                    @csrf            
                    <div class="block">
                        <div class="block mt-4">
                            <label for="profile_picture" class="block text-sm font-medium text-gray-700">Color Picture</label>
                                <input type="file" id="color_picture" wire:model="color_picture" class="block mt-1 w-full text-black" accept="image/*" onchange="previewImage(event)"/>
                                    <div class="mt-4">
                                        <img id="profile_picture_preview" src="" alt="Profile Picture Preview" class="hidden w-32 h-32 object-cover border border-gray-300 rounded"/>
                                    </div>
                        </div>
                    </div>

                    <div class="block mt-4">
                        <x-label for="name" value="{{ __('Hue Name') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="hue" required />
                    </div>
                    <div class="mt-4 text-center text-black">CMYK VALUE(%)</div>
                    <div class="block">
                        <x-label for="base" value="{{ __('Cyan') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="cyan" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="white" value="{{ __('Magenta') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="magenta" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="white" value="{{ __('Yellow') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="yellow" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="white" value="{{ __('Black') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="black" required />
                    </div>

                    <div class="flex flex-wrap justify-center mt-5 ml-8">
                        <div x-data="{ hover: false }" class="flex-1">
                            <button x-on:mouseover="hover = true" x-on:mouseout="hover = false" class="btn min-w-[10rem] min-h-[3rem] bg-green-600 font-medium text-black hover:bg-green-700 focus:bg-green-700 active:bg-primary-focus/90 rounded-full" type="submit" aria-label="Save changes" :class="{ 'bg-green-700': hover }">
                                <i class="fa fa-save" aria-hidden="true"></i>
                                    <span x-show="hover" class="ml-2">Save</span>
                            </button>
                        </div>
                        <div x-data="{ hover: false }" class="flex-1">
                            <button x-on:mouseover="hover = true" x-on:mouseout="hover = false" type="button" wire:click="resetpage" class="btn min-w-[10rem] min-h-[3rem] bg-red-600 font-medium text-black hover:bg-red-700 focus:bg-red-700 active:bg-primary-focus/90 rounded-full">
                                <i class="fa fa-refresh"></i>
                                    <span x-show="hover">Reset</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div x-show="showForm === 'form3'" class="bg-transparent min-h-screen mt-6">
                <form wire:submit.prevent="create" enctype="multipart/form-data" class="w-1/3 mx-auto mt-10 bg-sky-200 rounded-lg shadow-lg p-5">
                    @csrf            
                    <div class="block">
                        <div class="block mt-4">
                            <label for="profile_picture" class="block text-sm font-medium text-gray-700">Color Picture</label>
                                <input type="file" id="color_picture" wire:model="color_picture" class="block mt-1 w-full text-black" accept="image/*" onchange="previewImage(event)"/>
                                    <div class="mt-4">
                                        <img id="profile_picture_preview" src="" alt="Profile Picture Preview" class="hidden w-32 h-32 object-cover border border-gray-300 rounded"/>
                                    </div>
                        </div>
                    </div>

                    <div class="block mt-4">
                        <x-label for="name" value="{{ __('Shade Name') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="shade" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="base" value="{{ __('Base Color Name') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="color" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="base" value="{{ __('Base Color(%)') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="base" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="white" value="{{ __('Black(%)') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="black" required />
                    </div>

                    <div class="flex flex-wrap justify-center mt-5 ml-8">
                        <div x-data="{ hover: false }" class="flex-1">
                            <button x-on:mouseover="hover = true" x-on:mouseout="hover = false" class="btn min-w-[10rem] min-h-[3rem] bg-green-600 font-medium text-black hover:bg-green-700 focus:bg-green-700 active:bg-primary-focus/90 rounded-full" type="submit" aria-label="Save changes" :class="{ 'bg-green-700': hover }">
                                <i class="fa fa-save" aria-hidden="true"></i>
                                    <span x-show="hover" class="ml-2">Save</span>
                            </button>
                        </div>
                        <div x-data="{ hover: false }" class="flex-1">
                            <button x-on:mouseover="hover = true" x-on:mouseout="hover = false" type="button" wire:click="resetpage" class="btn min-w-[10rem] min-h-[3rem] bg-red-600 font-medium text-black hover:bg-red-700 focus:bg-red-700 active:bg-primary-focus/90 rounded-full">
                                <i class="fa fa-refresh"></i>
                                    <span x-show="hover">Reset</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div x-show="showForm === 'form4'" class="bg-transparent min-h-screen mt-6">
                <form wire:submit.prevent="create" enctype="multipart/form-data" class="w-1/3 mx-auto mt-10 bg-sky-200 rounded-lg shadow-lg p-5">
                    @csrf            
                    <div class="block">
                        <div class="block mt-4">
                            <label for="profile_picture" class="block text-sm font-medium text-gray-700">Color Picture</label>
                                <input type="file" id="color_picture" wire:model="color_picture" class="block mt-1 w-full text-black" accept="image/*" onchange="previewImage(event)"/>
                                    <div class="mt-4">
                                        <img id="profile_picture_preview" src="" alt="Profile Picture Preview" class="hidden w-32 h-32 object-cover border border-gray-300 rounded"/>
                                    </div>
                        </div>
                    </div>

                    <div class="block mt-4">
                        <x-label for="name" value="{{ __('Tone Name') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="tone" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="base" value="{{ __('Base Color Name') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="color" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="base" value="{{ __('Base Color(%)') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="base" required />
                    </div>

                    <div class="block mt-4">
                        <x-label for="white" value="{{ __('Gray(%)') }}" />
                            <x-input class="block mt-1 w-full bg-transparent text-black" type="text" wire:model="gray" required />
                    </div>

                    <div class="flex flex-wrap justify-center mt-5 ml-8">
                        <div x-data="{ hover: false }" class="flex-1">
                            <button x-on:mouseover="hover = true" x-on:mouseout="hover = false" class="btn min-w-[10rem] min-h-[3rem] bg-green-600 font-medium text-black hover:bg-green-700 focus:bg-green-700 active:bg-primary-focus/90 rounded-full" type="submit" aria-label="Save changes" :class="{ 'bg-green-700': hover }">
                                <i class="fa fa-save" aria-hidden="true"></i>
                                    <span x-show="hover" class="ml-2">Save</span>
                            </button>
                        </div>
                        <div x-data="{ hover: false }" class="flex-1">
                            <button x-on:mouseover="hover = true" x-on:mouseout="hover = false" type="button" wire:click="resetpage" class="btn min-w-[10rem] min-h-[3rem] bg-red-600 font-medium text-black hover:bg-red-700 focus:bg-red-700 active:bg-primary-focus/90 rounded-full">
                                <i class="fa fa-refresh"></i>
                                    <span x-show="hover">Reset</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
    </div>
    @if($success)
        <div class="fixed inset-0 bg-green-500 bg-opacity-75 flex items-center justify-center z-50 mx-auto">
            <div class="bg-green-700 p-6 rounded-lg shadow-lg  max-w-3xl w-1/4 overflow-y-auto">
                <h1 class="flex items-center justify-center text-center">Color successfully added</h1>
                <div class="flex justify-center gap-4 mt-5">
                    <x-button wire:click="$set('success', false)" class="bg-gray-500 text-white">Okay</x-button>
                </div>
            </div>
        </div>
    @endif
</div>