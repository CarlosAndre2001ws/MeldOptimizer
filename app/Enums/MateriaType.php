<?php

namespace App\Enums;

enum MateriaType: String
{
    case HeavenSEye = '5664';
    case SavageAim = '5669';
    case SavageMight = '5674';
    case Quickarm = '5714';
    case Quicktongue = '5719';
    case Battledance = '5679';
    case Piety = '5629';

    public function configKey(): String
    {
        return match ($this) {
            self::HeavenSEye => 'heavens_eye',
            self::SavageAim => 'savage_aim',
            self::SavageMight => 'savage_might',
            self::Quickarm => 'quickarm',
            self::Quicktongue => 'quicktongue',
            self::Battledance => 'battledance',
            self::Piety => 'piety',
        };
    }

}
