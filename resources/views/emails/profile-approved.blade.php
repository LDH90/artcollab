<x-mail.message>
<h1>Profile Approved!</h1>

<p>Hello <strong>{{ $userName }}</strong>,</p>

<p>Great news! Your {{ ucfirst($profileType) }} profile has been successfully approved and verified. Your profile is now live on the ArtCollab platform.</p>

<h2>What's Next?</h2>

<p>You can now:</p>
<ul>
    <li>Update your profile information anytime</li>
    <li>Showcase your work to the community</li>
    <li>Collaborate with other community members</li>
    <li>Access exclusive community features</li>
</ul>

<p>If you have any questions or need assistance, please don't hesitate to reach out to our support team.</p>

<p>Thank you for being part of the ArtCollab community!</p>

<p>
    Best regards,<br>
    <strong>The ArtCollab Team</strong>
</p>
</x-mail.message>
