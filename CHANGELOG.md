# Changelog

## Unreleased

- **Fixed:** an album published without a date is published now. The back office's form hands the state, then the empty
  date, which took back the one the state had given: the list, newest first, put such an album after every other. An
  album already saved that way gets its date the next time it is saved.
- **Fixed:** the album and the photograph have their names, one and several, in French, English and German
  (`entities`): the photographs of an album's form printed the key `gallery.photo._singular`, and the back office's
  lists were titled from the class, "Photo". An application's own class of album names itself in its `entities`.

## [3.0.0]

Doctrine is the site's choice: the bundle requires no Doctrine package and runs on omnibridge/eloquent as on
omnibridge/doctrine (omnisense/omnibase 7.2, omnibridge/symfony 3.2).

### Changed

- The albums' actions are pages of their own (omnipack/admin 2.2's `#[CrudAction]`): `Controller\Admin\Album\Publish`,
  `Unpublish`, `Feature`, `Unfeature` (`ChangesAlbum`). Routes, addresses, tokens and permissions unchanged;
  omnipack/admin older than 2.2 conflicts.
- `doctrine/orm`, `doctrine/doctrine-bundle` and `symfony/doctrine-bridge` leave `require` (they stay in
  `require-dev` for the Doctrine half of the suite). A site on Doctrine requires them itself, with
  `omnibridge/doctrine`; one on Eloquent requires `omnibridge/eloquent`. `doctrine/collections` (the entities'
  collections, no ORM) is required; `omnisense/omnibase` `^7.2`, `omnibridge/symfony` `^3.2`.
- The back office's photo chooses its album with omnibase's `SelectType` in place of Symfony's `EntityType`.
- Tested without Doctrine: `tests/WithoutDoctrineTest` boots the bundle on `Base\Testing\PackageKernel`, Doctrine's
  namespaces absent, makes the schema with `omnibridge:schema:create` and writes and reads through its repositories.

## 2.0.0

omnibase/gallery: albums of photos for an omnibase site - published, featured, by taxon and tag, their neighbours, a sitemap - on omnisense/omnibase 7.0's agnostic repositories (the finder language); an application's album class extends Album and its repository AlbumRepository.
