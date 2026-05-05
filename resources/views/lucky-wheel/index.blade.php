@extends('layouts.app')

@section('title', 'Vòng Quay May Mắn - NextTech')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-600 via-pink-500 to-red-500 py-12 px-4">
    <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-5xl font-bold text-white mb-4 animate-pulse">
                🎰 VÒNG QUAY MAY MẮN 🎰
            </h1>
            <p class="text-xl text-white/90">
                Quay để nhận voucher giảm giá hấp dẫn!
            </p>
            <p class="text-sm text-white/70 mt-2">
                ⏰ Mỗi ngày được quay 1 lần miễn phí
            </p>
        </div>

        <!-- Lucky Wheel Container -->
        <div class="relative">
            <!-- Wheel -->
            <div class="relative mx-auto" style="width: 500px; height: 500px;">
                <canvas id="wheelCanvas" width="500" height="500"></canvas>
                
                <!-- Center Button -->
                <button id="spinBtn" 
                        class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-24 h-24 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-full shadow-2xl flex items-center justify-center text-white font-bold text-lg hover:scale-110 transition-transform duration-200 z-10 border-4 border-white"
                        {{ !$canSpin ? 'disabled' : '' }}>
                    <span id="spinBtnText">QUAY</span>
                </button>
                
                <!-- Arrow Pointer -->
                <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-2 z-20">
                    <div class="w-0 h-0 border-l-[20px] border-l-transparent border-r-[20px] border-r-transparent border-t-[40px] border-t-red-600"></div>
                </div>
            </div>
            
            @if(!$canSpin)
            <div class="text-center mt-6 bg-white/20 backdrop-blur-sm rounded-2xl p-6">
                <p class="text-white text-lg font-semibold">
                    ⏳ Bạn đã quay hôm nay rồi!
                </p>
                <p class="text-white/80 mt-2">
                    Quay lại vào ngày mai để nhận thêm phần thưởng nhé! 🎁
                </p>
            </div>
            @endif
            
            <!-- Exchange Points Section -->
            <div class="mt-8 bg-white/10 backdrop-blur-md rounded-3xl p-6">
                <div class="text-center">
                    <h3 class="text-2xl font-bold text-white mb-4">⭐ Đổi điểm lấy lượt quay</h3>
                    <div class="bg-white/20 rounded-2xl p-6 mb-4">
                        <div class="flex items-center justify-center gap-4 mb-4">
                            <div class="text-center">
                                <div class="text-4xl mb-2">⭐</div>
                                <div class="text-white font-bold text-2xl">{{ auth()->user()->points ?? 0 }}</div>
                                <div class="text-white/70 text-sm">Điểm hiện có</div>
                            </div>
                            <div class="text-white text-3xl">→</div>
                            <div class="text-center">
                                <div class="text-4xl mb-2">🎰</div>
                                <div class="text-white font-bold text-2xl" id="bonusSpinsDisplay">{{ $bonusSpins }}</div>
                                <div class="text-white/70 text-sm">Lượt quay bonus</div>
                            </div>
                        </div>
                        <div class="bg-gradient-to-r from-yellow-400 to-orange-500 rounded-xl p-4 mb-4">
                            <p class="text-white font-bold text-lg">20 điểm = 1 lượt quay</p>
                        </div>
                        <button id="exchangeBtn" onclick="exchangePoints()" 
                                class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-4 px-8 rounded-xl transition-all transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100">
                            🎁 Đổi 20 điểm lấy 1 lượt quay
                        </button>
                        <p class="text-white/60 text-xs mt-2">
                            Lượt quay từ đổi điểm không có thời hạn sử dụng
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Prize Info -->
        <div class="mt-12 bg-white/10 backdrop-blur-md rounded-3xl p-8">
            <h3 class="text-2xl font-bold text-white mb-6 text-center">🎁 Phần thưởng</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white/20 rounded-xl p-4 text-center">
                    <div class="text-3xl mb-2">💎</div>
                    <div class="text-white font-semibold">Voucher 500K</div>
                    <div class="text-white/70 text-sm">Hiếm (2%)</div>
                </div>
                <div class="bg-white/20 rounded-xl p-4 text-center">
                    <div class="text-3xl mb-2">💰</div>
                    <div class="text-white font-semibold">Voucher 200K</div>
                    <div class="text-white/70 text-sm">Khá hiếm (5%)</div>
                </div>
                <div class="bg-white/20 rounded-xl p-4 text-center">
                    <div class="text-3xl mb-2">🎫</div>
                    <div class="text-white font-semibold">Voucher 100K</div>
                    <div class="text-white/70 text-sm">Phổ biến (10%)</div>
                </div>
                <div class="bg-white/20 rounded-xl p-4 text-center">
                    <div class="text-3xl mb-2">🎁</div>
                    <div class="text-white font-semibold">Voucher 50K</div>
                    <div class="text-white/70 text-sm">Rất phổ biến (25%)</div>
                </div>
                <div class="bg-white/20 rounded-xl p-4 text-center">
                    <div class="text-3xl mb-2">💸</div>
                    <div class="text-white font-semibold">Giảm 20%</div>
                    <div class="text-white/70 text-sm">Tốt (8%)</div>
                </div>
                <div class="bg-white/20 rounded-xl p-4 text-center">
                    <div class="text-3xl mb-2">🏷️</div>
                    <div class="text-white font-semibold">Giảm 10%</div>
                    <div class="text-white/70 text-sm">Khá tốt (15%)</div>
                </div>
                <div class="bg-white/20 rounded-xl p-4 text-center">
                    <div class="text-3xl mb-2">🚚</div>
                    <div class="text-white font-semibold">Miễn phí ship</div>
                    <div class="text-white/70 text-sm">Hữu ích (15%)</div>
                </div>
                <div class="bg-white/20 rounded-xl p-4 text-center">
                    <div class="text-3xl mb-2">😊</div>
                    <div class="text-white font-semibold">Chúc may mắn</div>
                    <div class="text-white/70 text-sm">Chỉ 20%</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Result Modal -->
<div id="resultModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white rounded-3xl p-8 max-w-md mx-4 transform scale-0 transition-transform duration-300" id="modalContent">
        <div class="text-center">
            <div id="resultIcon" class="text-8xl mb-4">🎉</div>
            <h3 id="resultTitle" class="text-3xl font-bold text-gray-900 mb-4">Chúc mừng!</h3>
            <p id="resultMessage" class="text-xl text-gray-700 mb-6"></p>
            <div id="voucherCodeContainer" class="hidden bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl p-6 mb-6">
                <p class="text-white text-sm mb-2">Mã voucher của bạn:</p>
                <div class="bg-white rounded-xl p-4 flex items-center justify-between">
                    <code id="voucherCode" class="text-2xl font-bold text-purple-600"></code>
                    <button onclick="copyVoucher()" class="ml-4 bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg transition-colors">
                        📋 Copy
                    </button>
                </div>
                <p class="text-white/80 text-xs mt-2">Có hiệu lực trong 30 ngày</p>
            </div>
            <button onclick="closeModal()" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-4 rounded-xl transition-all">
                Đóng
            </button>
        </div>
    </div>
</div>

<style>
#spinBtn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

#spinBtn:disabled:hover {
    transform: translate(-50%, -50%) scale(1);
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.spinning {
    animation: spin 0.1s linear infinite;
}
</style>

<script>
const prizes = [
    { name: 'Voucher 500K', color: '#FF6B6B' },
    { name: 'Voucher 200K', color: '#4ECDC4' },
    { name: 'Voucher 100K', color: '#45B7D1' },
    { name: 'Voucher 50K', color: '#FFA07A' },
    { name: 'Giảm 20%', color: '#98D8C8' },
    { name: 'Giảm 10%', color: '#F7DC6F' },
    { name: 'Miễn phí ship', color: '#BB8FCE' },
    { name: 'Chúc may mắn lần sau', color: '#95A5A6' },
];

const canvas = document.getElementById('wheelCanvas');
const ctx = canvas.getContext('2d');
const centerX = canvas.width / 2;
const centerY = canvas.height / 2;
const radius = 240;

let currentRotation = 0;
let isSpinning = false;

function drawWheel() {
    const sliceAngle = (2 * Math.PI) / prizes.length;
    
    prizes.forEach((prize, index) => {
        const startAngle = currentRotation + index * sliceAngle;
        const endAngle = startAngle + sliceAngle;
        
        // Draw slice
        ctx.beginPath();
        ctx.moveTo(centerX, centerY);
        ctx.arc(centerX, centerY, radius, startAngle, endAngle);
        ctx.closePath();
        ctx.fillStyle = prize.color;
        ctx.fill();
        ctx.strokeStyle = '#fff';
        ctx.lineWidth = 3;
        ctx.stroke();
        
        // Draw text
        ctx.save();
        ctx.translate(centerX, centerY);
        ctx.rotate(startAngle + sliceAngle / 2);
        ctx.textAlign = 'center';
        ctx.fillStyle = '#fff';
        ctx.font = 'bold 16px Inter';
        ctx.shadowColor = 'rgba(0,0,0,0.5)';
        ctx.shadowBlur = 4;
        ctx.fillText(prize.name, radius * 0.65, 5);
        ctx.restore();
    });
}

drawWheel();

document.getElementById('spinBtn').addEventListener('click', function() {
    if (isSpinning || !{{ $canSpin ? 'true' : 'false' }}) return;
    
    isSpinning = true;
    this.disabled = true;
    document.getElementById('spinBtnText').textContent = '...';
    
    fetch('{{ route("lucky-wheel.spin") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success) {
            showToast(data.message, 'error');
            isSpinning = false;
            this.disabled = false;
            document.getElementById('spinBtnText').textContent = 'QUAY';
            return;
        }
        
        const prizeIndex = data.prize.index;
        const sliceAngle = (2 * Math.PI) / prizes.length;
        
        // The arrow points down from the top, which is at angle -PI/2 (or 3*PI/2)
        // Prize 0 starts at angle 0 (right side, 3 o'clock position)
        // Each prize occupies sliceAngle radians
        // The center of prize at index i is at: i * sliceAngle + sliceAngle/2
        
        // We want to rotate the wheel so the prize center aligns with -PI/2
        // Current prize center position: prizeIndex * sliceAngle + sliceAngle/2
        // We want it to be at: -PI/2
        // So we need to rotate by: -PI/2 - (prizeIndex * sliceAngle + sliceAngle/2)
        
        const prizeCenterAngle = prizeIndex * sliceAngle + sliceAngle / 2;
        const targetPosition = -Math.PI / 2; // Top position where arrow points
        const spins = 5; // Number of full rotations for effect
        
        // Calculate rotation needed: we want prizeCenterAngle to end up at targetPosition
        // finalRotation = targetPosition - prizeCenterAngle + (spins * 2 * PI)
        const finalRotation = targetPosition - prizeCenterAngle + (spins * 2 * Math.PI);
        
        console.log('Prize:', data.prize.name, 'Index:', prizeIndex);
        console.log('Prize center angle:', prizeCenterAngle, 'radians =', (prizeCenterAngle * 180 / Math.PI), 'degrees');
        console.log('Target position:', targetPosition, 'radians =', (targetPosition * 180 / Math.PI), 'degrees');
        console.log('Final rotation:', finalRotation, 'radians =', (finalRotation * 180 / Math.PI), 'degrees');


        
        animateSpin(finalRotation, () => {
            setTimeout(() => {
                showResult(data);
                isSpinning = false;
            }, 500);
        });
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra, vui lòng thử lại!', 'error');
        isSpinning = false;
        this.disabled = false;
        document.getElementById('spinBtnText').textContent = 'QUAY';
    });
});

function animateSpin(targetRotation, callback) {
    const duration = 4000; // 4 seconds
    const startTime = Date.now();
    const startRotation = currentRotation;
    
    function animate() {
        const elapsed = Date.now() - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Easing function (ease-out)
        const easeOut = 1 - Math.pow(1 - progress, 3);
        
        currentRotation = startRotation + (targetRotation * easeOut);
        
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        drawWheel();
        
        if (progress < 1) {
            requestAnimationFrame(animate);
        } else {
            currentRotation = currentRotation % (2 * Math.PI);
            callback();
        }
    }
    
    animate();
}

function showResult(data) {
    const modal = document.getElementById('resultModal');
    const modalContent = document.getElementById('modalContent');
    const resultIcon = document.getElementById('resultIcon');
    const resultTitle = document.getElementById('resultTitle');
    const resultMessage = document.getElementById('resultMessage');
    const voucherContainer = document.getElementById('voucherCodeContainer');
    const voucherCode = document.getElementById('voucherCode');
    
    if (data.voucherCode) {
        resultIcon.textContent = '🎉';
        resultTitle.textContent = 'Chúc mừng!';
        resultMessage.textContent = data.message;
        voucherCode.textContent = data.voucherCode;
        voucherContainer.classList.remove('hidden');
    } else {
        resultIcon.textContent = '😊';
        resultTitle.textContent = 'Chúc bạn may mắn lần sau!';
        resultMessage.textContent = 'Đừng buồn, quay lại vào ngày mai nhé!';
        voucherContainer.classList.add('hidden');
    }
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => {
        modalContent.style.transform = 'scale(1)';
    }, 10);
}

function closeModal() {
    const modal = document.getElementById('resultModal');
    const modalContent = document.getElementById('modalContent');
    modalContent.style.transform = 'scale(0)';
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        location.reload();
    }, 300);
}

function copyVoucher() {
    const code = document.getElementById('voucherCode').textContent;
    navigator.clipboard.writeText(code).then(() => {
        showToast('Đã copy mã voucher!', 'success');
    });
}

function exchangePoints() {
    const btn = document.getElementById('exchangeBtn');
    btn.disabled = true;
    btn.textContent = 'Đang xử lý...';
    
    fetch('{{ route("lucky-wheel.exchange") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            
            // Update UI
            document.querySelector('.text-white.font-bold.text-2xl').textContent = data.newPoints;
            document.getElementById('bonusSpinsDisplay').textContent = data.newSpins;
            
            // Reload page after 1.5 seconds to update spin button
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showToast(data.message, 'error');
            btn.disabled = false;
            btn.textContent = '🎁 Đổi 20 điểm lấy 1 lượt quay';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra!', 'error');
        btn.disabled = false;
        btn.textContent = '🎁 Đổi 20 điểm lấy 1 lượt quay';
    });
}
</script>
@endsection
