@php
    $footerEmail = $siteSettings->contactEmail();
    $footerWhatsApp = $siteSettings->whatsappNumber();
    $footerAddress = $siteSettings->contactAddress();
@endphp

<footer class="luxury-footer" data-reveal="up">
    <div class="luxury-footer-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
            <path class="luxury-footer-wave-fill" d="M0 0h1440v66c-112-54-194-65-315-45-148 24-235 71-384 69-127-2-194-41-340-43C225 45 130 29 0 79V0Z"/>
            <path class="luxury-footer-wave-line" d="M0 79c130-50 225-34 401-33 146 2 213 41 340 43 149 2 236-45 384-69 121-20 203-9 315 45"/>
        </svg>
        <img class="luxury-footer-wave-ornament" src="{{ asset('images/motif-aceh.svg') }}" alt="" aria-hidden="true">
    </div>
    <img class="luxury-footer-ornament luxury-footer-ornament-left" src="{{ asset('images/motif-aceh.svg') }}" alt="" aria-hidden="true">
    <img class="luxury-footer-ornament luxury-footer-ornament-right" src="{{ asset('images/motif-aceh.svg') }}" alt="" aria-hidden="true">

    <div class="luxury-footer-inner">
        <div class="luxury-footer-grid" data-reveal-stagger>
            <section class="luxury-footer-brand">
                <a href="{{ route('home') }}" class="luxury-footer-logo" aria-label="Kriya Aceh, beranda">
                    <img src="{{ asset('images/logo.svg') }}" alt="" aria-hidden="true">
                    <span>Kriya Aceh<span class="luxury-footer-logo-dot">.</span></span>
                </a>
                <p class="luxury-footer-description">{{ __('ui.footer_description') }}</p>
                <div class="luxury-footer-socials" aria-label="{{ __('ui.social_media') }}">
                    <span class="luxury-footer-social" role="img" aria-label="Instagram, {{ __('ui.social_link_unavailable') }}" title="{{ __('ui.social_account_unavailable', ['network' => 'Instagram']) }}">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle class="luxury-footer-social-dot" cx="17.6" cy="6.8" r="1"/></svg>
                    </span>
                    <span class="luxury-footer-social" role="img" aria-label="Facebook, {{ __('ui.social_link_unavailable') }}" title="{{ __('ui.social_account_unavailable', ['network' => 'Facebook']) }}">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14.2 20v-7.3h2.5l.4-3h-2.9V7.8c0-.9.3-1.5 1.5-1.5h1.6V3.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v1.9H8v3h2.6V20h3.6Z"/></svg>
                    </span>
                    <span class="luxury-footer-social" role="img" aria-label="YouTube, {{ __('ui.social_link_unavailable') }}" title="{{ __('ui.social_account_unavailable', ['network' => 'YouTube']) }}">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 7.3a2.5 2.5 0 0 0-1.8-1.8C17.6 5 12 5 12 5s-5.6 0-7.2.5A2.5 2.5 0 0 0 3 7.3 26 26 0 0 0 2.5 12c0 1.6.1 3.2.5 4.7a2.5 2.5 0 0 0 1.8 1.8C6.4 19 12 19 12 19s5.6 0 7.2-.5a2.5 2.5 0 0 0 1.8-1.8c.4-1.5.5-3.1.5-4.7s-.1-3.2-.5-4.7Z"/><path d="m10 15 5-3-5-3v6Z"/></svg>
                    </span>
                    <span class="luxury-footer-social" role="img" aria-label="TikTok, {{ __('ui.social_link_unavailable') }}" title="{{ __('ui.social_account_unavailable', ['network' => 'TikTok']) }}">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14 4v10.2a4.2 4.2 0 1 1-3.5-4.1"/><path d="M14 4c.5 2.8 2.3 4.6 5 5"/></svg>
                    </span>
                </div>
                <p class="luxury-footer-social-note">{{ __('ui.social_coming_soon') }}</p>
            </section>

            <nav class="luxury-footer-column" aria-label="{{ __('ui.footer_navigation') }}">
                <h2>{{ __('ui.navigation') }}</h2>
                <ul>
                    <li><a href="{{ route('home') }}">{{ __('ui.home') }}</a></li>
                    <li><a href="{{ route('products.index') }}">{{ __('ui.collections') }}</a></li>
                    <li><a href="{{ route('pages.about') }}#latar-belakang">{{ __('ui.our_story') }}</a></li>
                    <li><a href="{{ route('stories.index') }}">{{ __('ui.blog_artisan_stories') }}</a></li>
                    <li><a href="{{ route('pages.about') }}">{{ __('ui.about_us') }}</a></li>
                    <li><a href="{{ route('pages.contact') }}">{{ __('ui.contact_us') }}</a></li>
                </ul>
            </nav>

            <nav class="luxury-footer-column" aria-label="Informasi dan bantuan">
                <h2>{{ __('ui.information') }}</h2>
                <ul>
                    <li><a href="{{ route('pages.policies') }}#syarat">{{ __('ui.terms_conditions') }}</a></li>
                    <li><a href="{{ route('pages.policies') }}#privasi">{{ __('ui.privacy_policy') }}</a></li>
                    <li><a href="{{ route('pages.how-to-shop') }}">{{ __('ui.help') }}</a></li>
                    <li><a href="{{ route('pages.faq') }}">{{ __('ui.faq') }}</a></li>
                </ul>
            </nav>

            <section class="luxury-footer-column luxury-footer-contact">
                <h2>{{ __('ui.contact_admin') }}</h2>
                <ul>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        <span>{{ $footerAddress ?: __('ui.address_not_available') }}</span>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
                        @if(is_string($footerEmail) && $footerEmail !== '')
                            <a href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a>
                        @else
                            <span>{{ __('ui.email_not_configured') }}</span>
                        @endif
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6.6 3.5h2.7l1.3 4.1-1.8 1.7a15.4 15.4 0 0 0 5.9 5.9l1.7-1.8 4.1 1.3v2.7a2 2 0 0 1-2.2 2A16.9 16.9 0 0 1 4.6 5.7a2 2 0 0 1 2-2.2Z"/></svg>
                        @if(is_string($footerWhatsApp) && $footerWhatsApp !== '')
                            <a target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::link($footerWhatsApp, __('ui.whatsapp_greeting')) }}">{{ __('ui.whatsapp_admin') }} · +{{ \App\Support\WhatsApp::normalize($footerWhatsApp) }}</a>
                        @else
                            <span>{{ __('ui.phone_not_configured') }}</span>
                        @endif
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        <span>{{ __('ui.opening_hours') }}</span>
                    </li>
                </ul>
            </section>
        </div>

        <div class="luxury-footer-copyright">
            <span class="luxury-footer-copyright-ornament" aria-hidden="true">✥</span>
            <p>© {{ date('Y') }} Kriya Aceh. {{ __('ui.copyright_made_aceh') }}</p>
            <span class="luxury-footer-copyright-ornament" aria-hidden="true">✥</span>
        </div>
    </div>
    <div class="luxury-footer-pattern" aria-hidden="true"></div>
</footer>
