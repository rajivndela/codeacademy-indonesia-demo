<x-public-page-layout
    title="Pertanyaan Umum"
    description="Jawaban tentang kursus, progres belajar, editor, sertifikat, dan paket CodeAcademy Indonesia."
>
    <div class="accordion" id="publicFaq">
        @foreach($questions as $index => [$question, $answer])
            <div class="accordion-item border-secondary mb-2" style="background:#101713">
                <h2 class="accordion-header">
                    <button class="accordion-button {{ $index ? 'collapsed' : '' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#public-faq-{{ $index }}"
                            aria-expanded="{{ $index ? 'false' : 'true' }}" aria-controls="public-faq-{{ $index }}">
                        {{ $question }}
                    </button>
                </h2>
                <div id="public-faq-{{ $index }}" class="accordion-collapse collapse {{ $index ? '' : 'show' }}"
                     data-bs-parent="#publicFaq">
                    <div class="accordion-body text-secondary">{{ $answer }}</div>
                </div>
            </div>
        @endforeach
    </div>
</x-public-page-layout>
