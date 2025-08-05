<x-app-layout>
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
                            
                                <div class="inline-flex items-center mt-2">
                                    <div>
                                        <button x-on:mouseover="hover = true" x-on:mouseout="hover = false" wire:click=""
                                          class="btn min-w-[3rem] bg-blue-600 font-medium text-black hover:bg-green-600 focus:bg-green-600 active:bg-primary-focus/90 rounded-full"
                                          type="submit"
                                          value="edit">
                                          <i class="fas fa-edit" ></i>
                                          <span>Edit</span>
                                        </button>
                                    </div>
                                    
                                    <div>
                                        <button x-on:mouseover="hover = true" x-on:mouseout="hover = false" wire:click=""
                                          class="btn min-w-[3rem] bg-blue-600 font-medium text-black hover:bg-red-600 focus:bg-red-600 active:bg-primary-focus/90 rounded-full"
                                          type="submit"
                                          value="delete">
                                          <i class="fa fa-trash"></i>
                                          <span>Delete</span>
                                        </button>
                                    </div> 
                        
                                </div>
            </div>

            <div x-show="showForm === 'form2'" class="bg-transparent min-h-screen mt-6">
                
            </div>

            <div x-show="showForm === 'form3'" class="bg-transparent min-h-screen mt-6">
                
            </div>

            <div x-show="showForm === 'form4'" class="bg-transparent min-h-screen mt-6">
                
            </div>

    </div>
</div>
</x-app-layout>