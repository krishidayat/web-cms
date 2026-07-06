---
name: kbrbaik-core
description: Core KbrBaik multi-station Laravel architecture — domain-based station resolution, community/studio system, content management, and API conventions.
---

# KbrBaik Core Conventions

## When to use this skill
Use this skill when working with core architecture: multi-station routing, models, API endpoints, Blade views, community/studio system, content types, or general project conventions.

## Multi-Station Architecture

### Station Resolution
Every request resolves the active `Station` model from the HTTP host via middleware `ResolveStation`:
```php
$station = station();  // global helper, returns App\Models\Station
// or
request('station')      // from middleware
// or
app('currentStation')   // from container binding
```

Three stations:
| Slug | Domain | Name |
|---|---|---|
| kbrbaik | kbrbaik.live | Radio Kabar Baik |
| suara-pgiw-jabar | suara.kbrbaik.live | Suara PGIW Jabar |
| pojok | pojok.kbrbaik.live | Pojok Community Radio |

### Models
All content models `belongsTo Station`. Key models:
- Station, User, Community, Studio, DJ
- Post, Category, Event, GalleryItem, MediaItem
- AudioTrack, Playlist, PlaylistItem, Schedule, Episode
- RelaySource, RelayLog, LiveStream, PlayoutLog
- Training, Testimonial, Statistic, SocialLink
- CommunityProject, CommunityProjectMember, CommunityMember
- Invitation, HermesCommand, RencanaKerja

### Content Types

**Posts** (`Post` model):
- Groups via Category hierarchy: suara, kbrbaik, bidang, media
- Supports `body_format` (markdown), media fields, `source_url`, `article_sections`
- Created by Studio members (via API) or admin (via Filament)

**Events** (`Event` model, displayed as "Agenda"):
- Multi-source aggregation (`/agenda/type/{type}`, `/agenda/source/{source}`)
- Has pivot with GalleryItem (event_gallery_items)

**Gallery** (`GalleryItem` model):
- Supports direct upload + Unsplash import
- Associated with Events via pivot

**Media** (`MediaItem` model):
- YouTube/Social media embeds with `embed_url` accessor

### API Conventions (`routes/api.php`)
All public (no auth), station-filtered by domain:
```php
$station = Station::where('domain', request()->getHost())->first();
```
Key endpoints:
- `POST /posts` — create post (from studio)
- `GET /posts/{category?}` — list posts
- `GET /categories/bidang/{parent?}` — category tree
- `GET /agenda` — agenda listing
- `POST /autopost` — public content submission
- `POST /studio/submit` — studio content submission
- `GET /wiki/search` — wiki search
- `GET /studios` — studio listing

### Route Groups (web.php)
- `/manage/*` (auth, prefix `studio.*`) — Studio Manager
- `/kredensi/*` — Community credential system
- `/galeri/*` — Gallery (auth for upload)
- `/komunitas/*` — Community pages
- `/studio/*` — Studio pages

### Views
Layouts:
- `layouts/app.blade.php` — default (KbrBaik theme)
- `layouts/suara.blade.php` — SuaraPGIW theme

KbrBaik-specific views are prefixed `kbrbaik-` (kbrbaik-blog, kbrbaik-studio, etc.)
Views use Alpine.js for interactivity, Tailwind CSS for styling.

### Community & Studio System
- **Community** → has Members + Projects + Studios
- **Studio** → belongs to Community + Station, has Users, Episodes, Posts
- **Invitation** → manages access (communities and studios)
- **Projects** → community projects with members, linked to Posts/Episodes

### Helpers
- `station()` — returns current Station (from container or domain)
- `CalendarHelper` — generates calendar weeks

### Queue & Broadcasting
- Laravel Reverb (WebSocket, port 8080) for real-time
- Queue worker for async tasks

### Key Artisan Commands
- `php artisan rss:import-media` — RSS media import
- `php artisan import:podcast-rss` — podcast RSS import

### Deployments
- VPS: kbrbaik.live@ubuntu
- Project path: `/var/www/kbrbaik-api`
- Nginx proxy, PHP 8.3, PostgreSQL, Redis
- Supervisor for queue worker
