@php($adminNumber = $siteSettings->whatsappNumber())
@if($adminNumber)
    <a href="{{ \App\Support\WhatsApp::link($adminNumber, 'Halo Kriya Aceh, saya ingin bertanya...') }}" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp admin Kriya Aceh" class="whatsapp-floating-action fixed bottom-5 right-5 z-40 inline-flex items-center gap-2 rounded-full bg-[#1f9d55] px-4 py-3 font-semibold text-white shadow-lg transition hover:bg-[#168344]">
        <svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor"><path d="M12.04 2a9.87 9.87 0 0 0-8.5 14.88L2 22l5.28-1.38A10 10 0 1 0 12.04 2Zm0 18.18a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.13.82.83-3.05-.2-.31a8.2 8.2 0 1 1 6.98 3.86Zm4.5-6.15c-.25-.12-1.48-.73-1.71-.81-.23-.08-.4-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-.1-.74-.66-1.24-1.48-1.39-1.73-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.13-.15.17-.25.25-.42.08-.16.04-.31-.02-.43-.06-.12-.56-1.35-.77-1.85-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.87.85-.87 2.08s.89 2.41 1.01 2.58c.12.16 1.75 2.67 4.25 3.74.59.25 1.05.4 1.41.51.59.19 1.12.16 1.54.1.47-.07 1.48-.61 1.69-1.2.21-.6.21-1.1.15-1.21-.06-.11-.23-.18-.48-.3Z"/></svg>
        <span class="hidden sm:inline">Tanya via WhatsApp</span>
    </a>
@endif
