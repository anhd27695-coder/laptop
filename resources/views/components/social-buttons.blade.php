{{-- Social Contact Buttons - Left Side --}}
<div class="fixed left-6 bottom-24 z-40 flex flex-col gap-3" id="social-buttons">
    {{-- Zalo Button --}}
    <a href="https://zalo.me/0325840330" 
       target="_blank"
       rel="noopener noreferrer"
       class="social-btn group"
       title="Chat qua Zalo">
        <div class="relative">
            <img src="{{ asset('images/Icon_of_Zalo.svg.webp') }}" 
                 alt="Zalo" 
                 class="w-14 h-14 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 group-hover:scale-110">
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white animate-pulse"></div>
        </div>
        {{-- Tooltip --}}
        <div class="absolute left-full ml-3 px-4 py-2 bg-gray-900 text-white text-sm rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 whitespace-nowrap">
            Chat qua Zalo
            <div class="absolute right-full top-1/2 -translate-y-1/2 border-8 border-transparent border-r-gray-900"></div>
        </div>
    </a>

    {{-- Facebook Button --}}
    <a href="https://www.facebook.com/share/16tZ4U11vR/" 
       target="_blank"
       rel="noopener noreferrer"
       class="social-btn group"
       title="Nhắn tin Facebook">
        <div class="relative">
            <img src="{{ asset('images/2021_Facebook_icon.svg (1).png') }}" 
                 alt="Facebook" 
                 class="w-14 h-14 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 group-hover:scale-110">
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-blue-500 rounded-full border-2 border-white animate-pulse"></div>
        </div>
        {{-- Tooltip --}}
        <div class="absolute left-full ml-3 px-4 py-2 bg-gray-900 text-white text-sm rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 whitespace-nowrap">
            Nhắn tin Facebook
            <div class="absolute right-full top-1/2 -translate-y-1/2 border-8 border-transparent border-r-gray-900"></div>
        </div>
    </a>
</div>

<style>
    .social-btn {
        position: relative;
        display: block;
        transition: transform 0.3s ease;
    }
    
    .social-btn:hover {
        transform: translateX(-5px);
    }
    
    /* Animation for entrance */
    @keyframes slideInLeft {
        from {
            transform: translateX(-100px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    #social-buttons {
        animation: slideInLeft 0.5s ease-out;
    }
    
    /* Responsive - Hide on small screens */
    @media (max-width: 768px) {
        #social-buttons {
            left: 1rem;
            bottom: 5rem;
        }
        
        #social-buttons img {
            width: 3rem;
            height: 3rem;
        }
        
        #social-buttons .absolute.left-full {
            display: none;
        }
    }
    
    /* Hide on very small screens */
    @media (max-width: 480px) {
        #social-buttons {
            display: none;
        }
    }
</style>

<script>
    // Add smooth scroll behavior when clicking social buttons
    document.addEventListener('DOMContentLoaded', function() {
        const socialButtons = document.querySelectorAll('.social-btn');
        
        socialButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                // Add click animation
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
        
        // Show/hide based on scroll position (throttle + passive để tránh đứng trang)
        let scrollTicking = false;
        const socialContainer = document.getElementById('social-buttons');
        function updateSocialVisibility() {
            var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            socialContainer.style.opacity = scrollTop > 200 ? '1' : '0.7';
            socialContainer.style.visibility = scrollTop > 200 ? 'visible' : 'visible';
            scrollTicking = false;
        }
        window.addEventListener('scroll', function() {
            if (!scrollTicking) {
                requestAnimationFrame(updateSocialVisibility);
                scrollTicking = true;
            }
        }, { passive: true });
    });
</script>
