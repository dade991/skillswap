@extends('layouts.app')
@section('title', 'About SkillSwap')
@section('content')

<div class="max-w-4xl mx-auto px-4 py-16">
    <div class="text-center mb-16">
        <h1 class="text-5xl font-bold text-gray-800 mb-4">About SkillSwap</h1>
        <p class="text-xl text-gray-600">Exchange skills, not money. Learn anything from anyone for free.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Our Mission</h2>
        <p class="text-gray-600 leading-relaxed mb-4">
            SkillSwap is a community-driven platform dedicated to democratizing education and skill development. 
            We believe that everyone has valuable knowledge to share, and everyone deserves access to quality learning opportunities.
        </p>
        <p class="text-gray-600 leading-relaxed">
            By connecting people with complementary skills, we create a sustainable ecosystem where learning is free, 
            accessible, and mutually beneficial.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">How It Works</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-gray-800 mb-2">1. Create Your Profile</h3>
                <p class="text-gray-600">Sign up and list the skills you can teach and the skills you want to learn.</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 mb-2">2. Find Matches</h3>
                <p class="text-gray-600">Browse profiles and find people who have the skills you want and want yours.</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 mb-2">3. Connect & Schedule</h3>
                <p class="text-gray-600">Send swap requests and schedule sessions that work for both of you.</p>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800 mb-2">4. Learn & Grow</h3>
                <p class="text-gray-600">Exchange knowledge, rate each other, and build your reputation.</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Why SkillSwap?</h2>
        <ul class="space-y-3 text-gray-600">
            <li class="flex items-start space-x-3">
                <i class="fas fa-check text-green-500 mt-1"></i>
                <span><strong>Free Learning:</strong> No fees, no subscriptions. Just pure skill exchange.</span>
            </li>
            <li class="flex items-start space-x-3">
                <i class="fas fa-check text-green-500 mt-1"></i>
                <span><strong>Community Driven:</strong> Built by learners, for learners.</span>
            </li>
            <li class="flex items-start space-x-3">
                <i class="fas fa-check text-green-500 mt-1"></i>
                <span><strong>Flexible Scheduling:</strong> Learn at your own pace and time.</span>
            </li>
            <li class="flex items-start space-x-3">
                <i class="fas fa-check text-green-500 mt-1"></i>
                <span><strong>Verified Reviews:</strong> Build trust through community ratings.</span>
            </li>
            <li class="flex items-start space-x-3">
                <i class="fas fa-check text-green-500 mt-1"></i>
                <span><strong>Global Network:</strong> Connect with learners worldwide.</span>
            </li>
        </ul>
    </div>
</div>

@endsection
