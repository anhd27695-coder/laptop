{{-- Back to Top Button --}}
<button id="backToTop" class="back-to-top-btn" aria-label="Back to top">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
    </svg>
</button>

<style>
.back-to-top-btn {
    position: fixed;
    bottom: 100px; /* Đặt cao hơn để tránh chatbot button (chatbot ở bottom: 24px ~ 6*4px) */
    right: 30px;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px);
    transition: all 0.3s ease;
    z-index: 40; /* Thấp hơn chatbot (z-50) để chatbot luôn ở trên */
}

.back-to-top-btn.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.back-to-top-btn:hover {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6);
    transform: translateY(-3px);
}

.back-to-top-btn:active {
    transform: translateY(-1px);
}

/* Pulse animation when first appears */
.back-to-top-btn.show {
    animation: pulseIn 0.5s ease-out;
}

@keyframes pulseIn {
    0% {
        transform: scale(0.8) translateY(20px);
        opacity: 0;
    }
    50% {
        transform: scale(1.1) translateY(0);
    }
    100% {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
}

/* Mobile responsive */
@media (max-width: 768px) {
    .back-to-top-btn {
        bottom: 85px; /* Điều chỉnh cho mobile */
        right: 20px;
        width: 45px;
        height: 45px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const backToTopBtn = document.getElementById('backToTop');
    var ticking = false;

    function updateBackToTop() {
        if (window.pageYOffset > 300) {
            backToTopBtn.classList.add('show');
        } else {
            backToTopBtn.classList.remove('show');
        }
        ticking = false;
    }

    window.addEventListener('scroll', function() {
        lastScroll = window.pageYOffset;
        if (!ticking) {
            requestAnimationFrame(updateBackToTop);
            ticking = true;
        }
    }, { passive: true });

    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
</script>
