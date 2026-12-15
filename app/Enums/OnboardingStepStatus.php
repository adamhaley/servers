<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TranslatesLabels;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Where a step stands. The worker picks up Pending steps, checks WaitingOnPerson ones again
 * each minute, and leaves Failed ones until someone runs them again.
 */
enum OnboardingStepStatus: string implements HasColor, HasLabel
{
    use TranslatesLabels;

    case Pending = 'pending';
    case Running = 'running';
    case WaitingOnPerson = 'waiting_on_person';
    case Done = 'done';
    case Failed = 'failed';

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'gray',
            self::Running => 'info',
            self::WaitingOnPerson => 'warning',
            self::Done => 'success',
            self::Failed => 'danger',
        };
    }
}
