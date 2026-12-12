<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private const GENDERS = [
        'female' => 'Female',
        'male' => 'Male',
        'non_binary' => 'Non-binary',
        'other' => 'Other',
        'prefer_not_to_say' => 'Prefer not to say',
    ];

    public function edit(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->is_active, 403);

        return view('profile.edit', [
            'user' => $user,
            'genders' => self::GENDERS,
            'siteSettings' => SiteSetting::query()->firstOrFail(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->is_active, 403);

        $request->merge([
            'mobile' => $this->normalizePhone($request->input('mobile')),
            'alternate_mobile' => $this->normalizePhone($request->input('alternate_mobile')),
        ]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string', Rule::in(array_keys(self::GENDERS))],
            'mobile' => ['required', 'string', 'max:16', 'regex:/^\+[1-9]\d{6,14}$/'],
            'alternate_mobile' => ['nullable', 'string', 'max:16', 'regex:/^\+[1-9]\d{6,14}$/'],
            'address' => ['nullable', 'string', 'max:2000'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'pincode' => ['nullable', 'string', 'max:12', 'regex:/^[A-Za-z0-9][A-Za-z0-9 -]{2,11}$/'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
        ], [
            'mobile.regex' => 'Enter the mobile number with country code, for example +919876543210.',
            'alternate_mobile.regex' => 'Enter the alternate mobile number with country code, for example +919876543210.',
            'pincode.regex' => 'Enter a valid pincode or postal code.',
            'latitude.required_with' => 'Enter both latitude and longitude, or clear both fields.',
            'longitude.required_with' => 'Enter both latitude and longitude, or clear both fields.',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('profile.edit')
                ->withErrors($validator)
                ->withInput($request->only([
                    'name',
                    'gender',
                    'mobile',
                    'alternate_mobile',
                    'address',
                    'landmark',
                    'pincode',
                    'latitude',
                    'longitude',
                ]));
        }

        $user->fill($validator->validated())->saveOrFail();

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Your profile has been updated.');
    }

    private function normalizePhone(mixed $phone): mixed
    {
        if (! \is_string($phone)) {
            return $phone;
        }

        $normalized = preg_replace('/[\s().-]+/', '', trim($phone));

        return $normalized === '' ? null : $normalized;
    }
}
