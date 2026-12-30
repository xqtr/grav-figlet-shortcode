<?php
namespace Grav\Plugin\Shortcodes;

use Thunder\Shortcode\Shortcode\ShortcodeInterface;
use Bolk\TextFiglet\Figlet;

class FigletShortcode extends Shortcode
{
    public function init(): void
    {
        $this->shortcode->getHandlers()->add('figlet', function (ShortcodeInterface $sc) {
            $font = $sc->getParameter('font', 'standard');
	    $color = $sc->getParameter('color', null);
	    $style = $color ? ' style="color:' . htmlspecialchars($color) . ';"' : ' style="color: inherit;"';			
            $content = $sc->getContent();

            if (empty($content)) {
                return '';
            }

            try {
                $figlet = new Figlet();

		$pluginFontDir = __DIR__ . '/../fonts/';
		$fontFile = $pluginFontDir . $font . '.flf';

		if (file_exists($fontFile)) {
		    $figlet->loadFont($fontFile);
		} else {
		    // Fallback to bundled fonts
		    $figlet->loadFont($font . '.flf');
		}

                $rendered = $figlet->render($content);
		
		return '<pre class="figlet-output"' . $style . '>' . htmlspecialchars($rendered) . '</pre>';
            } catch (\Exception $e) {
                return '<pre class="figlet-error">Figlet error: ' . htmlspecialchars($e->getMessage()) . '</pre>';
            }
        });
    }
}
