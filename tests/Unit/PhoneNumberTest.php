<?php

namespace Tests\Unit;

use App\Support\PhoneNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PhoneNumberTest extends TestCase
{
    #[DataProvider('numbers')]
    public function test_it_normalises_malaysian_numbers(string $input, string $expected): void
    {
        $this->assertSame($expected, PhoneNumber::normalize($input));
    }

    public static function numbers(): array
    {
        return [
            'local with dash' => ['012-345 6789', '60123456789'],
            'international with plus' => ['+60 12-345 6789', '60123456789'],
            'already normalised' => ['60123456789', '60123456789'],
            '11-digit mobile' => ['011-2345 6789', '601123456789'],
        ];
    }

    public function test_it_validates_and_formats(): void
    {
        $this->assertTrue(PhoneNumber::isValid('012-345 6789'));
        $this->assertFalse(PhoneNumber::isValid('12345'));
        $this->assertFalse(PhoneNumber::isValid('+65 9123 4567'));
        $this->assertSame('012-345 6789', PhoneNumber::format('60123456789'));
    }
}
