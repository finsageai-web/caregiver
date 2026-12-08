<?php

namespace Tests\Unit;

use App\Support\Phone;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PhoneTest extends TestCase
{
    public static function numbers(): array
    {
        return [
            ['01712345678', '+8801712345678'],
            ['+8801712345678', '+8801712345678'],
            ['8801912345678', '+8801912345678'],
            ['017-1234-5678', '+8801712345678'],
            ['01212345678', null], // no such operator prefix
            ['0171234567', null],
            ['', null],
        ];
    }

    #[DataProvider('numbers')]
    public function test_normalize(string $input, ?string $expected): void
    {
        $this->assertSame($expected, Phone::normalize($input));
    }
}
