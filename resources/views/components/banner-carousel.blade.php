{{-- Banner Carousel Component --}}
<section class="banner-carousel-section">
    <div class="banner-carousel-container">
        <div class="banner-carousel" id="bannerCarousel">
            {{-- Slide 1 --}}
            <div class="banner-slide active">
                <img src="{{ asset('images/banners/banner1.jpg') }}" alt="Banner 1" class="banner-image">
            </div>

            {{-- Slide 2 --}}
            <div class="banner-slide">
                <img src="{{ asset('images/banners/banner2.jpg') }}" alt="Banner 2" class="banner-image">
            </div>

            {{-- Slide 3 --}}
            <div class="banner-slide">
                <img src="{{ asset('images/banners/banner3.jpg') }}" alt="Banner 3" class="banner-image">
            </div>
        </div>



        {{-- Dots Indicator --}}
        <div class="banner-dots">
            <span class="banner-dot active" onclick="bannerCarousel.goToSlide(0)"></span>
            <span class="banner-dot" onclick="bannerCarousel.goToSlide(1)"></span>
            <span class="banner-dot" onclick="bannerCarousel.goToSlide(2)"></span>
        </div>
    </div>
</section>

<style>
.banner-carousel-section {
    width: 100%;
    margin: 0;
    padding: 0;
}

.banner-carousel-container {
    position: relative;
    width: 100%;
    margin: 0;
    overflow: hidden;
}

.banner-carousel {
    position: relative;
    width: 100%;
    height: 600px;
    background-color: #1e293b;
}

@media (max-width: 768px) {
    .banner-carousel {
        height: 350px;
    }
}

@media (max-width: 480px) {
    .banner-carousel {
        height: 250px;
    }
}

.banner-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.8s ease-in-out;
    pointer-events: none;
}

.banner-slide.active {
    opacity: 1;
    pointer-events: auto;
}

.banner-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

.banner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(0, 0, 0, 0.5), transparent);
    display: flex;
    align-items: center;
    padding: 0 5%;
}

.banner-content {
    max-width: 600px;
    color: white;
    animation: slideInLeft 0.8s ease-out;
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.banner-title {
    font-size: 3rem;
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    background: linear-gradient(135deg, #fff, #60a5fa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

@media (max-width: 768px) {
    .banner-title {
        font-size: 2rem;
    }
}

@media (max-width: 480px) {
    .banner-title {
        font-size: 1.5rem;
    }
}

.banner-subtitle {
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 1rem;
    color: #fbbf24;
    text-transform: uppercase;
}

@media (max-width: 768px) {
    .banner-subtitle {
        font-size: 1.5rem;
    }
}

@media (max-width: 480px) {
    .banner-subtitle {
        font-size: 1.2rem;
    }
}

.banner-description {
    font-size: 1.1rem;
    margin-bottom: 1.5rem;
    opacity: 0.95;
}

@media (max-width: 768px) {
    .banner-description {
        font-size: 0.95rem;
    }
}

@media (max-width: 480px) {
    .banner-description {
        font-size: 0.85rem;
        margin-bottom: 1rem;
    }
}

.banner-btn {
    display: inline-block;
    padding: 14px 32px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
}

.banner-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.6);
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
}

@media (max-width: 480px) {
    .banner-btn {
        padding: 10px 24px;
        font-size: 0.95rem;
    }
}



/* Dots Indicator */
.banner-dots {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 12px;
    z-index: 10;
}

.banner-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.banner-dot:hover {
    background: rgba(255, 255, 255, 0.8);
    transform: scale(1.2);
}

.banner-dot.active {
    background: white;
    width: 32px;
    border-radius: 6px;
    border-color: white;
}

@media (max-width: 480px) {
    .banner-dots {
        bottom: 15px;
        gap: 8px;
    }
    
    .banner-dot {
        width: 8px;
        height: 8px;
    }
    
    .banner-dot.active {
        width: 24px;
    }
}
</style>

<script>
const bannerCarousel = {
    currentSlide: 0,
    slides: null,
    dots: null,
    autoPlayInterval: null,
    autoPlayDelay: 5000, // 5 seconds

    init() {
        this.slides = document.querySelectorAll('.banner-slide');
        this.dots = document.querySelectorAll('.banner-dot');
        this.startAutoPlay();
        
        // Pause on hover
        const carousel = document.getElementById('bannerCarousel');
        carousel.addEventListener('mouseenter', () => this.stopAutoPlay());
        carousel.addEventListener('mouseleave', () => this.startAutoPlay());
    },

    goToSlide(index) {
        // Remove active class from current slide and dot
        this.slides[this.currentSlide].classList.remove('active');
        this.dots[this.currentSlide].classList.remove('active');

        // Update current slide
        this.currentSlide = index;

        // Add active class to new slide and dot
        this.slides[this.currentSlide].classList.add('active');
        this.dots[this.currentSlide].classList.add('active');

        // Reset auto-play timer
        this.resetAutoPlay();
    },

    next() {
        const nextSlide = (this.currentSlide + 1) % this.slides.length;
        this.goToSlide(nextSlide);
    },

    prev() {
        const prevSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
        this.goToSlide(prevSlide);
    },

    startAutoPlay() {
        this.autoPlayInterval = setInterval(() => {
            this.next();
        }, this.autoPlayDelay);
    },

    stopAutoPlay() {
        if (this.autoPlayInterval) {
            clearInterval(this.autoPlayInterval);
            this.autoPlayInterval = null;
        }
    },

    resetAutoPlay() {
        this.stopAutoPlay();
        this.startAutoPlay();
    }
};

// Initialize carousel when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    bannerCarousel.init();
});
</script>
