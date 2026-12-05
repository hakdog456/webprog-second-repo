<?php
// ============================================
// Jurassic Bark - application email confirmation stub
//
// Free hosting (InfinityFree) has no reliable SMTP, and the repo must not
// ship real mail credentials, so this is a log-only stub:
//   - the confirmation content is composed here,
//   - "sending" means writing one line to error_log() (php://stderr /
//     the hosting account's PHP error log, visible in cPanel),
//   - upgrading later = flip EMAIL_CONFIRMATION_LOG_ONLY to false and
//     implement the real SMTP call inside email_confirmation_send().
//
// Never throws: an application must not fail because its email didn't.
// ============================================

define('EMAIL_CONFIRMATION_LOG_ONLY', true);

/**
 * Compose the plain-text confirmation for a submitted application.
 *
 * @param array $app {transactionId, petName, applicantName, applicantEmail, meetGreetDateTime, status}
 * @return string
 */
function email_confirmation_body(array $app): string
{
    $meetGreet = !empty($app['meetGreetDateTime'])
        ? date('M j, Y g:i A', strtotime($app['meetGreetDateTime']))
        : 'to be scheduled';

    $lines = [
        "Hi {$app['applicantName']},",
        '',
        "We received your adoption application for {$app['petName']}.",
        "Reference #: {$app['transactionId']}",
        "Status: {$app['status']}",
        "Meet & greet: {$meetGreet}",
        '',
        'You can follow the status any time on the My Applications page.',
        '',
        '- Jurassic Bark',
    ];
    return implode("\n", $lines);
}

/**
 * "Send" the confirmation. Log-only for now; returns true regardless so
 * callers can treat email as best-effort.
 */
function email_confirmation_send(array $app): bool
{
    $subject = "Jurassic Bark - application received (#{$app['transactionId']})";
    $body = email_confirmation_body($app);

    if (EMAIL_CONFIRMATION_LOG_ONLY) {
        // One structured line per application in the PHP error log.
        error_log("[email-stub] to={$app['applicantEmail']} subject={$subject} | "
            . str_replace("\n", ' / ', $body));
        return true;
    }

    // Future real-SMTP path lives here (PHPMailer via hosting SMTP).
    // Until credentials exist, fall back to log-only.
    error_log("[email-stub] SMTP not configured; logged instead: to={$app['applicantEmail']} subject={$subject}");
    return true;
}
