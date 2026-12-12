<?php

namespace Tests\Unit;

use App\Support\PhoneNumber;
use App\Support\SecureAccessToken;
use PHPUnit\Framework\TestCase;

class PhoneNumberTest extends TestCase
{
    public function test_normalize_handles_pakistan_formats(): void
    {
        $this->assertSame('3005557788', PhoneNumber::normalize('+92 300 5557788'));
        $this->assertSame('3005557788', PhoneNumber::normalize('0300-5557788'));
        $this->assertSame('3005557788', PhoneNumber::normalize('923005557788'));
    }

    public function test_incomplete_numbers_are_rejected(): void
    {
        $this->assertNull(PhoneNumber::normalize('1'));
        $this->assertNull(PhoneNumber::normalize('555'));
        $this->assertFalse(PhoneNumber::isComplete('12'));
    }

    public function test_secure_access_token_is_unguessable_length(): void
    {
        $token = SecureAccessToken::generate();

        $this->assertSame(64, strlen($token));
        $this->assertTrue(SecureAccessToken::isWellFormed($token));
        $this->assertFalse(SecureAccessToken::isWellFormed('1'));
        $this->assertFalse(SecureAccessToken::isWellFormed('APP-2026-001'));
    }
}
