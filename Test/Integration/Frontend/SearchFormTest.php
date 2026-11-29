<?php

declare(strict_types=1);

namespace AngelVilaplana\VisualSearchHyva\Test\Integration\Frontend;

use Magento\Framework\View\DesignInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\Config;
use Magento\TestFramework\TestCase\AbstractController;

#[
    AppArea('frontend'),
    AppIsolation(true),
]
class SearchFormTest extends AbstractController
{
    private const HYVA_COMPONENT = 'x-data="initVisualSearchForm"';
    private const LUMA_COMPONENT = 'class="visual-search" data-mage-init=';

    #[Config('visual_search/general/enabled', '1', ScopeInterface::SCOPE_STORE)]
    public function testHyvaThemeRendersTheAlpineComponentInsideTheSearchForm(): void
    {
        $this->useTheme('Hyva/default');

        $this->dispatch('/');
        $html = $this->getResponse()->getBody();

        $this->assertStringContainsString(self::HYVA_COMPONENT, $html);
        $this->assertStringContainsString('x-teleport="#search_mini_form .input-group"', $html);
        $this->assertStringNotContainsString(self::LUMA_COMPONENT, $html);
    }

    #[Config('visual_search/general/enabled', '0', ScopeInterface::SCOPE_STORE)]
    public function testHyvaThemeRendersNothingWhenVisualSearchIsDisabled(): void
    {
        $this->useTheme('Hyva/default');

        $this->dispatch('/');

        $this->assertStringNotContainsString(self::HYVA_COMPONENT, $this->getResponse()->getBody());
    }

    #[Config('visual_search/general/enabled', '1', ScopeInterface::SCOPE_STORE)]
    public function testLumaThemeKeepsTheRequireJsComponent(): void
    {
        $this->useTheme('Magento/luma');

        $this->dispatch('/');
        $html = $this->getResponse()->getBody();

        $this->assertStringContainsString(self::LUMA_COMPONENT, $html);
        $this->assertStringNotContainsString(self::HYVA_COMPONENT, $html);
    }

    private function useTheme(string $theme): void
    {
        $this->_objectManager->get(DesignInterface::class)->setDesignTheme($theme, 'frontend');
    }
}
