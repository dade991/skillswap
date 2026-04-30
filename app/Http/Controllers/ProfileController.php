<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Skill;
use App\Models\UserSkill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show($id)
    {
        $user = User::with([
                        'skillsOffered',
                        'skillsWanted',
                        'reviewsReceived.reviewer',
                        'sessionsAsTeacher',
                    ])
                    ->where('is_banned', false)
                    ->findOrFail($id);

        $isSaved = Auth::check()
            ? Auth::user()->savedProfiles()->where('saved_user_id', $id)->exists()
            : false;

        $canSwap = Auth::check() && Auth::id() !== $user->id;

        return view('profile.show', compact('user', 'isSaved', 'canSwap'));
    }

    public function edit()
    {
        $user = Auth::user()->load(['skillsOffered', 'skillsWanted']);
        $allSkills = Skill::where('is_active', true)->orderBy('name')->get();

        return view('profile.edit', compact('user', 'allSkills'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
            'profession' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'github' => 'nullable|url|max:255',
            'hourly_rate' => 'nullable|numeric|min:0',
            'timezone' => 'nullable|string',
            'language' => 'nullable|string',
            'is_available' => 'boolean',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request->file('avatar')
                                           ->store('avatars', 'public');
        }

        $validated['is_available'] = $request->boolean('is_available');
        $user->update($validated);

        return redirect()->route('profile.edit')
                         ->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        Auth::user()->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password updated successfully!');
    }

    public function updateSkills(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'skills_offered' => 'nullable|array',
            'skills_offered.*.name' => 'required|string|max:100',
            'skills_offered.*.level' => 'required|in:beginner,intermediate,expert',
            'skills_offered.*.years_experience' => 'nullable|integer|min:0|max:50',
            'skills_offered.*.description' => 'nullable|string|max:500',
            'skills_wanted' => 'nullable|array',
            'skills_wanted.*.name' => 'required|string|max:100',
            'skills_wanted.*.level' => 'required|in:beginner,intermediate,expert',
        ]);

        // Handle skills offered
        $offeredSkills = [];
        foreach ($request->skills_offered ?? [] as $skillData) {
            $skill = Skill::firstOrCreate(
                ['name' => $skillData['name']],
                ['slug' => str()->slug($skillData['name']), 'category' => 'General']
            );
            $offeredSkills[$skill->id] = [
                'type' => 'offer',
                'level' => $skillData['level'],
                'years_experience' => $skillData['years_experience'] ?? null,
                'description' => $skillData['description'] ?? null,
            ];
        }
        $user->skillsOffered()->sync($offeredSkills);

        // Handle skills wanted
        $wantedSkills = [];
        foreach ($request->skills_wanted ?? [] as $skillData) {
            $skill = Skill::firstOrCreate(
                ['name' => $skillData['name']],
                ['slug' => str()->slug($skillData['name']), 'category' => 'General']
            );
            $wantedSkills[$skill->id] = [
                'type' => 'want',
                'level' => $skillData['level'],
            ];
        }
        $user->skillsWanted()->sync($wantedSkills);

        return redirect()->route('profile.edit')
                         ->with('success', 'Skills updated successfully!');
    }

    public function saveProfile($id)
    {
        $user = Auth::user();

        $existing = $user->savedProfiles()->where('saved_user_id', $id)->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['saved' => false, 'message' => 'Profile unsaved']);
        }

        $user->savedProfiles()->create(['saved_user_id' => $id]);
        return response()->json(['saved' => true, 'message' => 'Profile saved']);
    }

    public function savedProfiles()
    {
        $saved = Auth::user()->savedProfiles()
                             ->with('savedUser.skillsOffered')
                             ->paginate(12);

        return view('profile.saved', compact('saved'));
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ]);

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors(['password' => 'Password is incorrect.']);
        }

        Auth::user()->delete();
        Auth::logout();

        return redirect()->route('home')
                         ->with('success', 'Your account has been deleted.');
    }
}