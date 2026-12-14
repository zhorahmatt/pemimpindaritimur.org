<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class InstagramPost extends Model
{
    /** A post, reel or video link, with or without the account name in front. */
    private const LINK = '~^https?://(?:www\.|m\.)?instagram\.com/(?:[A-Za-z0-9_.]+/)?(p|reels?|tv)/([A-Za-z0-9_-]+)~i';

    protected $fillable = [
        'kind',
        'shortcode',
    ];

    protected $appends = [
        'url',
    ];

    /**
     * Reads a pasted link. Query strings such as ?img_index=1 are dropped.
     *
     * @return array{kind: string, shortcode: string}|null  null when it is not a post link
     */
    public static function parse(string $link): ?array
    {
        if (! preg_match(self::LINK, trim($link), $match)) {
            return null;
        }

        $kind = match (strtolower($match[1])) {
            'p' => 'p',
            'tv' => 'tv',
            default => 'reel',
        };

        return ['kind' => $kind, 'shortcode' => $match[2]];
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => "https://www.instagram.com/{$this->kind}/{$this->shortcode}/");
    }
}
