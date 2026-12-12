<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function index(): View
    {
        return view('admin.website', [
            'socialPlatforms' => SocialLink::PLATFORMS,
            'socialLinks' => SocialLink::query()->get()->keyBy('platform'),
        ]);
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
}
