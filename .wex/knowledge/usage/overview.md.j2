## What it keeps

A media library. A `Entity\Media` is a file kept for itself, in a `Entity\MediaFolder` or at the root; folders nest. An entity of the application uses a media through a plain relation, and the same media may serve in several places:

```php
#[ORM\ManyToOne(targetEntity: Media::class)]
private ?Media $cover = null;

#[ORM\ManyToMany(targetEntity: Media::class)]
private Collection $attachments;
```

Deleting a media still used: a ManyToMany link goes with it (Doctrine cascades its join table); a ManyToOne fails on the foreign key unless it says `onDelete: 'SET NULL'` — whether a cover may vanish is the application's call.

## Storing

```php
$media = $storage->import($uploadedPath, 'Cover photo.png', $folder);
```

`Service\MediaStorage::import()` moves the file into the library, reads its type, its size and, for an image, its dimensions, and flushes the media. The file lies at `<storage_dir>/<two first characters of the id>/<id>.<extension>`: named after the id, so that two media never collide and nothing a person typed reaches the disk. What it was called is `getOriginalName()`; `getName()` is free to change.

```yaml
# config/packages/wexample_symfony_media.yaml
wexample_symfony_media:
    storage_dir: '%kernel.project_dir%/var/media'   # out of public/: every file goes through the access check
    thumbnail_sizes: [160, 480]                       # the only widths drawn
    view_role: ROLE_USER                              # browse, and read unless read_role says otherwise
    read_role: ~                                      # read a file not restricted; PUBLIC_ACCESS for public pictures
    manage_role: ROLE_ADMIN                           # add, rename, move, delete
```

## Description

What a file shows, for whoever cannot see it (`alt`), and the line shown under it (`caption`): the ones a page uses unless it gives its own — an image saying something else where it is placed.

```php
$media->setAlt('Share of projects late, by year')->setCaption('Source: internal survey, 2025');
```

Both are in the API's `MediaDto`; the schema.org description adds the `caption`.

## A face

Something with a face — a user, a person, a speaker — holds a picture of the library standing for it wherever it is named: `AvatarEntityTrait` and `AvatarEntityInterface`.

```php
class User extends AbstractUser implements AvatarEntityInterface
{
    use AvatarEntityTrait;
}

$user->setAvatar($media);
```

The picture deleted, the entity has no face again (`SET NULL`): the design system's avatar draws its initials. A page shows it at one of the thumbnail widths (`/_media/{id}/thumbnail/160`).

## Credit

A file someone else made carries what is owed to them — who made it, its license, where it was taken from —, given whole from one source:

```php
$media->setCredit('Jane Doe', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0', 'https://commons.wikimedia.org/wiki/File:Portrait.jpg');
```

`hasCredit()` tells a page whether to show one. The API's `MediaDto` gives the four fields; the schema.org description of a media adds `creator`, `creditText`, `license` and `acquireLicensePage`, what the engines read on an image. A file of one's own has none.

## Reading

`GET /_media/{id}` sends the file, `GET /_media/{id}/thumbnail/{width}` a webp copy drawn the first time it is asked for, at one of the configured widths, never larger than the original (GD: jpeg, png, gif, webp). Both need `MEDIA_READ`: `read_role`, or `view_role` when it is not set — a public site sets `read_role: PUBLIC_ACCESS`, its pictures read by anyone while its library stays its people's. A restricted file is read by whoever manages the library, or through a grant. A file the browser shows safely — a raster image, a PDF, a sound, a video, plain text — is sent inline; anything else, an SVG or an HTML file among them, is downloaded, and every answer is sandboxed (`Content-Security-Policy: sandbox`). `?download=1` downloads whatever it is.

`Security\MediaVoter` grants `MEDIA_VIEW`, `MEDIA_READ` and `MEDIA_MANAGE` from the configured roles, with the media or folder as subject, so that an application can add a finer voter.

## Restricted media and access grants

A media marked `restricted` (`setRestricted(true)`) is left out of the library's lists and refused to its readers: only the managers open it. Anyone else downloads it through a grant — a file sold, a private document sent to someone without an account:

```php
$grant = $mediaAccessService->grant($media, new DateTimeImmutable('+30 days'), maxUses: 5, origin: 'shop_cart_item:'.$item->getId());
$entityManager->flush();

$url = $mediaAccessService->getUrl($grant);   // absolute, signed, refused once the grant expires
```

The link (`/_media/grant/{id}`, route `media_grant`) is signed by Symfony's `UriSigner`: tampered with or past its date, it leads nowhere (404). Each download is counted on the grant, its row locked so that two downloads at once cannot both take the last one; a grant used up answers 410. `origin` tells who gave it, in the giver's words; `MediaAccessGrantRepository::findByOrigin()` finds them again.

## Browsing and arranging

`api/media/list?folder=<id>&page=&length=` lists a level of the library — its folders, then its media, by name — in the shape symfony-design-system's file explorer reads: `{ id, path, name, type: directory|file, hasChildren, size, modifiedAt }`, plus `mimeType`, `width`, `height`, `url` and `thumbnailUrl` for a media. `api/media/folder`, `rename`, `move` and `delete` arrange it, JSON only, an item named `{ type: media|folder, id }`. A folder is never moved inside itself, nor deleted while it holds anything.

symfony-media-ds draws the library and the field picking media in a form; symfony-media-demo shows both.
