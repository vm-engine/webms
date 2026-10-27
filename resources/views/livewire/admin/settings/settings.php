<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;
use VmEngine\WebMS\Events\WebmsActivity;
use VmEngine\WebMS\Support\AnalyticsCache;
use VmEngine\WebMS\Support\AnalyticsSettings;
use VmEngine\WebMS\Support\Breadcrumbs;

new class extends Component
{
    public string $measurementId = '';

    public string $gscVerification = '';

    public bool $requireConsent = true;

    public string $propertyId = '';

    public string $gscSite = '';

    /** Write-only: never filled from storage, cleared after save. */
    public string $serviceAccountJson = '';

    public function mount(): void
    {
        $analytics = AnalyticsSettings::all();
        $this->measurementId = $analytics['measurement_id'];
        $this->gscVerification = $analytics['gsc_verification'];
        $this->requireConsent = $analytics['require_consent'];
        $this->propertyId = $analytics['property_id'];
        $this->gscSite = $analytics['gsc_site'];

    }

    public function title(): string
    {
        return __('webms::labels.settings');
    }

    public function save(): void
    {
        if (! $this->canUpdate()) {
            return;
        }

        $this->validate([
            'measurementId' => ['nullable', 'regex:/^G-[A-Z0-9]+$/'],
            'gscVerification' => ['nullable', 'regex:/^[A-Za-z0-9_-]+$/'],
            'requireConsent' => ['boolean'],
            'propertyId' => ['nullable', 'regex:/^\d+$/'],
            'gscSite' => ['nullable', 'regex:#^(https?://\S+/|sc-domain:\S+)$#'],
            'serviceAccountJson' => ['nullable', function (string $attribute, mixed $value, Closure $fail): void {
                if (! AnalyticsSettings::isServiceAccount(json_decode((string) $value, true))) {
                    $fail(__('webms::labels.analytics_key_invalid'));
                }
            }],
        ]);

        AnalyticsSettings::save([
            'measurement_id' => $this->measurementId,
            'gsc_verification' => $this->gscVerification,
            'require_consent' => $this->requireConsent,
            'property_id' => $this->propertyId,
            'gsc_site' => $this->gscSite,
        ]);

        $keyReplaced = $this->serviceAccountJson !== '';
        if ($keyReplaced) {
            AnalyticsSettings::saveServiceAccount($this->serviceAccountJson);
            $this->serviceAccountJson = '';
            unset($this->serviceAccountEmail);
        }

        AnalyticsCache::flush();

        $this->logActivity('updated CMS settings'.($keyReplaced ? ' and replaced the Google service account key' : ''));

        $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::labels.settings_saved'));
    }

    public function removeServiceAccount(): void
    {
        if (! $this->canUpdate()) {
            return;
        }

        AnalyticsSettings::saveServiceAccount(null);
        AnalyticsCache::flush();
        unset($this->serviceAccountEmail);

        $this->logActivity('removed the Google service account key');

        $this->dispatch('webms-notify', variant: 'success', title: 'Success', message: __('webms::labels.analytics_key_removed'));
    }

    #[Computed]
    public function serviceAccountEmail(): ?string
    {
        return AnalyticsSettings::serviceAccount()['client_email'] ?? null;
    }

    #[Computed]
    public function breadcrumbs(): Breadcrumbs
    {
        return Breadcrumbs::make(label: __('webms::labels.settings'), icon: 'ph ph-gear');
    }

    public function render()
    {
        return $this->view()
            ->layout((string) config('webms.admin.layout', 'webms::layouts.admin'))
            ->title($this->title());
    }

    private function canUpdate(): bool
    {
        $user = Auth::user();

        if ($user instanceof Authorizable && $user->can('webms.settings.update')) {
            return true;
        }

        $this->dispatch('webms-notify', variant: 'danger', title: 'Error', message: __('webms::labels.no_permission'));

        return false;
    }

    private function logActivity(string $action): void
    {
        $user = Auth::user();

        if ($user === null) {
            return;
        }

        WebmsActivity::dispatch($user->getAuthIdentifier(), 'webms.settings.update', 'User '.$user->getAttribute('name').' '.$action, 'settings');
    }
};
