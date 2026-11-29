<?php

declare(strict_types=1);

namespace AngelVilaplana\VisualSearchHyva\Test\Integration\Frontend;

use AngelVilaplana\VisualSearch\ViewModel\SearchPhoto;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Escaper;
use Magento\Framework\View\DesignInterface;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\LayoutInterface;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

#[
    AppArea('frontend'),
    AppIsolation(true),
]
class SearchPhotoTest extends TestCase
{
    private const TOKEN = 'abc123';

    public function testHyvaThemeReplacesThePhotoTemplateWithTheAlpineComponent(): void
    {
        $html = $this->renderPhoto('Hyva/default');

        $this->assertStringContainsString('x-data="initVisualSearchPhoto"', $html);
        $this->assertStringContainsString(
            Bootstrap::getObjectManager()->get(Escaper::class)->escapeJs(SearchPhoto::STORAGE_KEY_PREFIX . self::TOKEN),
            $html
        );
        $this->assertStringNotContainsString('data-mage-init', $html);
    }

    public function testLumaThemeKeepsThePhotoTemplateOfTheVisualSearchModule(): void
    {
        $html = $this->renderPhoto('Magento/luma');

        $this->assertStringContainsString('class="visual-search-photo" data-mage-init=', $html);
        $this->assertStringNotContainsString('initVisualSearchPhoto', $html);
    }

    private function renderPhoto(string $theme): string
    {
        $objectManager = Bootstrap::getObjectManager();
        $objectManager->get(DesignInterface::class)->setDesignTheme($theme, 'frontend');
        $objectManager->get(RequestInterface::class)->setParam('token', self::TOKEN);

        return $objectManager->get(LayoutInterface::class)->createBlock(Template::class, 'visual.search.photo', [
            'data' => [
                'template' => 'AngelVilaplana_VisualSearch::photo.phtml',
                'view_model' => $objectManager->get(SearchPhoto::class),
            ],
        ])->toHtml();
    }
}
