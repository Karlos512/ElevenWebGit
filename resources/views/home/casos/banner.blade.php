<div class="case-hero-image-wrapper mb-4 mb-md-5 px-3 px-md-4 pt-4 pt-md-0">
    <div class="position-relative overflow-hidden rounded-1 rounded-md-1 bg-dark">

        <img src="{{ $img }}" alt="{{ $client }} Caso de Éxito" class="case-hero-img w-100 d-block" style="object-fit: cover;">

        <div class="position-absolute top-0 start-0 w-100 h-100 d-none d-md-block"
             style="background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.2) 60%, rgba(0,0,0,0) 100%);"></div>

        <div class="position-absolute start-0 bottom-0 w-100 p-4 p-md-5 d-none d-md-block" style="z-index: 2;">
            <div style="max-width: 650px;">
                <div class="mb-3">
                    <span class="font-mono text-dark bg-white px-3 py-2 rounded-pill d-inline-block fw-semibold" style="font-size: 0.85rem;">
                        {{ $tag }}
                    </span>
                </div>
                <h1 class="text-uppercase fw-black mb-0 text-white" style="font-size: clamp(3.5rem, 6vw, 5.5rem); line-height: .88;">
                    {{ $client }}
                </h1>
                <h3 class="fw-bold mb-2 text-white" style="font-size: clamp(1.2rem, 2vw, 1.8rem);">
                    {{ $title }}
                </h3>
                <div class="font-mono text-white px-3 py-2 rounded-pill d-inline-block mb-3" style="background:#FF4A00; font-size: 0.85rem;">
                    {{ $category }}
                </div>
            </div>
        </div>

        <!-- Movil -->
        <div class="d-block d-md-none p-3 bg-dark text-white">
            <div class="mb-2">
                <span class="font-mono text-dark bg-white px-2.5 py-1 rounded-pill d-inline-block fw-semibold" style="font-size: 0.65rem;">
                    {{ $tag }}
                </span>
            </div>
            <h1 class="text-uppercase fw-black mb-0 text-white" style="font-size: 2rem; line-height: .9;">
                @yield('client_content_movil')
                {{ $client }}
            </h1>
            <h3 class="fw-bold mb-2 text-white" style="font-size: 0.9rem;">
                {{ $title }}
            </h3>
            <div class="font-mono text-white p-2 rounded-3" style="background:#FF4A00; font-size: 0.65rem; line-height: 1.3;">
                {{ $category }}
            </div>
        </div>

    </div>
</div>
