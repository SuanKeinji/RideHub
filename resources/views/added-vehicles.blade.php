<!-- Added Vehicles Modal -->
<div id="addedVehiclesModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-xl shadow-xl w-[320px] p-4">
        <div class="flex items-center mb-4 border-b pb-2">
            <i class="fas fa-list-check text-blue-600 mr-2"></i>
            <h2 class="text-lg font-semibold text-gray-800">Added Vehicles</h2>
        </div>

        <!-- Vehicle List -->
        <div id="addedVehiclesList" class="space-y-3 max-h-64 overflow-y-auto"></div>

        <div class="mt-5 flex justify-end">
            <button onclick="closeAddedVehicles()" class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg font-medium">
                <i class="fas fa-times mr-2"></i>Close
            </button>
        </div>
    </div>
</div>

<script>
function openAddedVehicles() {
    document.getElementById('addedVehiclesModal').classList.remove('hidden');
    renderAddedVehicles();
}

function closeAddedVehicles() {
    document.getElementById('addedVehiclesModal').classList.add('hidden');
}

function renderAddedVehicles() {
    const list = document.getElementById('addedVehiclesList');
    const multiBooking = JSON.parse(localStorage.getItem('multiBooking')) || [];

    list.innerHTML = '';

    if (multiBooking.length === 0) {
        list.innerHTML = `<p class="text-gray-500 text-center">No vehicles added.</p>`;
        return;
    }

    multiBooking.forEach((v, i) => {
        const card = document.createElement('div');
        card.className = "flex justify-between items-start bg-gray-50 rounded-lg p-3 border";
        card.innerHTML = `
            <div>
                <p class="text-sm font-semibold text-gray-800">#${i + 1} Vehicle ID: ${v.vehicle_id}</p>
                <p class="text-xs text-gray-600">${v.pickup_date} — ${v.dropoff_date}</p>
            </div>
            <button onclick="removeVehicle(${i})" class="text-red-500 hover:text-red-700">
                <i class="fas fa-trash"></i>
            </button>
        `;
        list.appendChild(card);
    });
}

function removeVehicle(index) {
    let multiBooking = JSON.parse(localStorage.getItem('multiBooking')) || [];
    multiBooking.splice(index, 1);
    localStorage.setItem('multiBooking', JSON.stringify(multiBooking));
    renderAddedVehicles();
}
</script>
