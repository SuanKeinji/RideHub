<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vehicle - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
      background: url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.1.0&q=60&w=3000') 
        no-repeat center center fixed;
      background-size: cover;
      font-family: 'Inter', sans-serif;
      backdrop-filter: blur(6px);
}  
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body>
   <!-- Navigation -->
    <nav class="bg-black text-white px-6">
    <div class="max-w-7xl mx-auto flex justify-between items-center h-20"> 
        <!-- Fixed nav height -->
        
        <div class="flex items-center space-x-3">
            <div class="h-full flex items-center"> 
                <!-- Logo wrapper keeps nav height steady -->
                <img src="{{ asset('logo.png') }}" alt="RideHub Logo" class="logo-img h-[80px] w-auto object-contain" />
            </div>
        </div>


            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">HOME</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto bg-[rgba(33,34,41,0.95)] shadow-lg rounded-lg p-6 flex gap-6 shadow-gray-500">
            <div class="flex-shrink-0">
                <div id="image-preview" class="w-32 h-32 bg-blue-200 rounded flex items-center justify-center text-gray-500 border-2 border-dashed border-gray-300" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 128px;">
                    <i class="fas fa-camera text-2xl text-white"></i>
                    <p class="text-white text-xs mt-1">Upload Image</p>
                </div>
            </div>
            <div class="flex-1 ">
                <a href="{{ route('car-owner-dashboard') }}" class="inline-block mb-4 px-4 py-2 border border-red-600 bg-red-600 text-white rounded hover:bg-red-700 hover:border-red-700" style="position: absolute; top: 90px; right: 10px; z-index: 10;">&larr; Back</a>
                <form method="POST" action="{{ route('store-vehicle-session') }}" enctype="multipart/form-data" class="space-y-4 ">
                    @csrf
                    <div class="flex items-center">
                        <label for="owner" class="w-40 font-semibold text-white">Owner</label>
                        <input type="text" id="owner" name="owner" value="{{ old('owner', auth()->user()->email) }}" readonly class="flex-1  cursor-not-allowed focus:outline-none focus:ring-0 flex-1 border border-gray-300 rounded px-3 py-2" />
                    </div>
                    @error('owner')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center">
                        <label for="make" class="w-40 font-semibold text-white">Vehicle Manufacturer</label>
                        <input type="text" id="make" name="make" value="{{ old('make') }}" required class="flex-1 border border-gray-300 rounded px-3 py-2" />
                    </div>
                    @error('make')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center">
                        <label for="model" class="w-40 font-semibold text-white">Vehicle Model</label>
                        <input type="text" id="model" name="model" value="{{ old('model') }}" required class="flex-1 border border-gray-300 rounded px-3 py-2" />
                    </div>
                    @error('model')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center">
                        <label for="class" class="w-40 font-semibold text-white">Vehicle Class</label>
                        <select id="class" name="class" required class="flex-1 border border-gray-300 rounded px-3 py-2">
                            <option value="AUTO" {{ old('class') == 'AUTO' ? 'selected' : '' }}>AUTO</option>
                            <option value="SUV" {{ old('class') == 'SUV' ? 'selected' : '' }}>SUV</option>
                            <option value="VAN" {{ old('class') == 'VAN' ? 'selected' : '' }}>VAN</option>
                        </select>
                    </div>
                    @error('class')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center">
                        <label for="year" class="w-40 font-semibold text-white">Vehicle Year</label>
                        <input type="number" id="year" name="year" value="{{ old('year', 2019) }}" required class="flex-1 border border-gray-300 rounded px-3 py-2" />
                    </div>
                    @error('year')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center">
                        <label for="color" class="w-40 font-semibold text-white">Color</label>
                        <input type="text" id="color" name="color" value="{{ old('color') }}" required class="flex-1 border border-gray-300 rounded px-3 py-2" />
                    </div>
                    @error('color')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center">
                        <label for="seats" class="w-40 font-semibold text-white">Seat/s</label>
                        <input type="number" id="seats" name="seats" value="{{ old('seats') }}" required class="flex-1 border border-gray-300 rounded px-3 py-2" />
                    </div>
                    @error('seats')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <div class="flex items-center">
                        <label for="fuel_used" class="w-40 font-semibold text-white">Gas</label>
                        <input type="text" id="fuel_used" name="fuel_used" value="{{ old('fuel_used') }}" required class="flex-1 border border-gray-300 rounded px-3 py-2" />
                    </div>
                    @error('fuel_used')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center">
                        <label for="image" class="w-40 font-semibold text-white">Vehicle Image</label>
                        <input type="file" id="image" name="image" accept="image/*" class="text-white" required class="flex-1 border border-gray-300 rounded px-3 py-2" />
                    </div>
                    @error('image')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center">
                        <label for="contact_number" class="w-40 font-semibold text-white">Contact Number</label>
                        <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number', auth()->user()->carOwner->contact_number ?? auth()->user()->contact_number ?? '') }}" readonly class="flex-1 cursor-not-allowed focus:outline-none focus:ring-0 bg-gray-100  px-3 py-2" />
                    </div>
                    @error('contact_number')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center">
                        <label for="address" class="w-40 font-semibold text-white">Address</label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" required class="flex-1 border border-gray-300 rounded px-3 py-2" />
                    </div>
                    @error('address')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center">
                        <label for="transmission" class="w-40 font-semibold text-white">Transmission</label>
                        <select id="transmission" name="transmission" required class="flex-1 border border-gray-300 rounded px-3 py-2">
                            <option value="AT" {{ old('transmission') == 'AT' ? 'selected' : '' }}>AT</option>
                            <option value="MT" {{ old('transmission') == 'MT' ? 'selected' : '' }}>MT</option>
                        </select>
                    </div>
                    @error('transmission')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="flex items-center">
                        <label for="price" class="w-40 font-semibold text-white">Price (PHP)</label>
                        <input type="text" id="price" name="price" value="{{ old('price') }}" required class="flex-1 border border-gray-300 rounded px-3 py-2" />
                    </div>
                    @error('price')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <div class="mt-6 flex justify-center">
                        <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded font-semibold hover:bg-green-700 transition-colors">Add Car</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('image').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('image-preview');
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview" class="w-full h-full object-cover rounded" />';
                };
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '<i class="fas fa-camera text-2xl text-white"></i><p class="text-white text-xs mt-1">Upload Image</p>';
            }
        });
    </script>
</body>
</html>
