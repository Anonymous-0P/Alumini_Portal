@extends('layouts.app')

@section('title', 'Terms of Service - Alumni Portal')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                <i class="fas fa-file-contract text-3xl text-blue-600"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Terms of Service</h1>
            <p class="text-gray-600">
                Last updated: {{ date('F d, Y') }}
            </p>
        </div>

        <!-- Content -->
        <div class="bg-white rounded-xl shadow-sm p-8 md:p-12">
            <!-- Agreement Notice -->
            <div class="mb-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-blue-800">
                    <i class="fas fa-info-circle mr-2"></i>
                    By accessing or using the Alumni Portal, you agree to be bound by these Terms of Service. Please read them carefully.
                </p>
            </div>

            <div class="prose prose-lg max-w-none space-y-8">
                <!-- Section 1 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">1. Acceptance of Terms</h2>
                    <p class="text-gray-600 leading-relaxed">
                        These Terms of Service ("Terms") govern your access to and use of the Alumni Portal website and services. By creating an account or using our services, you acknowledge that you have read, understood, and agree to be bound by these Terms.
                    </p>
                    <p class="text-gray-600 leading-relaxed mt-4">
                        If you do not agree to these Terms, you may not access or use our services.
                    </p>
                </section>

                <!-- Section 2 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Eligibility</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        To use the Alumni Portal, you must:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2">
                        <li>Be at least 18 years of age</li>
                        <li>Be a verified alumnus/alumna of the affiliated institution</li>
                        <li>Provide accurate and complete registration information</li>
                        <li>Maintain the security of your account credentials</li>
                        <li>Accept all terms and conditions of this agreement</li>
                    </ul>
                </section>

                <!-- Section 3 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">3. Account Registration</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        When you create an account, you agree to:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2">
                        <li>Provide accurate, current, and complete information</li>
                        <li>Maintain and promptly update your account information</li>
                        <li>Keep your password secure and confidential</li>
                        <li>Notify us immediately of any unauthorized access</li>
                        <li>Accept responsibility for all activities under your account</li>
                    </ul>
                    <p class="text-gray-600 leading-relaxed mt-4">
                        We reserve the right to suspend or terminate accounts that violate these Terms or provide false information.
                    </p>
                </section>

                <!-- Section 4 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">4. User Conduct</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        You agree not to engage in any of the following prohibited activities:
                    </p>
                    <div class="bg-red-50 rounded-lg p-6">
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li>Posting false, misleading, or fraudulent content</li>
                            <li>Harassing, threatening, or intimidating other users</li>
                            <li>Sharing content that is defamatory, obscene, or offensive</li>
                            <li>Impersonating any person or entity</li>
                            <li>Uploading viruses or malicious code</li>
                            <li>Attempting to gain unauthorized access to systems</li>
                            <li>Using the platform for commercial solicitation without permission</li>
                            <li>Violating any applicable laws or regulations</li>
                            <li>Scraping or collecting user data without consent</li>
                            <li>Interfering with the proper functioning of the platform</li>
                        </ul>
                    </div>
                </section>

                <!-- Section 5 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">5. Content Guidelines</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        When posting content on the Alumni Portal:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2">
                        <li>You retain ownership of content you create</li>
                        <li>You grant us a license to display and distribute your content</li>
                        <li>Content must comply with our community guidelines</li>
                        <li>Posts may be subject to moderation and approval</li>
                        <li>We may remove content that violates these Terms</li>
                    </ul>
                    <p class="text-gray-600 leading-relaxed mt-4">
                        You are solely responsible for the content you post and any consequences arising from sharing such content.
                    </p>
                </section>

                <!-- Section 6 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Intellectual Property</h2>
                    <p class="text-gray-600 leading-relaxed">
                        The Alumni Portal and its original content, features, and functionality are owned by us and are protected by international copyright, trademark, and other intellectual property laws. You may not reproduce, distribute, or create derivative works without our express written permission.
                    </p>
                </section>

                <!-- Section 7 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">7. Privacy</h2>
                    <p class="text-gray-600 leading-relaxed">
                        Your use of the Alumni Portal is also governed by our <a href="{{ route('privacy') }}" class="text-blue-600 hover:underline">Privacy Policy</a>. By using our services, you consent to the collection and use of information as described in the Privacy Policy.
                    </p>
                </section>

                <!-- Section 8 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">8. Disclaimers</h2>
                    <div class="bg-yellow-50 rounded-lg p-6">
                        <p class="text-gray-700 leading-relaxed">
                            THE ALUMNI PORTAL IS PROVIDED "AS IS" AND "AS AVAILABLE" WITHOUT WARRANTIES OF ANY KIND, EXPRESS OR IMPLIED. WE DO NOT WARRANT THAT THE SERVICE WILL BE UNINTERRUPTED, SECURE, OR ERROR-FREE.
                        </p>
                        <p class="text-gray-700 leading-relaxed mt-4">
                            We are not responsible for any content posted by users, the accuracy of user profiles, or any interactions between users.
                        </p>
                    </div>
                </section>

                <!-- Section 9 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">9. Limitation of Liability</h2>
                    <p class="text-gray-600 leading-relaxed">
                        To the maximum extent permitted by law, we shall not be liable for any indirect, incidental, special, consequential, or punitive damages, including without limitation, loss of profits, data, or other intangible losses, resulting from your use of or inability to use the service.
                    </p>
                </section>

                <!-- Section 10 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">10. Termination</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        We may terminate or suspend your account at any time, without prior notice or liability, for any reason, including:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2">
                        <li>Violation of these Terms</li>
                        <li>Fraudulent or illegal activity</li>
                        <li>Behavior harmful to other users or the platform</li>
                        <li>Extended period of inactivity</li>
                    </ul>
                    <p class="text-gray-600 leading-relaxed mt-4">
                        Upon termination, your right to use the service will immediately cease.
                    </p>
                </section>

                <!-- Section 11 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">11. Changes to Terms</h2>
                    <p class="text-gray-600 leading-relaxed">
                        We reserve the right to modify these Terms at any time. We will provide notice of significant changes by posting the updated Terms and changing the "Last updated" date. Your continued use of the service after any changes indicates your acceptance of the new Terms.
                    </p>
                </section>

                <!-- Section 12 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">12. Governing Law</h2>
                    <p class="text-gray-600 leading-relaxed">
                        These Terms shall be governed by and construed in accordance with the laws of the jurisdiction where the institution is located, without regard to its conflict of law provisions.
                    </p>
                </section>

                <!-- Section 13 -->
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">13. Contact Information</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        If you have any questions about these Terms, please contact us:
                    </p>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="space-y-3">
                            <p class="flex items-center gap-3 text-gray-600">
                                <i class="fas fa-envelope text-blue-600 w-5"></i>
                                <span>legal@alumniportal.com</span>
                            </p>
                            <p class="flex items-center gap-3 text-gray-600">
                                <i class="fas fa-phone text-blue-600 w-5"></i>
                                <span>+1 (555) 123-4567</span>
                            </p>
                            <p class="flex items-center gap-3 text-gray-600">
                                <i class="fas fa-map-marker-alt text-blue-600 w-5"></i>
                                <span>123 University Campus Road, City, State 12345</span>
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <!-- Additional Links -->
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('privacy') }}" class="text-blue-600 hover:underline font-medium">Privacy Policy</a>
            <span class="text-gray-300">|</span>
            <a href="{{ route('contact') }}" class="text-blue-600 hover:underline font-medium">Contact Us</a>
            <span class="text-gray-300">|</span>
            <a href="{{ route('help') }}" class="text-blue-600 hover:underline font-medium">Help Center</a>
        </div>
    </div>
</div>
@endsection
