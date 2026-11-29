<?php

namespace App\Services\Calls;

/**
 * Agora AccessToken2 ("007…") builder for the RTC service – a dependency-free port of
 * Agora's official RtcTokenBuilder2::buildTokenWithUid().
 */
class AgoraTokenBuilder
{
    private const SERVICE_RTC = 1;

    private const PRIV_JOIN_CHANNEL = 1;

    private const PRIV_PUBLISH_AUDIO = 2;

    private const PRIV_PUBLISH_VIDEO = 3;

    private const PRIV_PUBLISH_DATA = 4;

    public function __construct(private string $appId, private string $appCertificate) {}

    /** Publisher token for $uid in $channel, valid for $expireSeconds. */
    public function rtcToken(string $channel, int $uid, int $expireSeconds = 3600, ?int $issueTs = null, ?int $salt = null): string
    {
        $issueTs ??= time();
        $salt ??= random_int(1, 99999999);

        $privileges = [
            self::PRIV_JOIN_CHANNEL => $expireSeconds,
            self::PRIV_PUBLISH_AUDIO => $expireSeconds,
            self::PRIV_PUBLISH_VIDEO => $expireSeconds,
            self::PRIV_PUBLISH_DATA => $expireSeconds,
        ];
        ksort($privileges);
        $service = self::u16(self::SERVICE_RTC).self::mapU32($privileges).self::str($channel).self::str($uid === 0 ? '' : (string) $uid);

        $signingInfo = self::str($this->appId).self::u32($issueTs).self::u32($expireSeconds).self::u32($salt).self::u16(1).$service;

        $signing = hash_hmac('sha256', $this->appCertificate, self::u32($issueTs), true);
        $signing = hash_hmac('sha256', $signing, self::u32($salt), true);
        $signature = hash_hmac('sha256', $signingInfo, $signing, true);

        return '007'.base64_encode(zlib_encode(self::str($signature).$signingInfo, ZLIB_ENCODING_DEFLATE));
    }

    private static function u16(int $v): string
    {
        return pack('v', $v);
    }

    private static function u32(int $v): string
    {
        return pack('V', $v);
    }

    private static function str(string $s): string
    {
        return self::u16(strlen($s)).$s;
    }

    /** @param array<int, int> $m */
    private static function mapU32(array $m): string
    {
        $out = self::u16(count($m));
        foreach ($m as $k => $v) {
            $out .= self::u16($k).self::u32($v);
        }

        return $out;
    }
}
