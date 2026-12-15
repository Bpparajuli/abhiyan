<?php

/*
|--------------------------------------------------------------------------
| Legal page defaults (editable draft content)
|--------------------------------------------------------------------------
|
| These values are used to render the public Privacy Policy and Terms pages
| until an administrator creates/edits a matching CMS page (slug:
| privacy-policy / terms-conditions). Nothing here is a legally binding
| commitment; placeholders in [brackets] must be confirmed by the business.
|
*/

$privacyIntro = <<<'HTML'
<h1>Privacy Policy</h1>
<p><em>Last updated: [Insert date]. This document is an editable draft template and should be reviewed before publication.</em></p>
<p>This Privacy Policy explains how [Company Legal Name] ("we", "us", "our") collects, uses, stores and protects information when you use our website and travel-related services. By using this website you agree to the practices described in this policy.</p>

<h2>1. Information We Collect</h2>
<p>We collect information you voluntarily provide and limited technical information generated when you use the website.</p>
<ul>
<li>Information submitted through contact, enquiry, booking and newsletter forms (such as name, email address, phone number and message content).</li>
<li>Booking and enquiry details you provide, including travel dates, destination preferences, group size and special requests.</li>
<li>Any information you choose to send to our customer support team.</li>
<li>Basic technical information required to operate the website, such as browser type and general usage necessary for security and functionality.</li>
</ul>

<h2>2. How We Use Information</h2>
<ul>
<li>To respond to enquiries and provide customer support.</li>
<li>To process and manage booking and enquiry requests.</li>
<li>To send service-related communications you have requested.</li>
<li>To maintain the security and proper functioning of the website.</li>
<li>To comply with applicable legal obligations.</li>
</ul>

<h2>3. Communication &amp; Customer Support</h2>
<p>When you contact us, we may retain the correspondence so that we can assist you and maintain a record of your request. We will not use your contact details for unrelated marketing without an appropriate basis or your consent where required.</p>

<h2>4. Cookies &amp; Analytics</h2>
<p>This website may use cookies or similar technologies that are necessary for core functionality, such as keeping you signed in or remembering preferences. [Confirm whether any analytics, advertising or tracking tools are actually in use before publishing this section.] If analytics or tracking tools are added in future, this policy should be updated to describe them accurately.</p>

<h2>5. Third-Party Service Providers</h2>
<p>We may share limited information with service providers who help us operate the website or deliver requested services (for example, hosting providers or travel partners involved in fulfilling a booking). Such providers are expected to handle information only as necessary for the service. [List the actual third-party providers you use, if any.]</p>

<h2>6. Data Storage &amp; Security</h2>
<p>We take reasonable measures to protect the information we hold. However, no method of transmission over the internet or electronic storage is completely secure, and we cannot guarantee absolute security.</p>

<h2>7. Data Retention</h2>
<p>We retain information for as long as necessary to fulfil the purposes described in this policy, to comply with legal obligations, resolve disputes and enforce agreements. [Insert your actual retention periods where applicable.]</p>

<h2>8. Your Rights &amp; Requests</h2>
<p>Depending on your location, you may have rights to access, correct or request deletion of your personal information. To make a request, please contact us using the details below. We may need to verify your identity before acting on a request.</p>

<h2>9. Contact Information</h2>
<p>For privacy questions or requests, contact: [Company Legal Name], [Address], [Email Address], [Phone Number].</p>

<h2>10. Policy Updates</h2>
<p>We may update this policy from time to time. Changes will be posted on this page with an updated "Last updated" date. Please review this policy periodically.</p>
HTML;

$termsIntro = <<<'HTML'
<h1>Terms &amp; Conditions</h1>
<p><em>Last updated: [Insert date]. This document is an editable draft template and should be reviewed by your legal advisor before publication.</em></p>
<p>These Terms &amp; Conditions govern your use of the [Company Legal Name] website and your relationship with us in relation to travel enquiries and bookings. By using this website you agree to these terms.</p>

<h2>1. Website Usage</h2>
<p>You agree to use this website lawfully and not to interfere with its operation, security or availability. Content is provided for general information and may change without notice.</p>

<h2>2. Travel Package Descriptions</h2>
<p>Package descriptions, itineraries and inclusions are provided in good faith and are intended as an accurate representation at the time of publication. Some details may change due to operational, weather or local conditions. [Insert any specific conditions that apply to your packages.]</p>

<h2>3. Pricing &amp; Availability</h2>
<p>Prices and availability are subject to change until a booking is confirmed. Any currency, tax or price-on-request information shown on the website is indicative unless confirmed in writing. [Confirm pricing, taxes and currency policies.]</p>

<h2>4. Enquiries &amp; Bookings</h2>
<p>Submitting an enquiry does not create a binding booking. A booking is only confirmed once we have expressly confirmed it and, where applicable, received any agreed deposit or payment. [Describe your actual booking confirmation process.]</p>

<h2>5. Payment Terms</h2>
<p>Payment methods, deposit amounts, deadlines and schedules are governed by the terms agreed at booking. [Insert your actual payment terms here. Do not publish payment details until confirmed by your finance team.]</p>

<h2>6. Cancellations &amp; Refunds</h2>
<p>Cancellation and refund eligibility depends on the agreed booking terms and the policies of travel providers involved. [Insert your actual cancellation and refund policy here. Specific percentages, fees and deadlines must be confirmed by the business before publication.]</p>

<h2>7. Changes to Itineraries</h2>
<p>Itineraries may be adjusted where necessary due to weather, safety, operational requirements or circumstances beyond our control. We will endeavour to provide reasonable alternatives of comparable value where possible. [Describe your change policy.]</p>

<h2>8. Travel Documents &amp; Visa Requirements</h2>
<p>You are responsible for ensuring you hold valid travel documents, including passports, visas and any required permits, and for meeting entry requirements for your destination. Requirements vary and should be verified with the relevant authorities.</p>

<h2>9. Customer Responsibilities</h2>
<ul>
<li>Provide accurate information when making enquiries or bookings.</li>
<li>Meet all deadlines communicated to you, including document and payment deadlines.</li>
<li>Behave respectfully toward guides, partners and other travellers.</li>
<li>Follow applicable laws and safety instructions during travel.</li>
</ul>

<h2>10. Third-Party Travel Providers</h2>
<p>Some services may be delivered by independent third-party providers such as transport operators, hotels or local guides. Their own terms and conditions may apply. [Describe how third-party providers are used.]</p>

<h2>11. Liability Limitations</h2>
<p>To the extent permitted by applicable law, we are not liable for indirect or consequential losses arising from your use of the website or travel services, except where liability cannot lawfully be excluded. [Confirm this clause with your legal advisor and your jurisdiction.]</p>

<h2>12. Force Majeure</h2>
<p>We are not responsible for failure or delay caused by events beyond our reasonable control, such as natural disasters, extreme weather, strikes, civil unrest, government actions or pandemics.</p>

<h2>13. Intellectual Property</h2>
<p>The website and its content, including text, images and logos, are owned by or licensed to us and may not be reproduced without permission.</p>

<h2>14. Dispute Resolution</h2>
<p>Any disputes will be handled according to the laws of [Jurisdiction] and through the process confirmed by the business. [Insert the applicable jurisdiction and dispute resolution process after legal review.]</p>

<h2>15. Contact Information</h2>
<p>For questions about these terms, contact: [Company Legal Name], [Address], [Email Address], [Phone Number].</p>
HTML;

return [

    'privacy' => [
        'name' => 'privacy-policy',
        'title' => 'Privacy Policy',
        'seo' => [
            'meta_title' => 'Privacy Policy',
            'meta_description' => 'How we collect, use, store and protect the information you provide when using our website and travel services.',
            'meta_keywords' => 'privacy policy, data protection, personal information',
        ],
        'content' => $privacyIntro,
    ],

    'terms' => [
        'name' => 'terms-conditions',
        'title' => 'Terms & Conditions',
        'seo' => [
            'meta_title' => 'Terms & Conditions',
            'meta_description' => 'The terms and conditions that govern the use of our website and travel enquiry and booking services.',
            'meta_keywords' => 'terms and conditions, booking terms, travel terms',
        ],
        'content' => $termsIntro,
    ],

];
