<!-- Confirmation Modal -->
<div id="confirmModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-[120] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
        <div class="p-6">
            <!-- Icon -->
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            
            <!-- Content -->
            <div class="text-center">
                <h3 class="text-lg font-semibold text-gray-900 mb-2" id="confirmTitle">Xác nhận</h3>
                <p class="text-sm text-gray-600 mb-6" id="confirmMessage">Bạn có chắc chắn muốn thực hiện hành động này?</p>
            </div>
            
            <!-- Actions -->
            <div class="flex gap-3">
                <button onclick="cancelConfirm()" 
                        class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                    Hủy
                </button>
                <button onclick="acceptConfirm()" 
                        class="flex-1 px-4 py-2.5 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition-colors">
                    Xác nhận
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let confirmCallback = null;

function showConfirm(message, title = 'Xác nhận') {
    return new Promise((resolve) => {
        const modal = document.getElementById('confirmModal');
        const titleEl = document.getElementById('confirmTitle');
        const messageEl = document.getElementById('confirmMessage');
        
        titleEl.textContent = title;
        messageEl.textContent = message;
        modal.classList.remove('hidden');
        
        confirmCallback = resolve;
    });
}

function acceptConfirm() {
    const modal = document.getElementById('confirmModal');
    modal.classList.add('hidden');
    if (confirmCallback) {
        confirmCallback(true);
        confirmCallback = null;
    }
}

function cancelConfirm() {
    const modal = document.getElementById('confirmModal');
    modal.classList.add('hidden');
    if (confirmCallback) {
        confirmCallback(false);
        confirmCallback = null;
    }
}

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        cancelConfirm();
    }
});

// Close modal on background click
document.getElementById('confirmModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        cancelConfirm();
    }
});
</script>
