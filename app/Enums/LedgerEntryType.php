<?php

namespace App\Enums;

enum LedgerEntryType: string
{
    case Experience = 'experience';
    case Project = 'project';
    case Education = 'education';
    case Certification = 'certification';
    case Achievement = 'achievement';
    case Skill = 'skill';
    case Interest = 'interest';
    case Sabbatical = 'sabbatical';

    public function label(): string
    {
        return match ($this) {
            self::Experience => __('Work experience'),
            self::Project => __('Project'),
            self::Education => __('Education'),
            self::Certification => __('Certification'),
            self::Achievement => __('Achievement'),
            self::Skill => __('Skill'),
            self::Interest => __('Interest'),
            self::Sabbatical => __('Sabbatical'),
        };
    }

    /**
     * Whether the entry is about the person rather than their work history. Personal entries only reach a
     * document when its personal touch allows it.
     */
    public function isPersonal(): bool
    {
        return in_array($this, [self::Interest, self::Sabbatical], true);
    }

    /**
     * @return list<self>
     */
    public static function personal(): array
    {
        return array_values(array_filter(self::cases(), fn (self $type) => $type->isPersonal()));
    }
}
