# Live Badge Updates Documentation

## Overview

This implementation enables **real-time badge count updates** in the Filament admin panel for Community resources (Artists, Partners, ServiceProviders, EventOrganizers, Brands, CulturalInstitutions) without requiring page refreshes.

## How It Works

### Architecture

1. **API Endpoint** (`BadgeController@getUnverifiedCounts`)
   - Located: `app/Http/Controllers/BadgeController.php`
   - Route: `GET /api/badges/unverified-counts`
   - Returns JSON counts of unverified records for each Community resource

2. **Badge Updater Script** (`live-badge-updater.blade.php`)
   - Alpine.js component that polls the API every 30 seconds
   - Dynamically updates badge elements in the sidebar navigation
   - No page reload required

3. **AdminPanelProvider Integration**
   - Script injected into Filament layout via `renderHook()`
   - Runs on all admin pages automatically

### Components

| File | Purpose |
|------|---------|
| `app/Http/Controllers/BadgeController.php` | API endpoint for badge counts |
| `routes/api.php` | API route registration |
| `resources/views/components/live-badge-updater.blade.php` | Alpine.js polling script |
| `app/Providers/Filament/AdminPanelProvider.php` | Integration hook |

## Configuration

### Polling Interval

To adjust the polling frequency (default: 30 seconds), edit the script in `live-badge-updater.blade.php`:

```javascript
// Poll every 30 seconds (in milliseconds)
this.pollInterval = setInterval(() => this.fetchBadges(), 30000);
```

Change `30000` to your desired interval:
- `10000` = 10 seconds (more frequent, higher server load)
- `60000` = 1 minute (less frequent, lower server load)

### Resource Mapping

The script maps API response keys to URL paths. To add/remove resources, update `resourceMap` in the script:

```javascript
const resourceMap = {
    'artists': 'artists',
    'partners': 'partners',
    'serviceProviders': 'service-providers',
    'eventOrganizers': 'event-organizers',
    'brands': 'brands',
    'culturalInstitutions': 'cultural-institutions',
};
```

## Performance Considerations

✅ **Optimizations Already Implemented:**
- Uses fetch API (lightweight, native)
- No external dependencies
- 30-second polling prevents excessive server requests
- Only fetches counts, not full records
- Query uses `count()` (efficient database operation)
- Runs via public API (scales well)

📊 **Database Queries:**
- Single `SELECT COUNT(*)` query per resource per poll cycle
- No JOIN operations or complex queries
- Indexed `is_verified` columns recommended

⚙️ **Further Optimizations (If Needed):**

1. **Implement Caching** - Add Redis cache to API endpoint:
```php
public function getUnverifiedCounts(): JsonResponse
{
    return response()->json([
        'artists' => Cache::remember('badge_artists_unverified', 60, 
            fn () => Artist::where('is_verified', false)->count()
        ),
        // ... other resources
    ]);
}
```

2. **Increase Polling Interval** - Change to 60 seconds if real-time is not critical:
```javascript
this.pollInterval = setInterval(() => this.fetchBadges(), 60000);
```

3. **Event-Based Updates** - Dispatch browser events when records are verified:
```php
// In verification logic
Cache::forget('badge_artists_unverified');
broadcast(new BadgeCountUpdated('artists'));
```

## Testing

### Manual Test

1. Open Filament admin panel
2. Note the current badge count for a Community resource
3. In another terminal/session, verify a record:
   ```bash
   php artisan tinker
   >>> Artist::first()->update(['is_verified' => true]);
   ```
4. Wait max 30 seconds - badge count should decrease automatically

### API Test

```bash
curl http://localhost:8000/api/badges/unverified-counts \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Badge not updating | Check browser console for fetch errors; verify route is registered |
| CORS errors | Badges endpoint auth middleware enabled by default |
| High server load | Increase polling interval to 60000ms |
| Badge not appearing | Verify resource URL path matches in `resourceMap` |

## Future Enhancements

- [ ] Use Laravel Echo / WebSockets for true real-time updates
- [ ] Broadcast events when records are verified
- [ ] Dashboard stats widget with live updates
- [ ] Notification system for when verification thresholds are reached
