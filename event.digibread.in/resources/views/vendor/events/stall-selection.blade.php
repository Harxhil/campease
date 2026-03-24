@extends('layouts.vendor')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" 
     x-data="stallMap()" 
     x-init="init()">
    
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center text-sm text-gray-600 mb-4">
            <a href="{{ route('vendor.events.browse') }}" class="hover:text-gray-900">Events</a>
            <svg class="mx-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
            </svg>
            <a href="{{ route('vendor.events.show', $event->id) }}" class="hover:text-gray-900">{{ $event->name }}</a>
            <svg class="mx-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
            </svg>
            <span>Select Stall</span>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">Select Your Stall Location</h1>
        <p class="mt-1 text-sm text-gray-600">Choose an available stall from the map below</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Stall Map -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <!-- Map Controls -->
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-4">
                        <button @click="zoomIn()" 
                                class="p-2 bg-gray-100 hover:bg-gray-200 rounded-md">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>
                        <button @click="zoomOut()" 
                                class="p-2 bg-gray-100 hover:bg-gray-200 rounded-md">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM7 10h6" />
                            </svg>
                        </button>
                        <button @click="resetZoom()" 
                                class="text-sm text-gray-600 hover:text-gray-900">
                            Reset View
                        </button>
                    </div>
                    
                    <!-- Legend -->
                    <div class="flex items-center space-x-4 text-xs">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-green-400 border border-green-600 rounded mr-1"></div>
                            <span>Available</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-blue-400 border-2 border-blue-600 rounded mr-1"></div>
                            <span>Selected</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-red-400 border border-red-600 rounded mr-1"></div>
                            <span>Booked</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-gray-400 border border-gray-600 rounded mr-1"></div>
                            <span>Blocked</span>
                        </div>
                    </div>
                </div>

                <!-- Stall Grid -->
                <div class="border-2 border-gray-300 rounded-lg p-4 bg-gray-50 overflow-auto" 
                     style="max-height: 600px;">
                    
                    <!-- Stage Label -->
                    <div class="text-center mb-4 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg font-bold">
                        🎭 STAGE / ENTRANCE
                    </div>

                    <!-- Grid -->
                    <div class="grid gap-2" 
                         :style="`grid-template-columns: repeat(${gridCols}, minmax(0, 1fr));`">
                        <template x-for="stall in stalls" :key="stall.id">
                            <div @click="selectStall(stall)"
                                 :class="{
                                     'bg-green-400 border-green-600 hover:bg-green-500 cursor-pointer': stall.status === 'available',
                                     'bg-blue-400 border-blue-600 border-2': stall.status === 'available' && selectedStall?.id === stall.id,
                                     'bg-red-400 border-red-600 cursor-not-allowed': stall.status === 'booked',
                                     'bg-gray-400 border-gray-600 cursor-not-allowed': stall.status === 'blocked'
                                 }"
                                 class="border rounded-lg p-3 text-center transition-all hover:scale-105 relative group"
                                 :title="stall.position">
                                <div class="text-xs font-semibold" x-text="stall.position"></div>
                                <div class="text-xs mt-1" x-text="stall.category_name"></div>
                                
                                <!-- Hover Tooltip -->
                                <div class="absolute hidden group-hover:block bg-gray-900 text-white text-xs rounded p-2 z-10 -top-12 left-1/2 transform -translate-x-1/2 whitespace-nowrap">
                                    <div x-text="stall.position"></div>
                                    <div x-text="'₹' + stall.price.toLocaleString()"></div>
                                    <div x-text="stall.category_name"></div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Exit Label -->
                    <div class="text-center mt-4 py-2 bg-gray-700 text-white rounded-lg font-semibold">
                        🚪 EXIT
                    </div>
                </div>
            </div>
        </div>

        <!-- Application Form -->
        <div>
            <div class="bg-white rounded-lg shadow-lg p-6 sticky top-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Application Summary</h3>
                
                <form action="{{ route('vendor.applications.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $event->id }}">
                    <input type="hidden" name="stall_id" x-model="selectedStall?.id">

                    <!-- Selected Stall Info -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg" x-show="selectedStall">
                        <div class="text-sm text-gray-600 mb-2">Selected Stall</div>
                        <div class="text-xl font-bold text-gray-900" x-text="selectedStall?.position"></div>
                        <div class="text-sm text-gray-600 mt-1" x-text="selectedStall?.category_name"></div>
                    </div>

                    <div x-show="!selectedStall" class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <p class="text-sm text-yellow-800">Please select a stall from the map</p>
                    </div>

                    <!-- Category -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stall Category</label>
                        <select name="category_id" required
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Select category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }} - ₹{{ number_format($category->price) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Document Uploads -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Required Documents</label>
                        
                        <div class="space-y-3">
                            <div>
                                <label class="text-xs text-gray-600">GST Certificate</label>
                                <input type="file" name="documents[gst]" accept=".pdf,.jpg,.jpeg,.png" required
                                       class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>
                            
                            <div>
                                <label class="text-xs text-gray-600">Business License</label>
                                <input type="file" name="documents[license]" accept=".pdf,.jpg,.jpeg,.png" required
                                       class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>
                            
                            <div>
                                <label class="text-xs text-gray-600">ID Proof</label>
                                <input type="file" name="documents[id]" accept=".pdf,.jpg,.jpeg,.png" required
                                       class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>
                        </div>
                    </div>

                    <!-- Price Breakdown -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Price Breakdown</h4>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Stall Fee</span>
                                <span class="font-semibold" x-text="'₹' + (selectedStall?.price || 0).toLocaleString()"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Platform Fee (3%)</span>
                                <span class="font-semibold" x-text="'₹' + ((selectedStall?.price || 0) * 0.03).toLocaleString()"></span>
                            </div>
                            <div class="border-t border-gray-300 pt-2 flex justify-between">
                                <span class="font-bold text-gray-900">Total Amount</span>
                                <span class="font-bold text-indigo-600 text-lg" x-text="'₹' + ((selectedStall?.price || 0) * 1.03).toLocaleString()"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="mb-6">
                        <label class="flex items-start">
                            <input type="checkbox" name="accept_terms" required
                                   class="mt-1 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <span class="ml-2 text-xs text-gray-600">
                                I agree to the event terms and conditions, and understand that refunds are subject to approval.
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            :disabled="!selectedStall"
                            :class="!selectedStall ? 'bg-gray-400 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700'"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Proceed to Payment
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function stallMap() {
    return {
        stalls: @json($stalls),
        selectedStall: null,
        gridCols: {{ $gridCols }},
        zoomLevel: 1,
        
        init() {
            console.log('Stall map initialized with', this.stalls.length, 'stalls');
        },
        
        selectStall(stall) {
            if (stall.status === 'available') {
                this.selectedStall = stall;
            }
        },
        
        zoomIn() {
            this.zoomLevel = Math.min(this.zoomLevel + 0.1, 2);
        },
        
        zoomOut() {
            this.zoomLevel = Math.max(this.zoomLevel - 0.1, 0.5);
        },
        
        resetZoom() {
            this.zoomLevel = 1;
        }
    }
}
</script>
@endsection