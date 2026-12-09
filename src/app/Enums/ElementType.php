<?php

namespace App\Enums;

enum ElementType: string
{
    case Facebook = 'facebook';
    case Youtube = 'youtube';
    case Tiktok = 'tiktok';
    case Instagram = 'instagram';
    case Github = 'github';
    case Linkedin = 'linkedin';
    case Email = 'email';
    case Generic = 'generic';

    public function label(): string
    {
        return match ($this) {
            self::Facebook => 'Facebook',
            self::Youtube => 'YouTube',
            self::Tiktok => 'TikTok',
            self::Instagram => 'Instagram',
            self::Github => 'GitHub',
            self::Linkedin => 'LinkedIn',
            self::Email => 'Email',
            self::Generic => 'Generic',
        };
    }

    public function icon(): string
    {
        return 'images/icons/'.$this->value.'.svg';
    }
}
