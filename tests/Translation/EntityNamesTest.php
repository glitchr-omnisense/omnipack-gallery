<?php

namespace Base\Gallery\Tests\Translation;

use Base\Gallery\Entity\Album;
use Base\Gallery\Entity\Photo;
use Base\Gallery\GalleryBundle;
use Base\Service\Model\EntityNouns;
use Base\Service\TranslatorInterface;
use Omnibridge\Contract\Translations;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Translation\Loader\YamlFileLoader;
use Symfony\Component\Translation\MessageCatalogue;

/**
 * The gallery's entities have a name, one and several, in each language it speaks: without it the back office printed
 * the key ("gallery.photo._singular #100") and titled its lists from the class.
 */
final class EntityNamesTest extends TestCase
{
    /** @return iterable<string, array{string, list<string>}> */
    public static function names(): iterable
    {
        yield 'fr' => ['fr', ['Album', 'Albums', 'Photo', 'Photos']];
        yield 'en' => ['en', ['Album', 'Albums', 'Photo', 'Photos']];
        yield 'de' => ['de', ['Album', 'Alben', 'Foto', 'Fotos']];
    }

    /**
     * @dataProvider names
     *
     * @param list<string> $expected
     */
    #[DataProvider('names')]
    public function testTheEntitiesAreNamed(string $locale, array $expected): void
    {
        $catalogue = (new YamlFileLoader())->load(\dirname(__DIR__, 2).'/translations/entities+intl-icu.'.$locale.'.yaml', $locale, 'entities');
        $nouns = new EntityNouns($this->translations($catalogue), EntityNouns::namespacesOf([GalleryBundle::class]));

        $names = [];
        foreach ([Album::class, Photo::class] as $entity) {
            $names[] = $nouns->entity($entity);
            $names[] = $nouns->entity($entity, null, TranslatorInterface::NOUN_PLURAL);
        }
        self::assertSame($expected, $names);
    }

    private function translations(MessageCatalogue $catalogue): Translations
    {
        return new class($catalogue) implements Translations {
            public function __construct(private readonly MessageCatalogue $catalogue)
            {
            }

            public function trans(string $id, array $parameters = [], ?string $domain = null, ?string $locale = null): string
            {
                return $this->catalogue->get($id, (string) $domain);
            }

            public function exists(string $id, ?string $domain = null, ?string $locale = null): bool
            {
                return $this->catalogue->has($id, (string) $domain);
            }
        };
    }
}
