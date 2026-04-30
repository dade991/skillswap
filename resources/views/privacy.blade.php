@extends('layouts.app')
@section('title', 'Privacy Policy')
@section('content')

<div class="max-w-4xl mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Privacy Policy</h1>
        <p class="text-gray-600">Last updated: {{ date('F d, Y') }}</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-8">
        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">1. Information We Collect</h2>
            <p class="text-gray-600 leading-relaxed mb-4">
                We collect information you provide directly to us when you create an account, update your profile, 
                or use our services. This includes:
            </p>
            <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                <li>Name, email address, and profile information</li>
                <li>Skills you offer and want to learn</li>
                <li>Messages and communications with other users</li>
                <li>Reviews and ratings you provide</li>
                <li>Usage data and analytics</li>
            </ul>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">2. How We Use Your Information</h2>
            <p class="text-gray-600 leading-relaxed mb-4">
                We use the information we collect to:
            </p>
            <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                <li>Provide, maintain, and improve our services</li>
                <li>Connect you with other users for skill exchanges</li>
                <li>Send you notifications and updates</li>
                <li>Respond to your comments and questions</li>
                <li>Protect against fraud and abuse</li>
                <li>Analyze usage patterns to improve user experience</li>
            </ul>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">3. Information Sharing</h2>
            <p class="text-gray-600 leading-relaxed mb-4">
                We do not sell your personal information. We may share your information:
            </p>
            <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                <li>With other users as part of the skill exchange process</li>
                <li>With service providers who assist in operating our platform</li>
                <li>When required by law or to protect our rights</li>
                <li>With your consent or at your direction</li>
            </ul>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">4. Data Security</h2>
            <p class="text-gray-600 leading-relaxed">
                We implement appropriate security measures to protect your personal information. However, 
                no method of transmission over the internet is 100% secure, and we cannot guarantee absolute security.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">5. Your Rights</h2>
            <p class="text-gray-600 leading-relaxed mb-4">
                You have the right to:
            </p>
            <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                <li>Access and update your personal information</li>
                <li>Delete your account and associated data</li>
                <li>Opt-out of marketing communications</li>
                <li>Request a copy of your data</li>
            </ul>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">6. Cookies</h2>
            <p class="text-gray-600 leading-relaxed">
                We use cookies and similar technologies to enhance your experience, analyze usage, 
                and assist in our marketing efforts. You can control cookies through your browser settings.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">7. Children's Privacy</h2>
            <p class="text-gray-600 leading-relaxed">
                Our services are not intended for users under 13 years of age. We do not knowingly 
                collect personal information from children under 13.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">8. Changes to This Policy</h2>
            <p class="text-gray-600 leading-relaxed">
                We may update this privacy policy from time to time. We will notify you of any changes 
                by posting the new policy on this page and updating the "Last updated" date.
            </p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">9. Contact Us</h2>
            <p class="text-gray-600 leading-relaxed">
                If you have questions about this privacy policy, please contact us at:
                <a href="mailto:privacy@skillswap.com" class="text-purple-600 hover:underline">privacy@skillswap.com</a>
            </p>
        </section>
    </div>
</div>

@endsection
