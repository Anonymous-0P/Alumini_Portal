@extends('layouts.app')

@section('title', 'Privacy Policy - Alumni Portal')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                <i class="fas fa-shield-alt text-3xl text-blue-600"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Privacy Policy</h1>
            <p class="text-gray-600">
                Last updated: {{ date('F d, Y') }}
            </p>
        </div>

        <!-- Content -->
        <div class="bg-white rounded-xl shadow-sm p-8 md:p-12">
            <!-- Table of Contents -->
            <div class="mb-8 p-6 bg-gray-50 rounded-lg">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Table of Contents</h2>
                <ul class="space-y-2 text-blue-600">
                    <li><a href="#introduction" class="hover:underline">1. Introduction</a></li>
                    <li><a href="#information-we-collect" class="hover:underline">2. Information We Collect</a></li>
                    <li><a href="#how-we-use" class="hover:underline">3. How We Use Your Information</a></li>
                    <li><a href="#information-sharing" class="hover:underline">4. Information Sharing</a></li>
                    <li><a href="#data-security" class="hover:underline">5. Data Security</a></li>
                    <li><a href="#your-rights" class="hover:underline">6. Your Rights</a></li>
                    <li><a href="#cookies" class="hover:underline">7. Cookies and Tracking</a></li>
                    <li><a href="#third-party" class="hover:underline">8. Third-Party Links</a></li>
                    <li><a href="#children" class="hover:underline">9. Children's Privacy</a></li>
                    <li><a href="#changes" class="hover:underline">10. Changes to This Policy</a></li>
                    <li><a href="#contact" class="hover:underline">11. Contact Us</a></li>
                </ul>
            </div>

            <div class="prose prose-lg max-w-none">
                <!-- Section 1 -->
                <section id="introduction" class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-bold">1</span>
                        Introduction
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        Welcome to the Alumni Portal ("we," "our," or "us"). We are committed to protecting your personal information and your right to privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our website and services.
                    </p>
                    <p class="text-gray-600 leading-relaxed mt-4">
                        Please read this privacy policy carefully. If you do not agree with the terms of this privacy policy, please do not access the site or use our services.
                    </p>
                </section>

                <!-- Section 2 -->
                <section id="information-we-collect" class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-bold">2</span>
                        Information We Collect
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        We collect information that you provide directly to us, including:
                    </p>
                    <div class="bg-gray-50 rounded-lg p-6 mb-4">
                        <h3 class="font-semibold text-gray-900 mb-3">Personal Information</h3>
                        <ul class="list-disc list-inside text-gray-600 space-y-2">
                            <li>Name, email address, and contact information</li>
                            <li>Educational background and graduation details</li>
                            <li>Professional information (current position, company)</li>
                            <li>Profile picture and biographical information</li>
                            <li>Account credentials (username, password)</li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="font-semibold text-gray-900 mb-3">Automatically Collected Information</h3>
                        <ul class="list-disc list-inside text-gray-600 space-y-2">
                            <li>IP address and device information</li>
                            <li>Browser type and operating system</li>
                            <li>Pages visited and time spent on pages</li>
                            <li>Referring website addresses</li>
                            <li>Login times and activity logs</li>
                        </ul>
                    </div>
                </section>

                <!-- Section 3 -->
                <section id="how-we-use" class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-bold">3</span>
                        How We Use Your Information
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        We use the information we collect to:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2">
                        <li>Create and manage your alumni account</li>
                        <li>Enable connections between alumni members</li>
                        <li>Send notifications about events, posts, and activities</li>
                        <li>Process and respond to your inquiries</li>
                        <li>Improve our website and services</li>
                        <li>Ensure the security of our platform</li>
                        <li>Comply with legal obligations</li>
                        <li>Send newsletters and promotional communications (with your consent)</li>
                    </ul>
                </section>

                <!-- Section 4 -->
                <section id="information-sharing" class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-bold">4</span>
                        Information Sharing
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        We may share your information in the following circumstances:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2">
                        <li><strong>With other alumni:</strong> Your profile information is visible to verified alumni members in the directory</li>
                        <li><strong>With institution administrators:</strong> To manage the alumni network effectively</li>
                        <li><strong>With service providers:</strong> Third parties who assist in operating our website</li>
                        <li><strong>For legal purposes:</strong> When required by law or to protect our rights</li>
                        <li><strong>Business transfers:</strong> In connection with any merger or acquisition</li>
                    </ul>
                    <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-green-800 text-sm">
                            <i class="fas fa-check-circle mr-2"></i>
                            <strong>We do not sell your personal information to third parties.</strong>
                        </p>
                    </div>
                </section>

                <!-- Section 5 -->
                <section id="data-security" class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-bold">5</span>
                        Data Security
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        We implement appropriate technical and organizational security measures to protect your personal information, including:
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas fa-lock text-blue-600"></i>
                                <span class="font-semibold text-gray-900">Encryption</span>
                            </div>
                            <p class="text-gray-600 text-sm">SSL/TLS encryption for data transmission</p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas fa-key text-blue-600"></i>
                                <span class="font-semibold text-gray-900">Password Protection</span>
                            </div>
                            <p class="text-gray-600 text-sm">Secure password hashing and storage</p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas fa-user-shield text-blue-600"></i>
                                <span class="font-semibold text-gray-900">Access Controls</span>
                            </div>
                            <p class="text-gray-600 text-sm">Role-based access to sensitive data</p>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-2 mb-2">
                                <i class="fas fa-sync-alt text-blue-600"></i>
                                <span class="font-semibold text-gray-900">Regular Backups</span>
                            </div>
                            <p class="text-gray-600 text-sm">Automated data backup procedures</p>
                        </div>
                    </div>
                </section>

                <!-- Section 6 -->
                <section id="your-rights" class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-bold">6</span>
                        Your Rights
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        You have the following rights regarding your personal data:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2">
                        <li><strong>Access:</strong> Request a copy of the personal data we hold about you</li>
                        <li><strong>Correction:</strong> Request correction of inaccurate or incomplete data</li>
                        <li><strong>Deletion:</strong> Request deletion of your personal data</li>
                        <li><strong>Portability:</strong> Request transfer of your data to another service</li>
                        <li><strong>Withdraw consent:</strong> Withdraw consent for data processing at any time</li>
                        <li><strong>Object:</strong> Object to processing of your personal data</li>
                    </ul>
                    <p class="text-gray-600 leading-relaxed mt-4">
                        To exercise these rights, please contact us using the information provided below.
                    </p>
                </section>

                <!-- Section 7 -->
                <section id="cookies" class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-bold">7</span>
                        Cookies and Tracking
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        We use cookies and similar tracking technologies to enhance your experience. Types of cookies we use include:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2">
                        <li><strong>Essential cookies:</strong> Required for the website to function properly</li>
                        <li><strong>Analytics cookies:</strong> Help us understand how visitors use our site</li>
                        <li><strong>Preference cookies:</strong> Remember your settings and preferences</li>
                        <li><strong>Session cookies:</strong> Maintain your logged-in state</li>
                    </ul>
                    <p class="text-gray-600 leading-relaxed mt-4">
                        You can control cookies through your browser settings. Note that disabling certain cookies may affect website functionality.
                    </p>
                </section>

                <!-- Section 8 -->
                <section id="third-party" class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-bold">8</span>
                        Third-Party Links
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        Our website may contain links to third-party websites. We are not responsible for the privacy practices of these external sites. We encourage you to read the privacy policies of any third-party sites you visit.
                    </p>
                </section>

                <!-- Section 9 -->
                <section id="children" class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-bold">9</span>
                        Children's Privacy
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        Our services are not intended for individuals under the age of 18. We do not knowingly collect personal information from children. If you believe we have collected information from a minor, please contact us immediately.
                    </p>
                </section>

                <!-- Section 10 -->
                <section id="changes" class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-bold">10</span>
                        Changes to This Policy
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        We may update this privacy policy from time to time. We will notify you of any changes by posting the new policy on this page and updating the "Last updated" date. We encourage you to review this policy periodically for any changes.
                    </p>
                </section>

                <!-- Section 11 -->
                <section id="contact" class="mb-4">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-sm font-bold">11</span>
                        Contact Us
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        If you have any questions about this Privacy Policy, please contact us:
                    </p>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="space-y-3">
                            <p class="flex items-center gap-3 text-gray-600">
                                <i class="fas fa-envelope text-blue-600 w-5"></i>
                                <span>privacy@alumniportal.com</span>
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
            <a href="{{ route('terms') }}" class="text-blue-600 hover:underline font-medium">Terms of Service</a>
            <span class="text-gray-300">|</span>
            <a href="{{ route('contact') }}" class="text-blue-600 hover:underline font-medium">Contact Us</a>
            <span class="text-gray-300">|</span>
            <a href="{{ route('help') }}" class="text-blue-600 hover:underline font-medium">Help Center</a>
        </div>
    </div>
</div>
@endsection
