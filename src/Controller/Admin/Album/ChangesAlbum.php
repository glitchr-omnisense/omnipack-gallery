<?php

namespace Base\Gallery\Controller\Admin\Album;

use Base\Gallery\Entity\Album;
use Symfony\Component\HttpFoundation\Response;

/**
 * An album changed (published, featured or not): the change made, saved, said; then the list.
 */
trait ChangesAlbum
{
    private function change(string $entityId, callable $change, string $flash): Response
    {
        /** @var Album $album */
        $album = $this->findEntity($entityId);
        $change($album);
        $this->unitOfWork()->flush();
        $this->addFlash('success', $flash);

        return $this->redirectToIndex();
    }
}
