@include('emails.layout', [
    'subject' => $subject,
    'company' => $company,
    'kicker' => 'Estado actualizado',
    'heading' => $heading,
    'summary' => $summary,
    'order' => $order,
    'buttonUrl' => $buttonUrl,
    'buttonLabel' => $buttonLabel,
    'bodyLines' => $bodyLines ?? [],
])
