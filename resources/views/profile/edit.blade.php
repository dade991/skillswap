@extends('layouts.app')
@section('title', 'Edit Profile')
@section('content')

<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Profile Settings</h1>

    <div class="space-y-6">
        {{-- Basic Info --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Basic Information</h2>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="flex items-center space-x-6 mb-8">
                    <img src="{{ Auth::user()->avatar_url }}" alt="Avatar"
                         class="w-24 h-24 rounded-2xl object-cover border-4 border-purple-100" id="avatar-preview">
                    <div>
                        <label class="gradient-bg text-white px-4 py-2 rounded-xl cursor-pointer hover:opacity-90 transition text-sm font-semibold">
                            <i class="fas fa-camera mr-2"></i>Change Photo
                            <input type="file" name="avatar" class="hidden" accept="image/*"
                                   onchange="previewImage(event)">
                        </label>
                        <p class="text-xs text-gray-500 mt-2">JPG, PNG or WebP. Max 2MB.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Profession</label>
                        <input type="text" name="profession" value="{{ old('profession', Auth::user()->profession) }}"
                               placeholder="e.g. Web Developer, Designer"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Location</label>
                        <input type="text" name="location" value="{{ old('location', Auth::user()->location) }}"
                               placeholder="e.g. Lagos, Nigeria"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Bio</label>
                        <textarea name="bio" rows="4" placeholder="Tell people about yourself..."
                                  class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">{{ old('bio', Auth::user()->bio) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Website</label>
                        <input type="url" name="website" value="{{ old('website', Auth::user()->website) }}"
                               placeholder="https://yourwebsite.com"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">LinkedIn</label>
                        <input type="url" name="linkedin" value="{{ old('linkedin', Auth::user()->linkedin) }}"
                               placeholder="https://linkedin.com/in/username"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Twitter</label>
                        <input type="url" name="twitter" value="{{ old('twitter', Auth::user()->twitter) }}"
                               placeholder="https://twitter.com/username"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">GitHub</label>
                        <input type="url" name="github" value="{{ old('github', Auth::user()->github) }}"
                               placeholder="https://github.com/username"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Hourly Rate (USD)</label>
                        <input type="number" name="hourly_rate" value="{{ old('hourly_rate', Auth::user()->hourly_rate) }}"
                               placeholder="0 for free"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                    </div>
                    <div class="flex items-center space-x-3 md:col-span-2">
                        <input type="checkbox" name="is_available" id="is_available" value="1"
                               {{ Auth::user()->is_available ? 'checked' : '' }}
                               class="w-5 h-5 text-purple-600 rounded">
                        <label for="is_available" class="text-sm font-semibold text-gray-700">
                            I am available for skill swaps
                        </label>
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="gradient-bg text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

        {{-- Skills --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8" x-data="skillsManager()">
            <h2 class="text-xl font-bold text-gray-800 mb-6">My Skills</h2>
            <form action="{{ route('profile.skills') }}" method="POST">
                @csrf

                {{-- Skills Offered --}}
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-800">
                            <i class="fas fa-chalkboard-teacher text-purple-500 mr-2"></i>Skills I Can Teach
                        </h3>
                        <button type="button" @click="addOffered()"
                                class="text-purple-600 hover:text-purple-800 text-sm font-semibold">
                            <i class="fas fa-plus mr-1"></i>Add Skill
                        </button>
                    </div>
                    <div class="space-y-3">
                        <template x-for="(skill, index) in offeredSkills" :key="index">
                            <div class="flex gap-3 items-center">
                                <input type="text" :name="`skills_offered[${index}][name]`"
                                       x-model="skill.name" placeholder="Skill name"
                                       class="flex-1 px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                                <select :name="`skills_offered[${index}][level]`" x-model="skill.level"
                                        class="px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                                    <option value="beginner">Beginner</option>
                                    <option value="intermediate">Intermediate</option>
                                    <option value="expert">Expert</option>
                                </select>
                                <input type="number" :name="`skills_offered[${index}][years_experience]`"
                                       x-model="skill.years_experience" placeholder="Years"
                                       class="w-20 px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                                <button type="button" @click="removeOffered(index)"
                                        class="text-red-400 hover:text-red-600">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Skills Wanted --}}
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-800">
                            <i class="fas fa-graduation-cap text-green-500 mr-2"></i>Skills I Want to Learn
                        </h3>
                        <button type="button" @click="addWanted()"
                                class="text-green-600 hover:text-green-800 text-sm font-semibold">
                            <i class="fas fa-plus mr-1"></i>Add Skill
                        </button>
                    </div>
                    <div class="space-y-3">
                        <template x-for="(skill, index) in wantedSkills" :key="index">
                            <div class="flex gap-3 items-center">
                                <input type="text" :name="`skills_wanted[${index}][name]`"
                                       x-model="skill.name" placeholder="Skill name"
                                       class="flex-1 px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                                <select :name="`skills_wanted[${index}][level]`" x-model="skill.level"
                                        class="px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                                    <option value="beginner">Beginner</option>
                                    <option value="intermediate">Intermediate</option>
                                    <option value="expert">Expert</option>
                                </select>
                                <button type="button" @click="removeWanted(index)"
                                        class="text-red-400 hover:text-red-600">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <button type="submit" class="gradient-bg text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition">
                    Save Skills
                </button>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Change Password</h2>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Current Password</label>
                        <input type="password" name="current_password"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                        @error('current_password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                        <input type="password" name="password"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                        @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="bg-gray-800 text-white px-8 py-3 rounded-xl font-semibold hover:bg-gray-900 transition">
                        Update Password
                    </button>
                </div>
            </form>
        </div>

        {{-- Danger Zone --}}
        <div class="bg-white rounded-2xl shadow-sm border border-red-100 p-8">
            <h2 class="text-xl font-bold text-red-600 mb-4">Danger Zone</h2>
            <p class="text-gray-600 text-sm mb-4">Once you delete your account, all data will be permanently removed.</p>
            <button onclick="document.getElementById('delete-modal').classList.remove('hidden')"
                    class="bg-red-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-red-700 transition">
                Delete Account
            </button>
        </div>
    </div>
</div>

{{-- Delete Modal --}}
<div id="delete-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-red-600 mb-4">Delete Account</h3>
        <p class="text-gray-600 mb-6">This action cannot be undone. Enter your password to confirm.</p>
        <form action="{{ route('profile.delete') }}" method="POST">
            @csrf @method('DELETE')
            <input type="password" name="password" placeholder="Your password"
                   class="w-full px-4 py-3 border border-gray-200 rounded-xl mb-4 focus:outline-none focus:ring-2 focus:ring-red-400">
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-red-600 text-white py-3 rounded-xl font-semibold hover:bg-red-700 transition">
                    Delete Forever
                </button>
                <button type="button" onclick="document.getElementById('delete-modal').classList.add('hidden')"
                        class="flex-1 border border-gray-200 text-gray-600 py-3 rounded-xl font-semibold hover:bg-gray-50 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function skillsManager() {
    return {
        offeredSkills: @json($user->skillsOffered->map(fn($s) => ['name' => $s->name, 'level' => $s->pivot->level, 'years_experience' => $s->pivot->years_experience])),
        wantedSkills: @json($user->skillsWanted->map(fn($s) => ['name' => $s->name, 'level' => $s->pivot->level])),
        addOffered() { this.offeredSkills.push({ name: '', level: 'intermediate', years_experience: '' }) },
        removeOffered(i) { this.offeredSkills.splice(i, 1) },
        addWanted() { this.wantedSkills.push({ name: '', level: 'beginner' }) },
        removeWanted(i) { this.wantedSkills.splice(i, 1) }
    }
}

function previewImage(event) {
    const reader = new FileReader();
    reader.onload = () => document.getElementById('avatar-preview').src = reader.result;
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endpush

@endsection