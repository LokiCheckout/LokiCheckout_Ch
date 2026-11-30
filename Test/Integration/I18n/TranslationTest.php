<?php
declare(strict_types=1);

namespace LokiCheckout\Ch\Test\Integration\I18n;

use LokiCheckout\Ch\Test\Integration\ObjectManagerTrait;
use Magento\Framework\App\Area;
use Magento\Framework\TranslateInterface;
use Magento\TestFramework\Fixture\AppArea;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class TranslationTest extends TestCase
{
    use ObjectManagerTrait;

    #[DataProvider('getTranslations')]
    public function testSwissTranslation(string $locale, string $text, string $expectedTranslation): void
    {
        $translate = $this->create(TranslateInterface::class);
        $translate->setLocale($locale);
        $translate->loadData(Area::AREA_FRONTEND, true);

        $translations = $translate->getData();
        $this->assertArrayHasKey($text, $translations, 'No '.$locale.' translation for "'.$text.'"');
        $this->assertSame($expectedTranslation, $translations[$text]);
    }

    /**
     * @return array<int, array{string, string, string}>
     */
    public static function getTranslations(): array
    {
        return [
            ['de_CH', 'Street Name', 'Strasse'],
            ['de_CH', 'Housenumber', 'Hausnummer'],
            ['de_CH', 'Addition', 'Zusatz'],
            ['de_CH', 'Postcode', 'PLZ'],
            ['de_CH', 'Canton', 'Kanton'],
            ['fr_CH', 'Street Name', 'Rue'],
            ['fr_CH', 'Housenumber', 'Numéro'],
            ['fr_CH', 'Addition', 'Complément'],
            ['fr_CH', 'Postcode', 'NPA'],
            ['it_CH', 'Street Name', 'Via'],
            ['it_CH', 'Housenumber', 'Numero civico'],
            ['it_CH', 'Addition', 'Complemento'],
            ['it_CH', 'Postcode', 'NPA'],
            ['it_CH', 'Canton', 'Cantone'],
        ];
    }
}
