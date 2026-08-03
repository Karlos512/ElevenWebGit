{{-- scripts --}}

<script type="text/javascript" src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/jquery.js') }}"></script>

<script type="application/javascript">
$(document).ready(function() {

    $('.vermas').on('click', function() {
        $('#modalPromociones').modal('show');
    });

});
</script>

<script>
    window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');

        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
    const textToType = "WHEN EVERYTHING ALIGNS, IDEAS IGNITE.";
    const targetElement = document.getElementById('typing-text');
    const cursor = document.querySelector('.typing-cursor');
    let hasAnimated = false;

    function startTyping() {
        let index = 0;
        targetElement.textContent = '';

        const interval = setInterval(() => {
            if (index < textToType.length) {
                targetElement.textContent += textToType.charAt(index);
                index++;
            } else {
                clearInterval(interval);
                // Opcional: Ocultar o dejar fijo el cursor al terminar
                setTimeout(() => {
                    if (cursor) cursor.style.display = 'none';
                }, 2000);
            }
        }, 50);
    }

    const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !hasAnimated) {
                    hasAnimated = true;
                    startTyping();
                }
            });
        }, { threshold: 0.5 });

        if (targetElement) {
            observer.observe(targetElement);
        }
    });
</script>


{{-- CARRUCEL --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.blog-card-item');
    const counter = document.getElementById('current-slide');
    const progressBar = document.getElementById('progress-bar');

    let currentIndex = 0;
    const duration = 4000; // 4 segundos por imagen
    let interval;
    let progressInterval;
    let progress = 0;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });
        if (counter) {
            counter.textContent = String(index + 1).padStart(2, '0');
        }
    }

    function startProgress() {
        progress = 0;
        clearInterval(progressInterval);
        progressInterval = setInterval(() => {
            progress += (100 / (duration / 50));
            if (progressBar) progressBar.style.width = `${Math.min(progress, 100)}%`;
        }, 50);
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % slides.length;
        showSlide(currentIndex);
        startProgress();
    }

    // Iniciar
    showSlide(currentIndex);
    startProgress();
    interval = setInterval(nextSlide, duration);
});
</script>

<script type="text/javascript" src="{{ asset('js/owl.carousel.min.js') }}" ></script>
<script type="text/javascript" src="{{ asset('js/jquery-ui.min.js') }}" ></script>

@yield('scripts')
