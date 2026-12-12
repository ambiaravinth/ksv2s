@php($contactEmail = $socialLinks->get('email')?->url)

@if ($siteSettings->store_mobile || $contactEmail || $siteSettings->store_address)
    <section class="footer-contact" aria-labelledby="footer-contact-heading">
        <h2 id="footer-contact-heading">Contact</h2>
        <div class="footer-contact-list">
            @if ($siteSettings->store_mobile)
                <a class="footer-contact-item" href="tel:{{ $siteSettings->store_mobile }}">
                    <i class="bi bi-telephone" aria-hidden="true"></i>
                    <span><small>Mobile</small><strong>{{ $siteSettings->store_mobile }}</strong></span>
                </a>
            @endif
            @if ($contactEmail)
                <a class="footer-contact-item" href="mailto:{{ $contactEmail }}">
                    <i class="bi bi-envelope" aria-hidden="true"></i>
                    <span><small>Email</small><strong>{{ $contactEmail }}</strong></span>
                </a>
            @endif
            @if ($siteSettings->store_address)
                <div class="footer-contact-item">
                    <i class="bi bi-geo-alt" aria-hidden="true"></i>
                    <span><small>Address</small><strong>{{ $siteSettings->store_address }}</strong></span>
                </div>
            @endif
        </div>
    </section>
@endif
