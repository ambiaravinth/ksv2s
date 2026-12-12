<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#321b12">
    <meta name="description" content="Manage your {{ $siteSettings->store_name }} profile.">
    <title>My profile | {{ $siteSettings->store_name }}</title>
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/fonts/Domine.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/profile.css') }}">
</head>
<body class="profile-page">
    <div class="announcement">
        <span><i class="bi bi-stars" aria-hidden="true"></i> {{ $siteSettings->announcement }}</span>
    </div>

    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="{{ $siteSettings->store_name }} home">
                <img src="{{ $siteSettings->logoUrl() }}" alt="">
                <span class="brand-name">{{ $siteSettings->store_name }}</span>
            </a>
            <nav class="desktop-nav" aria-label="Main navigation">
                <a class="nav-link" href="{{ route('home') }}">Home</a>
                <a class="nav-link" href="{{ route('products') }}">Products</a>
            </nav>
            @include('partials.auth-session-action')
        </div>
    </header>

    <main class="profile-main">
        <div class="profile-heading">
            <div>
                <p class="profile-eyebrow">Your account</p>
                <h1>My profile</h1>
                <p>Keep your contact and delivery details up to date.</p>
            </div>
            @if ($user->role !== \App\Models\User::ROLE_NORMAL)
                <span class="profile-role"><i class="bi bi-person-check" aria-hidden="true"></i> {{ $user->roleLabel() }}</span>
            @endif
        </div>

        @if (session('status'))
            <p class="profile-alert profile-alert-success" role="status">
                <i class="bi bi-check-circle" aria-hidden="true"></i>{{ session('status') }}
            </p>
        @endif

        @if ($errors->any())
            <p class="profile-alert profile-alert-error" role="alert">
                <i class="bi bi-exclamation-circle" aria-hidden="true"></i>Please check the highlighted fields and try again.
            </p>
        @endif

        <form class="profile-card" method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('put')

            <section class="profile-section" aria-labelledby="profile-personal-heading">
                <div class="profile-section-heading">
                    <span class="profile-section-icon"><i class="bi bi-person" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="profile-personal-heading">Personal details</h2>
                        <p>Your name is required. Gender is optional.</p>
                    </div>
                </div>

                <div class="profile-fields">
                    <div class="profile-field">
                        <label for="profile-name">Name <span aria-hidden="true">*</span></label>
                        <input id="profile-name" name="name" type="text" value="{{ old('name', $user->name) }}" maxlength="255" autocomplete="name" required>
                        @error('name')<small class="profile-field-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="profile-field">
                        <label for="profile-gender">Gender <span class="profile-optional">Optional</span></label>
                        <select id="profile-gender" name="gender">
                            <option value="">Choose if you wish</option>
                            @foreach ($genders as $value => $label)
                                <option value="{{ $value }}" @selected(old('gender', $user->gender) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('gender')<small class="profile-field-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="profile-field profile-field-wide">
                        <label for="profile-email">Email address</label>
                        <input id="profile-email" type="email" value="{{ $user->email }}" readonly>
                        <small class="profile-field-hint">Your email address is used to sign in and cannot be changed here.</small>
                    </div>
                </div>
            </section>

            <section class="profile-section" aria-labelledby="profile-contact-heading">
                <div class="profile-section-heading">
                    <span class="profile-section-icon"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="profile-contact-heading">Contact details</h2>
                        <p>Use an international format including the country code. India (+91) is prefilled.</p>
                    </div>
                </div>

                <div class="profile-fields">
                    <div class="profile-field">
                        <label for="profile-mobile">Mobile number <span aria-hidden="true">*</span></label>
                        <input id="profile-mobile" name="mobile" type="tel" value="{{ old('mobile', $user->mobile ?: '+91') }}" maxlength="16" autocomplete="tel" placeholder="+919876543210" required>
                        @error('mobile')<small class="profile-field-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="profile-field">
                        <label for="profile-alternate-mobile">Alternate mobile <span class="profile-optional">Optional</span></label>
                        <input id="profile-alternate-mobile" name="alternate_mobile" type="tel" value="{{ old('alternate_mobile', $user->alternate_mobile) }}" maxlength="16" autocomplete="tel" placeholder="+919876543210">
                        @error('alternate_mobile')<small class="profile-field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
            </section>

            <section class="profile-section" aria-labelledby="profile-address-heading">
                <div class="profile-section-heading">
                    <span class="profile-section-icon"><i class="bi bi-house" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="profile-address-heading">Address</h2>
                        <p>Address details are optional and can be cleared at any time.</p>
                    </div>
                </div>

                <div class="profile-fields">
                    <div class="profile-field profile-field-wide">
                        <label for="profile-address">Address</label>
                        <textarea id="profile-address" name="address" rows="3" maxlength="2000" autocomplete="street-address">{{ old('address', $user->address) }}</textarea>
                        @error('address')<small class="profile-field-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="profile-field">
                        <label for="profile-landmark">Nearby landmark</label>
                        <input id="profile-landmark" name="landmark" type="text" value="{{ old('landmark', $user->landmark) }}" maxlength="255" placeholder="Optional">
                        @error('landmark')<small class="profile-field-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="profile-field">
                        <label for="profile-pincode">Pincode / postal code</label>
                        <input id="profile-pincode" name="pincode" type="text" value="{{ old('pincode', $user->pincode) }}" maxlength="12" autocomplete="postal-code" placeholder="Optional">
                        @error('pincode')<small class="profile-field-error">{{ $message }}</small>@enderror
                    </div>
                </div>
            </section>

            <section class="profile-section" aria-labelledby="profile-location-heading">
                <div class="profile-section-heading">
                    <span class="profile-section-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="profile-location-heading">Location</h2>
                        <p>Optional coordinates. Your browser will ask permission only when you request your current location.</p>
                    </div>
                </div>

                <div class="profile-fields">
                    <div class="profile-field">
                        <label for="profile-latitude">Latitude</label>
                        <input id="profile-latitude" name="latitude" type="number" value="{{ old('latitude', $user->latitude) }}" min="-90" max="90" step="any" inputmode="decimal" placeholder="e.g. 13.0827000">
                        @error('latitude')<small class="profile-field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="profile-field">
                        <label for="profile-longitude">Longitude</label>
                        <input id="profile-longitude" name="longitude" type="number" value="{{ old('longitude', $user->longitude) }}" min="-180" max="180" step="any" inputmode="decimal" placeholder="e.g. 80.2707000">
                        @error('longitude')<small class="profile-field-error">{{ $message }}</small>@enderror
                    </div>
                </div>

                <div class="profile-location-actions">
                    <button class="profile-location-button" id="profile-use-location" type="button">
                        <i class="bi bi-crosshair" aria-hidden="true"></i> Use my current location
                    </button>
                    <button class="profile-location-clear" id="profile-clear-location" type="button">Clear coordinates</button>
                    <span id="profile-location-status" role="status" aria-live="polite"></span>
                </div>
            </section>

            <div class="profile-footer">
                <p>Leave optional fields blank and save to remove their saved values.</p>
                <button class="profile-save-button" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Save profile</button>
            </div>
        </form>

        @if ($user->role === \App\Models\User::ROLE_NORMAL)
            <a class="profile-back-link" href="{{ route('home') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to the website</a>
        @else
            <a class="profile-back-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to admin workspace</a>
        @endif
    </main>

    <script>
        const latitudeInput = document.getElementById('profile-latitude');
        const longitudeInput = document.getElementById('profile-longitude');
        const locationStatus = document.getElementById('profile-location-status');
        const locationButton = document.getElementById('profile-use-location');

        locationButton.addEventListener('click', () => {
            locationStatus.textContent = '';

            if (!navigator.geolocation) {
                locationStatus.textContent = 'Location is not supported by this browser. You can enter coordinates manually.';
                return;
            }

            locationButton.disabled = true;
            locationStatus.textContent = 'Requesting location permission...';
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    latitudeInput.value = position.coords.latitude.toFixed(7);
                    longitudeInput.value = position.coords.longitude.toFixed(7);
                    locationStatus.textContent = 'Location added. Save your profile to keep these coordinates.';
                    locationButton.disabled = false;
                },
                (error) => {
                    locationStatus.textContent = error.code === 1
                        ? 'Location permission was not granted. You can enter coordinates manually.'
                        : 'Could not get your location. Please try again or enter coordinates manually.';
                    locationButton.disabled = false;
                },
                { enableHighAccuracy: false, timeout: 10000, maximumAge: 60000 }
            );
        });

        document.getElementById('profile-clear-location').addEventListener('click', () => {
            latitudeInput.value = '';
            longitudeInput.value = '';
            locationStatus.textContent = 'Coordinates cleared. Save your profile to remove the saved location.';
        });
    </script>
    @include('partials.app-loader')
</body>
</html>
