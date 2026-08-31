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
    document.addEventListener("DOMContentLoaded", () => {
    const slides = document.querySelectorAll(".blog-slide-item");
    const currentSlideEl = document.getElementById("current-slide");
    const progressFill = document.getElementById("blog-progress-fill");
    let currentIndex = 0;

    function goToSlide(index) {
        slides.forEach(slide => slide.classList.remove("active"));
        slides[index].classList.add("active");

        currentSlideEl.textContent = String(index + 1).padStart(2, '0');

        const progressPercent = ((index + 1) / slides.length) * 100;
        progressFill.style.width = `${progressPercent}%`;
    }

    setInterval(() => {
        currentIndex = (currentIndex + 1) % slides.length;
        goToSlide(currentIndex);
    }, 4000);
});
</script>

<script type="text/javascript" src="{{ asset('js/owl.carousel.min.js') }}" ></script>
<script type="text/javascript" src="{{ asset('js/jquery-ui.min.js') }}" ></script>

@yield('scripts')
