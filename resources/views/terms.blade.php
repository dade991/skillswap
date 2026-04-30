@extends('layouts.app')
@section('title', 'Terms of Service')
@section('content')

<div class="max-w-4xl mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Terms of Service</h1>
        <p class="text-gray-600">Last updated: {{ date('F d, Y') }}</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-8">
        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">1. Acceptance of Terms</h2>
            <p class="text-gray-600 leading-relaxed">
                By accessing and using SkillSwap, you accept and agree to be bound by the terms and provisions 
                of this agreement. If you do not agree to these terms, please do not use our services.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">2. Description of Service</h2>
            <p class="text-gray-600 leading-relaxed">
                SkillSwap is a platform that facilitates skill exchange between users. We provide the tools 
                for users to connect, communicate, and arrange skill-sharing sessions. We do not guarantee 
                the quality, safety, or legality of any skills exchanged.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">3. User Responsibilities</h2>
            <p class="text-gray-600 leading-relaxed mb-4">As a user, you agree to:</p>
            <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                <li>Provide accurate and truthful information</li>
                <li>Maintain the security of your account</li>
                <li>Respect other users and their intellectual property</li>
                <li>Not use the platform for illegal activities</li>
                <li>Not harass, abuse, or harm other users</li>
                <li>Honor your commitments to skill exchange sessions</li>
                <li>Provide honest reviews and ratings</li>
            </ul>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">4. Account Registration</h2>
            <p class="text-gray-600 leading-relaxed">
                You must be at least 13 years old to use SkillSwap. You are responsible for maintaining 
                the confidentiality of your account credentials and for all activities under your account.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">5. Content Guidelines</h2>
            <p class="text-gray-600 leading-relaxed mb-4">You may not post content that:</p>
            <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                <li>Is illegal, harmful, or offensive</li>
                <li>Infringes on intellectual property rights</li>
                <li>Contains spam or malicious code</li>
                <li>Impersonates another person or entity</li>
                <li>Violates privacy or confidentiality</li>
            </ul>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">6. Skill Exchange</h2>
            <p class="text-gray-600 leading-relaxed">
                SkillSwap facilitates free skill exchanges. Any monetary transactions between users are 
                strictly prohibited on our platform. Users arrange their own meeting times and locations 
                at their own risk.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">7. Intellectual Property</h2>
            <p class="text-gray-600 leading-relaxed">
                The SkillSwap platform, including its design, features, and content, is owned by SkillSwap 
                and protected by copyright and other intellectual property laws. You retain ownership of 
                content you post, but grant us a license to use it for operating the platform.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">8. Termination</h2>
            <p class="text-gray-600 leading-relaxed">
                We reserve the right to suspend or terminate your account at any time for violations of 
                these terms or for any other reason. You may also delete your account at any time through 
                your profile settings.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">9. Disclaimer of Warranties</h2>
            <p class="text-gray-600 leading-relaxed">
                SkillSwap is provided "as is" without warranties of any kind. We do not guarantee the 
                accuracy, reliability, or quality of user-generated content or skill exchanges. Use the 
                platform at your own risk.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">10. Limitation of Liability</h2>
            <p class="text-gray-600 leading-relaxed">
                SkillSwap shall not be liable for any indirect, incidental, special, or consequential 
                damages arising from your use of the platform or interactions with other users.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">11. Dispute Resolution</h2>
            <p class="text-gray-600 leading-relaxed">
                Any disputes between users should be resolved directly between the parties. SkillSwap 
                may provide mediation assistance but is not responsible for resolving user disputes.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">12. Changes to Terms</h2>
            <p class="text-gray-600 leading-relaxed">
                We may modify these terms at any time. Continued use of the platform after changes 
                constitutes acceptance of the new terms.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">13. Contact Information</h2>
            <p class="text-gray-600 leading-relaxed">
                For questions about these terms, contact us at:
                <a href="mailto:legal@skillswap.com" class="text-purple-600 hover:underline">legal@skillswap.com</a>
            </p>
        </section>
    </div>

    <div class="mt-8 text-center">
        <p class="text-gray-500 text-sm">
            By using SkillSwap, you acknowledge that you have read and understood these terms.
        </p>
    </div>
</div>

@endsection
