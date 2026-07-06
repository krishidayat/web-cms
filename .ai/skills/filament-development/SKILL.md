---
name: filament-development
description: Build and manage Filament v3 admin panel resources, pages, widgets, and custom forms for the KbrBaik multi-station CMS.
---

# Filament Development (KbrBaik)

## When to use this skill
Use this skill when creating or modifying Filament v3 resources, custom pages, forms, tables, or widgets in the admin panel (`/admin`).

## Project Conventions

### Resource Structure
Every resource follows this directory pattern under `app/Filament/Resources/{Name}/`:
- `{Name}Resource.php` — resource class
- `Schemas/{Name}Form.php` — form schema (optional, some inline)
- `Tables/{Name}Table.php` — table configuration (optional, some inline)
- `Pages/List{Name}.php` — list page
- `Pages/Create{Name}.php` — create page
- `Pages/Edit{Name}.php` — edit page
- `Pages/Manage{Name}.php` — for single-page manage resources (used by Studio, Community, CommunityProject, RencanaKerja)

### Station Scoping
All resources scope queries to the current station:
```php
->modifyQueryUsing(fn (Builder $query) => $query->where('station_id', request('station')->id))
```
Or use a `ModifyQuery` action:
```php
use Filament\Tables\Actions\ModifyQuery;
ModifyQuery::using(fn (Builder $query) => $query->whereBelongsTo(request('station')))
```

### Form Conventions
- Use `Schemas/{Name}Form.php` extending a base form class with `public static function make(): array`
- Import `station()` helper instead of `request('station')` when possible
- Key field types: `TextInput`, `Select`, `RichEditor`, `FileUpload`, `Toggle`, `DateTimePicker`, `Textarea`, `KeyValue`
- Use `Repeater` for relationships (e.g., gallery items on events)
- Media uploads stored in `storage/app/public/{station_slug}/`

### Table Conventions
- Use `Tables/{Name}Table.php` extending a base table class
- Columns: `TextColumn`, `ImageColumn`, `ToggleColumn`, `BadgeColumn`
- Actions: `EditAction`, `DeleteAction`, custom `Action` groups
- Use `->searchable()` and `->sortable()` on text columns

### Panel Provider
Configured in `App\Providers\Filament\AdminPanelProvider`:
- Resources grouped by station: `mainResources()`, `suaraResources()`, `pojokResources()`
- Custom middleware: `ResolveStation`
- Navigation items for gallery, music, radio, and DJ studio

### Custom Pages
- Pages in `app/Filament/Pages/` for non-CRUD features
- Current: `ManageRelay` (relay station management), `ImportInstagram` (Instagram content import)

### Common Patterns
- Resources use `NavigationGroup` based on station type
- `NavigationBadge` for counts
- Use `->columnSpanFull()` for wide fields
- Use `->hiddenLabel()` + `->helperText()` for compact forms
- Relationship managers for nested resources (e.g., events on gallery items)
- All non-standard table/filter logic: use `QueryBuilder` and `Eloquent` constraints

### Packages
- filament/filament v3
- filament/actions, filament/forms, filament/tables, filament/widgets, filament/infolists, filament/support, filament/notifications
- intervention/image-laravel v4 for image processing
- blade-ui-kit/blade-heroicons, blade-ui-kit/blade-icons
