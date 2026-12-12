<?php

declare(strict_types=1);

namespace Tests\Http;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

#[CoversNothing]
class LegacyRedirectTest extends TestCase
{
    #[Test]
    #[TestWith(['/index.html', '/'])]
    #[TestWith(['/services.html', '/services/'])]
    #[TestWith(['/about.html', '/about/'])]
    #[TestWith(['/contact.html', '/contact/'])]
    public function it_redirects_the_old_static_pages(string $old, string $new): void
    {
        $this->get($old)->assertStatus(301)->assertRedirect($new);
    }
}
