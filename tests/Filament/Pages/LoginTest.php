<?php

declare(strict_types=1);

namespace Tests\Filament\Pages;

use App\Filament\Pages\Auth\Login;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(Login::class)]
class LoginTest extends TestCase
{
    #[Test]
    public function it_refuses_password_sign_in_outside_local_development(): void
    {
        Livewire::test(Login::class)->call('authenticate')->assertForbidden();
    }
}
