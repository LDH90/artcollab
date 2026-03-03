<x-mail.message>
<h1>Profile Review Required</h1>

<p>Hello <strong>{{ $userName }}</strong>,</p>

<p>Thank you for submitting your {{ ucfirst($profileType) }} profile to ArtCollab. We've completed our review and have some feedback for you.</p>

<h2>Review Status</h2>

<p>Your profile submission requires some revisions. Please review the feedback below and resubmit your profile.</p>

@if($reason)
    <h2>Feedback</h2>
    <p>{!! nl2br(e($reason)) !!}</p>
@endif

<h2>Next Steps</h2>

<p>Please:</p>
<ol>
    <li>Review the feedback provided above</li>
    <li>Update your profile information</li>
    <li>Resubmit for review</li>
</ol>

<p>We're here to help! If you have any questions about this feedback or need clarification, please contact our support team.</p>

<p>
    Best regards,<br>
    <strong>The ArtCollab Team</strong>
</p>
</x-mail.message>
