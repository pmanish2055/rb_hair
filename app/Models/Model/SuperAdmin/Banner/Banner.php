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
                'position' => 'middle-left',
                'position_tablet' => '',
                'position_mobile' => '',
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
                'gradient_enabled' => false,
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

    /**
     * Client-friendly heading style presets. Each preset maps onto the
     * existing title settings keys, so saved slides keep working unchanged.
     */
    public static function heroFontStylePresets()
    {
        return [
            'elegant' => [
                'label' => 'Elegant Serif',
                'font_family' => 'El Messiri',
                'font_weight' => 600,
                'highlight_font_family' => 'Georgia',
                'highlight_weight' => 400,
                'highlight_style' => 'italic',
                'transform' => 'none',
            ],
            'classic' => [
                'label' => 'Classic Serif',
                'font_family' => 'Playfair Display',
                'font_weight' => 600,
                'highlight_font_family' => 'Playfair Display',
                'highlight_weight' => 500,
                'highlight_style' => 'italic',
                'transform' => 'none',
            ],
            'modern' => [
                'label' => 'Modern Clean',
                'font_family' => 'Poppins',
                'font_weight' => 600,
                'highlight_font_family' => 'Poppins',
                'highlight_weight' => 600,
                'highlight_style' => 'normal',
                'transform' => 'none',
            ],
            'bold' => [
                'label' => 'Bold Modern',
                'font_family' => 'Poppins',
                'font_weight' => 700,
                'highlight_font_family' => 'Poppins',
                'highlight_weight' => 700,
                'highlight_style' => 'normal',
                'transform' => 'none',
            ],
        ];
    }

    /**
     * Heading size presets (desktop / tablet / mobile are scaled together so
     * clients never set device sizes individually).
     */
    public static function heroSizePresets()
    {
        return [
            'small' => ['label' => 'Small', 'desktop' => 48, 'tablet' => 40, 'mobile' => 34],
            'medium' => ['label' => 'Medium', 'desktop' => 60, 'tablet' => 48, 'mobile' => 38],
            'large' => ['label' => 'Large', 'desktop' => 72, 'tablet' => 58, 'mobile' => 46],
            'extra-large' => ['label' => 'Extra large', 'desktop' => 88, 'tablet' => 68, 'mobile' => 52],
        ];
    }

    /**
     * Photo shade presets replacing raw overlay opacity: how strongly the
     * photo is darkened so text stays readable.
     */
    public static function heroShadePresets()
    {
        return [
            'none' => ['label' => 'No shade', 'opacity' => 0],
            'light' => ['label' => 'Light shade', 'opacity' => 35],
            'medium' => ['label' => 'Medium shade', 'opacity' => 55],
            'dark' => ['label' => 'Dark shade', 'opacity' => 75],
        ];
    }

    /** Detect which preset (if any) matches a set of title settings. */
    public static function heroFontStylePresetFor(array $title)
    {
        foreach (self::heroFontStylePresets() as $key => $preset) {
            $matches = (string) ($title['font_family'] ?? '') === $preset['font_family']
                && (string) ($title['font_weight'] ?? '') === (string) $preset['font_weight']
                && (string) ($title['highlight_font_family'] ?? '') === $preset['highlight_font_family']
                && (string) ($title['highlight_weight'] ?? '') === (string) $preset['highlight_weight']
                && (string) ($title['highlight_style'] ?? '') === $preset['highlight_style']
                && (string) ($title['transform'] ?? '') === $preset['transform'];
            if ($matches) {
                return $key;
            }
        }
        return 'custom';
    }

    public static function heroSizePresetFor(array $title)
    {
        foreach (self::heroSizePresets() as $key => $preset) {
            if ((int) ($title['font_size_desktop'] ?? 0) === $preset['desktop']
                && (int) ($title['font_size_tablet'] ?? 0) === $preset['tablet']
                && (int) ($title['font_size_mobile'] ?? 0) === $preset['mobile']) {
                return $key;
            }
        }
        return 'custom';
    }

    public static function heroShadePresetFor($opacity)
    {
        foreach (self::heroShadePresets() as $key => $preset) {
            if ((int) $opacity === $preset['opacity']) {
                return $key;
            }
        }
        return 'custom';
    }

    public static function heroPositionOptions()
    {
        return [
            'top-left' => 'Top Left',
            'top-center' => 'Top Center',
            'top-right' => 'Top Right',
            'middle-left' => 'Middle Left',
            'center' => 'Center',
            'middle-right' => 'Middle Right',
            'bottom-left' => 'Bottom Left',
            'bottom-center' => 'Bottom Center',
            'bottom-right' => 'Bottom Right',
        ];
    }

    public static function heroPositionParts($position)
    {
        $map = [
            'top-left' => ['left', 'top'],
            'top-center' => ['center', 'top'],
            'top-right' => ['right', 'top'],
            'middle-left' => ['left', 'center'],
            'center' => ['center', 'center'],
            'middle-right' => ['right', 'center'],
            'bottom-left' => ['left', 'bottom'],
            'bottom-center' => ['center', 'bottom'],
            'bottom-right' => ['right', 'bottom'],
        ];
        return $map[$position] ?? null;
    }

    public static function heroPositionFromLegacy($horizontal, $vertical)
    {
        $horizontal = in_array($horizontal, ['left', 'center', 'right'], true) ? $horizontal : 'left';
        $vertical = in_array($vertical, ['top', 'center', 'bottom'], true) ? $vertical : 'center';
        if ($horizontal === 'center' && $vertical === 'center') {
            return 'center';
        }
        $row = $vertical === 'top' ? 'top' : ($vertical === 'bottom' ? 'bottom' : 'middle');
        return $row . '-' . $horizontal;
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
        $normalized = $merge(self::heroSettingsDefaults(), $settings);
        $rawAlignment = isset($settings['alignment']) && is_array($settings['alignment']) ? $settings['alignment'] : [];

        // Resolve the simplified 9-point text position into the legacy
        // horizontal/vertical/text keys the frontend CSS consumes. When a
        // position is absent in the raw input (e.g. slides saved before the
        // position dropdown existed), derive it from the legacy keys so
        // their current placement is preserved exactly. An empty
        // tablet/mobile position means "same as desktop".
        $positions = ['desktop' => 'position', 'tablet' => 'position_tablet', 'mobile' => 'position_mobile'];
        foreach ($positions as $device => $positionKey) {
            $position = $rawAlignment[$positionKey] ?? null;
            $hasLegacy = isset($rawAlignment[$device . '_horizontal'])
                || isset($rawAlignment[$device . '_vertical'])
                || isset($rawAlignment[$device . '_text']);
            if ($device !== 'desktop' && array_key_exists($positionKey, $rawAlignment) && ($position === '' || $position === null)) {
                // Explicit "same as desktop" for tablet/mobile. Checked first
                // so re-normalizing saved settings keeps the inherit marker.
                $normalized['alignment'][$positionKey] = '';
                foreach (['horizontal', 'vertical', 'text'] as $axis) {
                    $normalized['alignment'][$device . '_' . $axis] = $normalized['alignment']['desktop_' . $axis];
                }
            } elseif (!$hasLegacy && is_string($position) && $position !== '' && self::heroPositionParts($position)) {
                // Simplified form submission: position only, derive the axes.
                [$horizontal, $vertical] = self::heroPositionParts($position);
                $normalized['alignment'][$device . '_horizontal'] = $horizontal;
                $normalized['alignment'][$device . '_vertical'] = $vertical;
                $normalized['alignment'][$device . '_text'] = $horizontal;
                $normalized['alignment'][$positionKey] = $position;
            } elseif ($hasLegacy) {
                // Legacy axes explicitly supplied (saved slides / re-normalization):
                // keep them exactly and mirror them into the position value.
                $normalized['alignment'][$positionKey] = self::heroPositionFromLegacy(
                    $normalized['alignment'][$device . '_horizontal'],
                    $normalized['alignment'][$device . '_vertical']
                );
            } elseif ($device !== 'desktop') {
                $normalized['alignment'][$positionKey] = '';
                foreach (['horizontal', 'vertical', 'text'] as $axis) {
                    $normalized['alignment'][$device . '_' . $axis] = $normalized['alignment']['desktop_' . $axis];
                }
            } else {
                $normalized['alignment'][$positionKey] = self::heroPositionFromLegacy(
                    $normalized['alignment']['desktop_horizontal'],
                    $normalized['alignment']['desktop_vertical']
                );
            }
        }

        // Gradient/shade over the photo is opt-in (default off, so no overlay
        // is applied unless the admin enables it). Slides saved before this
        // toggle existed have an explicit overlay_opacity but no
        // gradient_enabled key: derive enabled from that saved strength so
        // their chosen shade is preserved until the admin changes it.
        $rawLayout = isset($settings['layout']) && is_array($settings['layout']) ? $settings['layout'] : [];
        if (!array_key_exists('gradient_enabled', $rawLayout) && array_key_exists('overlay_opacity', $rawLayout)) {
            $normalized['layout']['gradient_enabled'] = (float) $rawLayout['overlay_opacity'] > 0;
        }
        $normalized['layout']['gradient_enabled'] = filter_var($normalized['layout']['gradient_enabled'], FILTER_VALIDATE_BOOLEAN);

        return $normalized;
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
        $gradientEnabled = filter_var($settings['layout']['gradient_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $properties['--hero-overlay-opacity'] = $gradientEnabled ? $number($layout['overlay_opacity'], 0, 100, 55) / 100 : 0;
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
