<x-public-page-layout
    title="Kontak"
    description="Hubungi CodeAcademy Indonesia melalui WhatsApp atau kanal sosial resmi."
>
    <div class="row g-3 justify-content-center">
        <div class="col-md-4">
            <article class="feature-card h-100 p-4 text-center">
                <span class="feature-icon"><i class="bi bi-whatsapp"></i></span>
                <h2 class="h5 text-light mt-3">WhatsApp</h2>
                <p class="text-secondary">Hubungi kami melalui WhatsApp.</p>
                <a class="btn btn-outline-success" href="{{ $contact['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">
                    Chat via WhatsApp: {{ $contact['phone'] }}
                </a>
            </article>
        </div>
        <div class="col-md-4">
            <article class="feature-card h-100 p-4 text-center">
                <span class="feature-icon"><i class="bi bi-instagram"></i></span>
                <h2 class="h5 text-light mt-3">Instagram</h2>
                <p class="text-secondary">Kunjungi akun Instagram CodeAcademy Indonesia.</p>
                <a class="btn btn-outline-success" href="{{ $contact['instagram'] }}" target="_blank" rel="noopener noreferrer">Buka Instagram</a>
            </article>
        </div>
        <div class="col-md-4">
            <article class="feature-card h-100 p-4 text-center">
                <span class="feature-icon"><i class="bi bi-facebook"></i></span>
                <h2 class="h5 text-light mt-3">Facebook</h2>
                <p class="text-secondary">Kunjungi halaman Facebook kami.</p>
                <a class="btn btn-outline-success" href="{{ $contact['facebook'] }}" target="_blank" rel="noopener noreferrer">Buka Facebook</a>
            </article>
        </div>
    </div>
</x-public-page-layout>
