<div class="alghifari-login-shell">
    <div class="alghifari-login-card">
        <div class="alghifari-login-brand">
            <img
                src="{{ asset('images/logo-alghifari-hitam.svg') }}"
                alt="Alghifari"
                class="alghifari-login-logo"
            />
            <span class="alghifari-login-badge">Admin Panel</span>
        </div>

        <div class="alghifari-login-header">
            <h1>{{ $this->getHeading() }}</h1>
            @if ($subheading = $this->getSubheading())
                <p>{{ $subheading }}</p>
            @endif
        </div>

        <x-filament::form wire:submit="authenticate">
            {{ $this->form }}

            <div class="alghifari-login-actions">
                {{ $this->getAuthenticateFormActions() }}
            </div>
        </x-filament::form>

        <div class="alghifari-login-footer">
            <span>© {{ date('Y') }} Alghifari</span>
        </div>
    </div>
</div>