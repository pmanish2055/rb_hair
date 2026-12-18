<?php

namespace App\Models\Model\SuperAdmin\Banner;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use Sluggable;
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
                'method' => function ($string, $separator = '-') {
                    $slug = \Illuminate\Support\Str::slug((string) $string, $separator);
                    return $slug !== '' ? $slug : 'hero-slide-' . time();
                },
                'onUpdate' => false,
            ]
        ];
    }
    protected $fillable=['title','subtitle','highlight_text','additional_text','hero_facts','hero_settings','content','button_text','button_link','button2_text','button2_link','image','media_type','video','display_location','status','order'];

    protected $casts = [
        'hero_facts' => 'array',
        'hero_settings' => 'array',
    ];

    public static function heroSettingsDefaults()
    {
        return [
            'title' => [
                'font_family' => 'El Messiri',
                'font_size_desktop' => 72,
                'font_size_tablet' => 58,
                'font_size_mobile' => 46,
                'font_weight' => 600,
                'line_height' => 1.05,
                'letter_spacing' => -1,
                'color' => '#ffffff',
                'highlight_color' => '#e5d19b',
                'highlight_font_family' => 'Georgia',
                'highlight_style' => 'italic',
                'highlight_weight' => 400,
                'transform' => 'none',
                'max_width' => 760,
                'margin_bottom' => 24,
            ],
            'alignment' => [
                'desktop_horizontal' => 'left',
                'desktop_vertical' => 'center',
                'desktop_text' => 'left',
                'tablet_horizontal' => 'left',
                'tablet_vertical' => 'center',
                'tablet_text' => 'left',
                'mobile_horizontal' => 'left',
                'mobile_vertical' => 'center',
                'mobile_text' => 'left',
            ],
            'layout' => [
                'mode' => 'full',
                'section_height_desktop' => 760,
                'section_height_tablet' => 680,
                'section_height_mobile' => 620,
                'min_height' => 420,
                'max_content_width' => 1220,
                'content_width_desktop' => 65,
                'content_width_tablet' => 75,
                'content_width_mobile' => 100,
                'padding_top_desktop' => 86,
                'padding_bottom_desktop' => 106,
                'padding_left_desktop' => 0,
                'padding_right_desktop' => 0,
                'padding_top_tablet' => 72,
                'padding_bottom_tablet' => 88,
                'padding_left_tablet' => 0,
                'padding_right_tablet' => 0,
                'padding_top_mobile' => 62,
                'padding_bottom_mobile' => 76,
                'padding_left_mobile' => 0,
                'padding_right_mobile' => 0,
                'background_position_desktop' => 'center 42%',
                'background_position_tablet' => 'center center',
                'background_position_mobile' => 'center center',
                'background_size' => 'cover',
                'mobile_button_layout' => 'vertical',
                'background_color' => '#25372d',
                'overlay_color' => '#0a1e15',
                'overlay_opacity' => 55,
                'border_radius' => 0,
            ],
            'buttons' => [
                'primary' => [
                    'style' => 'solid',
                    'visible' => true,
                    'background' => '#ffffff',
                    'text' => '#24362d',
                    'border' => '#ffffff',
                    'border_width' => 1,
                    'radius' => 30,
                    'font_size' => 13,
                    'font_weight' => 600,
                    'padding_y' => 15,
                    'padding_x' => 23,
                    'hover_background' => '#e5d19b',
                    'hover_text' => '#24362d',
                ],
                'secondary' => [
                    'style' => 'outline',
                    'visible' => true,
                    'background' => '#ffffff',
                    'text' => '#ffffff',
                    'border' => '#ffffff',
                    'border_width' => 1,
                    'radius' => 30,
                    'font_size' => 13,
                    'font_weight' => 600,
                    'padding_y' => 15,
                    'padding_x' => 23,
                    'hover_background' => '#ffffff',
                    'hover_text' => '#24362d',
                ],
            ],
        ];
    }

    public static function normalizedHeroSettings($settings)
    {
        $settings = is_array($settings) ? $settings : [];
        $merge = function ($defaults, $values) use (&$merge) {
            $normalized = [];
            foreach ($defaults as $key => $default) {
                if (!array_key_exists($key, $values)) {
                    $normalized[$key] = $default;
                } elseif (is_array($default)) {
                    $normalized[$key] = is_array($values[$key]) ? $merge($default, $values[$key]) : $default;
                } else {
                    $normalized[$key] = is_scalar($values[$key]) ? $values[$key] : $default;
                }
            }
            return $normalized;
        };
        return $merge(self::heroSettingsDefaults(), $settings);
    }

    public static function safeHeroUrl($value, $fallback)
    {
        $value = trim((string) $value);
        $scheme = parse_url($value, PHP_URL_SCHEME);
        return $value !== '' && (!$scheme || in_array(strtolower($scheme), ['http', 'https', 'mailto', 'tel'], true))
            ? $value
            : $fallback;
    }

    public static function heroInlineStyle($settings)
    {
        $settings = self::normalizedHeroSettings($settings);
        $title = $settings['title'];
        $layout = $settings['layout'];
        $alignment = $settings['alignment'];
        $buttons = $settings['buttons'];
        $number = function ($value, $min, $max, $default) {
            return is_numeric($value) && $value >= $min && $value <= $max ? $value : $default;
        };
        $color = function ($value, $default) {
            return is_string($value) && preg_match('/^(#[0-9a-fA-F]{6}|transparent)$/', $value) ? $value : $default;
        };
        $font = function ($value, $default) {
            return is_string($value) && preg_match('/^[A-Za-z0-9 ,\'"-]{1,60}$/', $value) ? $value : $default;
        };
        $properties = [];

        foreach (['desktop', 'tablet', 'mobile'] as $device) {
            $size = $number($title['font_size_' . $device], 12, 180, self::heroSettingsDefaults()['title']['font_size_' . $device]);
            $properties['--hero-title-size-' . $device] = $size . 'px';
            $properties['--hero-height-' . $device] = $number($layout['section_height_' . $device], 200, 1600, 620) . 'px';
            $properties['--hero-content-width-' . $device] = $number($layout['content_width_' . $device], 10, 100, 100) . '%';
            $properties['--hero-content-padding-top-' . $device] = $number($layout['padding_top_' . $device], 0, 300, 0) . 'px';
            $properties['--hero-content-padding-bottom-' . $device] = $number($layout['padding_bottom_' . $device], 0, 300, 0) . 'px';
            $properties['--hero-content-padding-left-' . $device] = $number($layout['padding_left_' . $device], 0, 200, 0) . 'px';
            $properties['--hero-content-padding-right-' . $device] = $number($layout['padding_right_' . $device], 0, 200, 0) . 'px';
            $properties['--hero-bg-position-' . $device] = in_array($layout['background_position_' . $device], ['center center', 'center 42%', 'center top', 'center bottom', 'left center', 'right center', 'left top', 'right top'], true)
                ? $layout['background_position_' . $device]
                : 'center center';
            $properties['--hero-justify-' . $device] = ['left' => 'flex-start', 'center' => 'center', 'right' => 'flex-end'][$alignment[$device . '_horizontal']] ?? 'flex-start';
            $properties['--hero-align-' . $device] = ['top' => 'flex-start', 'center' => 'center', 'bottom' => 'flex-end'][$alignment[$device . '_vertical']] ?? 'center';
            $properties['--hero-text-align-' . $device] = in_array($alignment[$device . '_text'], ['left', 'center', 'right'], true) ? $alignment[$device . '_text'] : 'left';
        }

        $background = $color($layout['background_color'], '#25372d');
        $overlay = $color($layout['overlay_color'], '#0a1e15');
        $overlayRgb = sscanf($overlay, '#%02x%02x%02x');
        $properties['--hero-title-font'] = '"' . $font($title['font_family'], 'El Messiri') . '", Georgia, serif';
        $properties['--hero-title-weight'] = in_array((string) $title['font_weight'], ['300', '400', '500', '600', '700', '800', '900'], true) ? $title['font_weight'] : 600;
        $properties['--hero-title-line-height'] = $number($title['line_height'], .7, 2.5, 1.05);
        $properties['--hero-title-letter-spacing'] = $number($title['letter_spacing'], -10, 20, -1) . 'px';
        $properties['--hero-title-color'] = $color($title['color'], '#ffffff');
        $properties['--hero-highlight-color'] = $color($title['highlight_color'], '#e5d19b');
        $properties['--hero-highlight-font'] = '"' . $font($title['highlight_font_family'], 'Georgia') . '", serif';
        $properties['--hero-highlight-style'] = in_array($title['highlight_style'], ['normal', 'italic'], true) ? $title['highlight_style'] : 'italic';
        $properties['--hero-highlight-weight'] = in_array((string) $title['highlight_weight'], ['300', '400', '500', '600', '700', '800', '900'], true) ? $title['highlight_weight'] : 400;
        $properties['--hero-title-transform'] = in_array($title['transform'], ['none', 'uppercase', 'lowercase', 'capitalize'], true) ? $title['transform'] : 'none';
        $properties['--hero-title-max-width'] = $number($title['max_width'], 100, 1200, 760) . 'px';
        $properties['--hero-title-margin-bottom'] = $number($title['margin_bottom'], 0, 120, 24) . 'px';
        $properties['--hero-max-content-width'] = $number($layout['max_content_width'], 320, 2000, 1220) . 'px';
        $properties['--hero-min-height'] = $number($layout['min_height'], 0, 1200, 420) . 'px';
        $properties['--hero-background-color'] = $background;
        $properties['--hero-overlay-rgb'] = is_array($overlayRgb) ? implode(',', $overlayRgb) : '10,30,21';
        $properties['--hero-overlay-opacity'] = $number($layout['overlay_opacity'], 0, 100, 55) / 100;
        $properties['--hero-bg-size'] = [
            'cover' => 'cover',
            'contain' => 'contain',
            'auto' => 'none',
        ][$layout['background_size']] ?? 'cover';
        $properties['--hero-border-radius'] = $number($layout['border_radius'], 0, 100, 0) . 'px';
        $properties['--hero-mobile-button-layout'] = $layout['mobile_button_layout'] === 'horizontal' ? 'row' : 'column';

        foreach (['primary', 'secondary'] as $key) {
            $button = $buttons[$key];
            $prefix = '--hero-' . $key . '-';
            foreach (['background', 'text', 'border', 'hover_background', 'hover_text'] as $field) {
                $default = self::heroSettingsDefaults()['buttons'][$key][$field];
                $properties[$prefix . str_replace('_', '-', $field)] = $color($button[$field], $default);
            }
            foreach (['border_width' => 'border-width', 'radius' => 'radius', 'font_size' => 'font-size', 'padding_y' => 'padding-y', 'padding_x' => 'padding-x'] as $field => $property) {
                $max = $field === 'font_size' ? 32 : ($field === 'padding_x' ? 60 : 80);
                $properties[$prefix . $property] = $number($button[$field], 0, $max, self::heroSettingsDefaults()['buttons'][$key][$field]) . 'px';
            }
            $properties[$prefix . 'font-weight'] = in_array((string) $button['font_weight'], ['300', '400', '500', '600', '700', '800', '900'], true) ? $button['font_weight'] : 600;
            $properties[$prefix . 'display'] = filter_var($button['visible'], FILTER_VALIDATE_BOOLEAN) ? 'inline-flex' : 'none';
            $properties[$prefix . 'style'] = in_array($button['style'], ['solid', 'outline', 'minimal'], true) ? $button['style'] : 'solid';
        }

        $declarations = [];
        foreach ($properties as $property => $value) {
            $declarations[] = $property . ':' . $value;
        }
        return implode(';', $declarations);
    }

    public static function mediaTypeOptions()
    {
        return [
            'image' => 'Image',
            'video' => 'Video',
        ];
    }

    public function getMediaTypeTextAttribute()
    {
        $type = $this->media_type ?: 'image';
        $options = self::mediaTypeOptions();
        return isset($options[$type]) ? $options[$type] : ucfirst($type);
    }

    public function getIsVideoAttribute()
    {
        return ($this->media_type ?: 'image') === 'video' && !empty($this->video);
    }

    public static function displayLocationOptions()
    {
        return [
            'home_slider' => 'Home Hero Section',
            'page_banner' => 'Inner Page Hero Banner',
        ];
    }

    public function getDisplayLocationTextAttribute()
    {
        $options = self::displayLocationOptions();
        return isset($options[$this->display_location]) ? $options[$this->display_location] : ucwords(str_replace('_', ' ', (string) $this->display_location));
    }

    protected function getStatusTextAttribute()
    {
        return  ucwords(str_replace( '_', ' ',$this->status));
    }
}
