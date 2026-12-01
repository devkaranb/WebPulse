<?php

namespace App\Services;

use RuntimeException;

class TlsCertificateInspector
{
    public function __construct(private readonly UrlGuard $guard) {}

    /**
     * @return array{valid: bool, valid_from: int, valid_to: int}
     */
    public function inspect(string $url): array
    {
        $parts = parse_url($url);
        $host = strtolower((string) ($parts['host'] ?? ''));
        if ($host === '') {
            throw new RuntimeException('The website host is unavailable for TLS inspection.');
        }

        $safeUrl = $this->guard->inspect('https://'.$host.'/');
        try {
            $certificate = $this->openSocket($safeUrl, true);

            return ['valid' => true, ...$this->certificateDates($certificate)];
        } catch (RuntimeException $verifiedConnectionFailure) {
            try {
                $certificate = $this->openSocket($safeUrl, false);
            } catch (\Throwable) {
                throw $verifiedConnectionFailure;
            }

            $dates = $this->certificateDates($certificate);
            $trusted = openssl_x509_checkpurpose($certificate, X509_PURPOSE_SSL_SERVER);
            $hostnameMatches = openssl_x509_check_host($certificate, $safeUrl->host);
            $currentlyValid = $dates['valid_from'] <= now()->timestamp && $dates['valid_to'] >= now()->timestamp;

            return [
                ...$dates,
                'valid' => ($trusted === true || $trusted === 1) && $hostnameMatches && $currentlyValid,
            ];
        }
    }

    private function openSocket(SafeUrl $safeUrl, bool $verify): \OpenSSLCertificate
    {
        $address = $safeUrl->addresses[0];
        $socketAddress = str_contains($address, ':') ? '['.$address.']' : $address;
        $sslContext = stream_context_create([
            'ssl' => [
                'verify_peer' => $verify,
                'verify_peer_name' => $verify,
                'peer_name' => $safeUrl->host,
                'SNI_enabled' => true,
                'capture_peer_cert' => true,
                'allow_self_signed' => ! $verify,
            ],
        ]);
        $timeout = (float) config('webpulse.scan.tls_timeout_seconds', 5);
        $socket = @stream_socket_client(
            'tls://'.$socketAddress.':'.$safeUrl->port,
            $errorCode,
            $errorMessage,
            $timeout,
            STREAM_CLIENT_CONNECT,
            $sslContext,
        );

        if ($socket === false) {
            throw new RuntimeException('The TLS certificate could not be verified.');
        }

        try {
            $certificate = stream_context_get_params($socket)['options']['ssl']['peer_certificate'] ?? null;
            if (! $certificate instanceof \OpenSSLCertificate) {
                throw new RuntimeException('The TLS certificate details were unavailable.');
            }

            return $certificate;
        } finally {
            fclose($socket);
        }
    }

    /**
     * @return array{valid_from: int, valid_to: int}
     */
    private function certificateDates(\OpenSSLCertificate $certificate): array
    {
        $details = openssl_x509_parse($certificate);
        if (! is_array($details)) {
            throw new RuntimeException('The TLS certificate could not be parsed.');
        }

        $validFrom = $details['validFrom_time_t'] ?? null;
        $validTo = $details['validTo_time_t'] ?? null;
        if (! is_int($validFrom) || ! is_int($validTo)) {
            throw new RuntimeException('The TLS certificate validity dates were unavailable.');
        }

        return [
            'valid_from' => $validFrom,
            'valid_to' => $validTo,
        ];
    }
}
