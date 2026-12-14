<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashfreeSetting;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class WebsiteController extends Controller
{
    public function index(): View
    {
        $isSuperadmin = auth()->user()?->role === User::ROLE_SUPERADMIN;

        return view('admin.website', [
            'settings' => SiteSetting::query()->firstOrFail(),
            'cashfreeSettings' => $isSuperadmin ? CashfreeSetting::query()->first() : null,
            'isSuperadmin' => $isSuperadmin,
            'socialPlatforms' => SocialLink::PLATFORMS,
            'socialLinks' => SocialLink::query()->get()->keyBy('platform'),
        ]);
    }

    public function updateCashfree(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'is_enabled' => ['sometimes', 'boolean'],
            'environment' => ['required', Rule::in(['sandbox', 'production'])],
            'app_id' => ['nullable', 'string', 'max:255'],
            'secret_key' => ['nullable', 'string', 'max:4000'],
            'clear_credentials' => ['sometimes', 'boolean'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.website')
                ->withErrors($validator, 'cashfreeSettings')
                ->withInput($request->except('secret_key'));
        }

        $validated = $validator->validated();

        $settings = CashfreeSetting::query()->first() ?? new CashfreeSetting;

        if ($request->boolean('clear_credentials')) {
            $settings->app_id = null;
            $settings->secret_key = null;
        } else {
            if (filled($validated['app_id'] ?? null)) {
                $settings->app_id = trim($validated['app_id']);
            }

            if (filled($validated['secret_key'] ?? null)) {
                $settings->secret_key = trim($validated['secret_key']);
            }
        }

        $settings->environment = $validated['environment'];
        $settings->is_enabled = $request->boolean('is_enabled');

        if ($settings->is_enabled && ! $settings->hasCredentials()) {
            return redirect()
                ->route('admin.website')
                ->withErrors([
                    'secret_key' => 'Enter both Cashfree credentials before enabling payments.',
                ], 'cashfreeSettings')
                ->withInput($request->except('secret_key'));
        }

        $settings->saveOrFail();

        return redirect()
            ->route('admin.website')
            ->with('cashfreeStatus', 'Cashfree payment settings saved.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $sectionRules = [
            'identity' => [
                'store_name' => ['required', 'string', 'max:150'],
                'tagline' => ['required', 'string', 'max:255'],
                'store_mobile' => ['nullable', 'string', 'max:16', 'regex:/^\+[1-9]\d{6,14}$/'],
                'store_address' => ['nullable', 'string', 'max:1000'],
            ],
            'announcement' => [
                'announcement' => ['required', 'string', 'max:255'],
            ],
            'hero' => [
                'hero_eyebrow' => ['required', 'string', 'max:120'],
                'hero_title' => ['required', 'string', 'max:120'],
                'hero_highlight' => ['required', 'string', 'max:120'],
                'hero_description' => ['required', 'string', 'max:2000'],
                'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                'remove_hero_image' => ['sometimes', 'boolean'],
            ],
            'imagery' => [
                'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                'remove_logo' => ['sometimes', 'boolean'],
            ],
        ];
        $section = $request->input('section');
        $fields = \is_string($section) ? ($sectionRules[$section] ?? []) : [];
        $validator = Validator::make($request->all(), [
            'section' => ['required', Rule::in(array_keys($sectionRules))],
            ...$fields,
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.website')
                ->withErrors($validator, 'siteSettings')
                ->withInput($request->except(['logo', 'hero_image']));
        }

        $data = $validator->validated();
        unset($data['section']);
        $settings = SiteSetting::query()->firstOrFail();
        $oldLogoPath = $settings->logo_path;
        $oldHeroImagePath = $settings->hero_image_path;
        $settings->fill(array_intersect_key($data, array_flip([
            'store_name',
            'tagline',
            'announcement',
            'hero_eyebrow',
            'hero_title',
            'hero_highlight',
            'hero_description',
            'store_mobile',
            'store_address',
        ])));

        if ($section === 'imagery') {
            $logo = $data['logo'] ?? null;
            $settings->logo_path = $logo instanceof UploadedFile
                ? $this->storeWebsiteImage($logo, 'logo')
                : ($request->boolean('remove_logo') ? null : $oldLogoPath);
        }

        if ($section === 'hero') {
            $heroImage = $data['hero_image'] ?? null;
            $settings->hero_image_path = $heroImage instanceof UploadedFile
                ? $this->storeWebsiteImage($heroImage, 'hero')
                : ($request->boolean('remove_hero_image') ? null : $oldHeroImagePath);
        }
        $settings->saveOrFail();

        if ($settings->logo_path !== $oldLogoPath) {
            $this->deleteUploadedImage($oldLogoPath);
        }

        if ($settings->hero_image_path !== $oldHeroImagePath) {
            $this->deleteUploadedImage($oldHeroImagePath);
        }

        return redirect()
            ->route('admin.website')
            ->with('siteSettingsStatus', 'Website settings updated.');
    }

    public function updateSocialLinks(Request $request): RedirectResponse
    {
        $rules = [
            'links' => ['required', 'array'],
        ];
        $attributes = [];

        foreach (SocialLink::PLATFORMS as $platform => $details) {
            $field = 'links.'.$platform;
            $rules[$field] = $details['input_type'] === 'email'
                ? ['nullable', 'email', 'max:254']
                : ['nullable', 'string', 'url', 'starts_with:https://,http://', 'max:2048'];
            $attributes[$field] = $details['label'];
        }

        $validated = $request->validate($rules, [], $attributes);

        DB::transaction(function () use ($validated): void {
            foreach (array_keys(SocialLink::PLATFORMS) as $platform) {
                $url = trim((string) ($validated['links'][$platform] ?? ''));

                SocialLink::query()->updateOrCreate(
                    ['platform' => $platform],
                    ['url' => $url === '' ? null : $url],
                );
            }
        });

        return redirect()
            ->route('admin.website')
            ->with('status', 'Social links saved. Blank links are hidden from the public footer.');
    }

    private function storeWebsiteImage(UploadedFile $image, string $type): string
    {
        $path = $image->storePublicly('website/'.$type, 'public');

        if (! \is_string($path)) {
            throw new RuntimeException('The website image could not be saved.');
        }

        return $path;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path !== null && Str::startsWith($path, 'website/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
