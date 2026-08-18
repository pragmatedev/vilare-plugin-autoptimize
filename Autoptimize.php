<?php

namespace Vilare\Plugins;

use Vilare\Core\Plugins\Plugin;

class Autoptimize extends Plugin
{
    private const EXCLUDE = ['style'];

    public function __construct()
    {
        $this->setId('autoptimize');
        $this->setTitle('Autoptimize');
    }

    /**
     * @action init
     */
    public function changePlace(): void
    {
        add_filter(
            'autoptimize_filter_css_replacetag',
            function () {
                return ['</head>', 'before'];
            }
        );
        add_filter(
            'autoptimize_filter_extra_preload_inject',
            function () {
                return '</head>';
            }
        );
    }

    /**
     * @filter autoptimize_filter_js_exclude
     */
    public function excludeJS(string $exclude = ''): string
    {
        if (in_array('script', self::EXCLUDE)) {
            foreach (vilare()->blocks()->all() as $block) {
                if ($block->isPrimary()) {
                    $exclude .= ',' . "block-{$block->getId()}-script";
                }
            }
        }

        return $exclude;
    }

    /**
     * @filter autoptimize_filter_css_exclude
     */
    public function excludeCSS(string $exclude = ''): string
    {
        if (in_array('style', self::EXCLUDE)) {
            foreach (vilare()->blocks()->all() as $block) {
                if ($block->isPrimary()) {
                    $exclude .= ',' . "block-{$block->getId()}-style";
                }
            }
        }

        return $exclude;
    }
}
