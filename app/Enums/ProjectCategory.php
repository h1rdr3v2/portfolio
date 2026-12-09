<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ProjectCategory: string implements HasLabel
{
    case Mobile = 'mobile';
    case Website = 'website';
    case Bot = 'bot';
    case Api = 'api';

    public function getLabel(): string
    {
        return match ($this) {
            self::Mobile => 'Mobile app',
            self::Website => 'Website',
            self::Bot => 'Chatbot',
            self::Api => 'API',
        };
    }

    /** What a group of these is called, for the filter on the work page. */
    public function getPluralLabel(): string
    {
        return match ($this) {
            self::Mobile => 'Mobile apps',
            self::Website => 'Websites',
            self::Bot => 'Chatbots',
            self::Api => 'APIs',
        };
    }
}
