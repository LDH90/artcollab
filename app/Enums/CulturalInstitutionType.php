<?php

namespace App\Enums;

enum CulturalInstitutionType: string
{
    case ART_GALLERY = 'art_gallery';
    case MUSEUM = 'museum';
    case THEATRE = 'theatre';
    case OPERA_HOUSE = 'opera_house';
    case CULTURAL_CENTER = 'cultural_center';
    case LIBRARY = 'library';
    case ARCHIVE = 'archive';
    case CINEMATHEQUE = 'cinematheque';
    case FILM_INSTITUTE = 'film_institute';
    case MUSIC_CONSERVATORY = 'music_conservatory';
    case PHILHARMONIC_ORCHESTRA = 'philharmonic_orchestra';
    case HERITAGE_FOUNDATION = 'heritage_foundation';
    case ARTIST_RUN_SPACE = 'artist_run_space';
    case CULTURAL_FOUNDATION = 'cultural_foundation';
    case EXHIBITION_SPACE = 'exhibition_space';

    public function label(): string
    {
        return match($this) {
            self::ART_GALLERY => 'Art Gallery',
            self::MUSEUM => 'Museum',
            self::THEATRE => 'Theatre',
            self::OPERA_HOUSE => 'Opera House',
            self::CULTURAL_CENTER => 'Cultural Center',
            self::LIBRARY => 'Library',
            self::ARCHIVE => 'Archive',
            self::CINEMATHEQUE => 'Cinematheque',
            self::FILM_INSTITUTE => 'Film Institute',
            self::MUSIC_CONSERVATORY => 'Music Conservatory',
            self::PHILHARMONIC_ORCHESTRA => 'Philharmonic Orchestra',
            self::HERITAGE_FOUNDATION => 'Heritage Foundation',
            self::ARTIST_RUN_SPACE => 'Artist-Run Space',
            self::CULTURAL_FOUNDATION => 'Cultural Foundation',
            self::EXHIBITION_SPACE => 'Exhibition Space',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->toArray();
    }
}