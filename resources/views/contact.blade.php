@extends('layouts.app')
@section('title', 'Contact Us')
@section('content')

<div class="max-w-4xl mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Contact Us</h1>
        <p class="text-lg text-gray-600">Have questions? We'd love to hear from you.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <div class="flex items-center space-x-4 mb-4">
                <div class="w-12 h-12 gradient-bg rounded-xl flex items-center justify-center">
                    <i class="fas fa-envelope text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Email Us</h3>
                    <p class="text-gray-600 text-sm">support@skillswap.com</p>
                </div>
            </div>
            <p class="text-gray-500 text-sm">We'll respond within 24 hours</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <div class="flex items-center space-x-4 mb-4">
                <div class="w-12 h-12 gradient-bg rounded-xl flex items-center justify-center">
                    <i class="fas fa-comments text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Community</h3>
                    <p class="text-gray-600 text-sm">Join our Discord</p>
                </div>
            </div>
            <p class="text-gray-500 text-sm">Connect with other learners</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Send us a Message</h2>
        <form action="#" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Name *</label>
                    <input type="text" name="name" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Subject *</label>
                <input type="text" name="subject" required
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Message *</label>
                <textarea name="message" rows="6" required
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400"></textarea>
            </div>
            <button type="submit" class="gradient-bg text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition">
                Send Message
            </button>
        </form>
    </div>

    <div class="mt-12 bg-purple-50 rounded-2xl p-8 text-center">
        <h3 class="text-xl font-bold text-gray-800 mb-2">Frequently Asked Questions</h3>
        <p class="text-gray-600 mb-4">Check our FAQ section for quick answers</p>
        <a href="#" class="text-purple-600 font-semibold hover:underline">View FAQ →</a>
    </div>
</div>

@endsection
