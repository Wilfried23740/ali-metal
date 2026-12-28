<?php

namespace Tests\Unit;

use App\Support\WhatsAppLink;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class WhatsAppLinkTest extends TestCase
{
    #[TestWith(['600 00 00 00', 'https://wa.me/237600000000'])]
    #[TestWith(['+237 600-00-00-00', 'https://wa.me/237600000000'])]
    #[TestWith(['00237600000000', 'https://wa.me/237600000000'])]
    #[TestWith(['+33 6 00 00 00 00', 'https://wa.me/33600000000'])]
    #[TestWith(['', null])]
    #[TestWith([null, null])]
    #[TestWith(['123', null])]
    public function test_numbers_are_normalised(?string $number, ?string $expected): void
    {
        $this->assertSame($expected, WhatsAppLink::for($number));
    }

    public function test_message_is_encoded(): void
    {
        $this->assertSame('https://wa.me/237600000000?text=Bonjour%20%26%20merci', WhatsAppLink::for('600000000', 'Bonjour & merci'));
    }
}
