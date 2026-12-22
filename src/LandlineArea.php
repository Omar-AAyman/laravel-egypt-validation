<?php

namespace OmarAyman\EgyptValidation;

/**
 * Egyptian landline area codes (without the trunk zero).
 */
enum LandlineArea: string
{
    case GreaterCairo = '2';
    case Alexandria = '3';
    case Qalyubia = '13';
    case Gharbia = '40';
    case Beheira = '45';
    case Matrouh = '46';
    case KafrElSheikh = '47';
    case Monufia = '48';
    case Dakahlia = '50';
    case Sharqia = '55';
    case Damietta = '57';
    case Suez = '62';
    case Ismailia = '64';
    case RedSea = '65';
    case PortSaid = '66';
    case NorthSinai = '68';
    case SouthSinai = '69';
    case BeniSuef = '82';
    case Fayoum = '84';
    case Minya = '86';
    case Asyut = '88';
    case NewValley = '92';
    case Sohag = '93';
    case Luxor = '95';
    case Qena = '96';
    case Aswan = '97';

    /**
     * Number of subscriber digits after the area code.
     */
    public function subscriberLength(): int
    {
        return $this === self::GreaterCairo ? 8 : 7;
    }

    /**
     * The governorate the area code belongs to. Greater Cairo (02) also
     * covers Giza and southern Qalyubia, so it returns Cairo.
     */
    public function governorate(): Governorate
    {
        return match ($this) {
            self::GreaterCairo => Governorate::Cairo,
            self::Alexandria => Governorate::Alexandria,
            self::Qalyubia => Governorate::Qalyubia,
            self::Gharbia => Governorate::Gharbia,
            self::Beheira => Governorate::Beheira,
            self::Matrouh => Governorate::Matrouh,
            self::KafrElSheikh => Governorate::KafrElSheikh,
            self::Monufia => Governorate::Monufia,
            self::Dakahlia => Governorate::Dakahlia,
            self::Sharqia => Governorate::Sharqia,
            self::Damietta => Governorate::Damietta,
            self::Suez => Governorate::Suez,
            self::Ismailia => Governorate::Ismailia,
            self::RedSea => Governorate::RedSea,
            self::PortSaid => Governorate::PortSaid,
            self::NorthSinai => Governorate::NorthSinai,
            self::SouthSinai => Governorate::SouthSinai,
            self::BeniSuef => Governorate::BeniSuef,
            self::Fayoum => Governorate::Fayoum,
            self::Minya => Governorate::Minya,
            self::Asyut => Governorate::Asyut,
            self::NewValley => Governorate::NewValley,
            self::Sohag => Governorate::Sohag,
            self::Luxor => Governorate::Luxor,
            self::Qena => Governorate::Qena,
            self::Aswan => Governorate::Aswan,
        };
    }
}
