<?php

namespace Base\Gallery\Tests\Entity;

use Base\Enum\ThreadState;
use Base\Gallery\Entity\Album;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Forms;

/**
 * An album published from the back office without a date is published now: its form hands the state, then the empty
 * date, which took back the one the state had given, and the list, newest first, put the album last.
 */
final class PublishedNowTest extends TestCase
{
    public function testAnAlbumPublishedWithoutADateIsPublishedNow(): void
    {
        $before = new \DateTimeImmutable('-1 minute');
        $publishedAt = $this->saved(ThreadState::PUBLISH, '')->getPublishedAt();

        self::assertNotNull($publishedAt);
        self::assertGreaterThan($before, $publishedAt);
        self::assertLessThanOrEqual(new \DateTimeImmutable(), $publishedAt);
    }

    public function testADraftHasNoDateAndADateGivenIsKept(): void
    {
        self::assertNull($this->saved(ThreadState::DRAFT, '')->getPublishedAt());
        self::assertSame('2020-05-04', $this->saved(ThreadState::PUBLISH, '2020-05-04T10:00')->getPublishedAt()?->format('Y-m-d'));
        self::assertSame('2020-05-04', $this->saved(ThreadState::DRAFT, '2020-05-04T10:00')->getPublishedAt()?->format('Y-m-d'));
    }

    /** A date taken off an album already published, and one saved without a date before. */
    public function testAPublishedAlbumNeverLosesItsDate(): void
    {
        $album = $this->saved(ThreadState::PUBLISH, '2020-05-04T10:00');

        self::assertNotNull($this->saved(ThreadState::PUBLISH, '', $album)->getPublishedAt());
        self::assertNull($this->saved(ThreadState::DRAFT, '', $album)->getPublishedAt());
    }

    /** The album once a form handed it its state, then its date, in the order of AlbumCrudController's fields. */
    private function saved(string $state, string $date, ?Album $album = null): Album
    {
        // Without its constructor, which reads its title through the kernel's localizer.
        $album ??= (new \ReflectionClass(Album::class))->newInstanceWithoutConstructor();
        $form = Forms::createFormFactory()->createBuilder(FormType::class, $album)
            ->add('state', TextType::class)
            ->add('publishedAt', DateTimeType::class, ['widget' => 'single_text', 'required' => false])
            ->getForm()
            ->submit(['state' => $state, 'publishedAt' => $date]);
        self::assertTrue($form->isSynchronized());
        self::assertSame($state, $album->getState());

        return $album;
    }
}
