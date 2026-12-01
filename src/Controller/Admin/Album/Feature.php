<?php

namespace Base\Gallery\Controller\Admin\Album;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Gallery\Controller\Admin\Crud\AlbumCrudController;
use Base\Gallery\Entity\Album;
use Symfony\Component\HttpFoundation\Response;

#[CrudAction('/{entityId}/feature', crud: AlbumCrudController::class)]
final class Feature extends AbstractCrudAction
{
    use ChangesAlbum;

    public function __invoke(string $entityId): Response
    {
        return $this->change($entityId, fn (Album $album) => $album->setFeatured(true), '@gallery.admin.album.flash.featured');
    }
}
