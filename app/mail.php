<?php
declare(strict_types=1);
// Email through Resend (https://resend.com/docs/api-reference/emails/send-email).

/** Sends one email. $key stops the same email from going out twice. False when it was not accepted. */
function send_mail(string $to, string $subject, string $html, string $key, ?string $replyTo = null): bool {
    $secret = env('RESEND_API_KEY');
    if (!$secret) { return false; }
    $body = ['from' => env('MAIL_FROM') ?? 'TAPFLY <onboarding@resend.dev>', 'to' => [$to], 'subject' => $subject, 'html' => $html];
    if ($replyTo) { $body['reply_to'] = [$replyTo]; }
    $c = curl_init('https://api.resend.com/emails');
    curl_setopt_array($c, [
        CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_TIMEOUT => 8,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $secret, 'Content-Type: application/json', 'Idempotency-Key: ' . $key, 'User-Agent: tapfly'],
        CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
    ]);
    curl_exec($c);
    $code = curl_getinfo($c, CURLINFO_RESPONSE_CODE);
    if ($code < 200 || $code > 299) { error_log('email not sent, Resend status ' . $code); } // no address in the log
    return $code >= 200 && $code <= 299;
}

/** Simple email body. $html is ready HTML; label and link are escaped here. */
function mail_body(string $title, string $html, ?string $label = null, ?string $link = null): string {
    return '<!DOCTYPE html><meta charset="utf-8"><div style="max-width:560px;margin:0 auto;padding:32px 24px;background:#f0efeb;color:#14171c;font:17px/1.55 Arial,sans-serif">'
        . '<p style="margin:0 0 24px;font-weight:bold;letter-spacing:.02em">TAPFLY</p><h1 style="margin:0 0 16px;font-size:26px;line-height:1.2">' . e($title) . '</h1>' . $html
        . ($link ? '<p style="margin:28px 0"><a href="' . e($link) . '" style="display:inline-block;padding:14px 22px;background:#1d3a9e;color:#fff;font-weight:bold;text-decoration:none">' . e($label) . '</a></p><p style="font-size:14px;color:#444c56;word-break:break-all">' . e($link) . '</p>' : '')
        . '</div>';
}
