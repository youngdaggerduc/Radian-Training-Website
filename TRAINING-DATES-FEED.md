# Radian Training Dates Feed — integration guide

**Give this file to Claude when working on the MAIN Radian company website
(`rhatt.com`).** It describes a live feed published by the *training* website
(`training.rhatt.com`) so the main site can show upcoming course dates without
anyone re-typing them.

---

## The idea

Staff already edit training sessions in one place:

> Training site → **wp-admin → Radian Training → Training Calendar**

That writes `assets/data/site-data.json` → `events[]`, which powers the training
site's home-page calendar. This feed exposes the same array over HTTP, so the
main website reads it and stays in sync automatically. **Staff keep updating only
the training site.**

---

## Endpoints

| URL | Returns |
| --- | --- |
| `https://training.rhatt.com/wp-json/radian/v1/training-dates` | JSON |
| `https://training.rhatt.com/wp-json/radian/v1/training-dates.ics` | iCalendar (subscribeable in Google/Outlook/Apple Calendar) |

Both are **public, read-only, GET only**, send `Access-Control-Allow-Origin: *`
(so browser `fetch()` works cross-origin), and `Cache-Control: public, max-age=900`.

### Query parameters

| Param | Values | Default | Notes |
| --- | --- | --- | --- |
| `limit` | 1–100 | `20` | Max events returned |
| `type` | `cisrs` \| `getmie` \| `rescue` | all | Filter by programme |
| `from` | `YYYY-MM-DD` | today | Earliest date |
| `to` | `YYYY-MM-DD` | — | Latest date |
| `past` | `1` | `0` | Include dates already gone by |

Example: `…/training-dates?limit=6&type=cisrs`

### Response shape

```json
{
  "generated": "2026-08-07T14:20:11+00:00",
  "source": "https://training.rhatt.com",
  "timezone": "America/Port_of_Spain",
  "count": 6,
  "total": 14,
  "events": [
    {
      "id": 17,
      "title": "CISRS Operative — Level 2",
      "type": "cisrs",
      "typeLabel": "CISRS OSTS Training",
      "courseId": "cisrs-l2",
      "date": "2026-08-04",
      "endDate": "2026-08-08",
      "dateLabel": "4 August 2026",
      "shortDate": "4 Aug",
      "time": "08:00 – 17:00",
      "duration": "5 days",
      "durationDays": 5,
      "venue": "Training Centre, Plaisaince Park",
      "spots": 8,
      "status": "open",
      "courseUrl": "https://training.rhatt.com/course/?id=cisrs-l2",
      "enrolUrl": "https://training.rhatt.com/enrol/?id=cisrs-l2&date=2026-08-04"
    }
  ]
}
```

Notes for whoever renders this:

- `count` = events in this response, `total` = events matching the filter before `limit`.
- `status` is derived from `spots`: `full` (0), `filling` (1–5), `open` (6+).
  Use it for a badge — "Filling fast" reads better than a raw number.
- `courseUrl` is `""` for info-only sessions (e.g. Scaffolding Awareness).
  **Always fall back to `enrolUrl`**, which is never empty.
- Titles contain an em dash (`—`) and times an en dash (`–`). Output UTF-8.
- Text is already plain — escape it on output, don't treat it as HTML.

---

## How to integrate — pick ONE

### Step 0 (Claude: do this first)

Identify what the main website is:

```bash
ls wp-config.php 2>/dev/null && echo "WordPress → use Option A"
ls package.json next.config.* nuxt.config.* 2>/dev/null && echo "JS framework → Option C"
```

Then match the existing code style of that repo — these snippets are reference
implementations, not house style.

**Recommendation:** Option A or C (server-side). Fetching server-side means the
dates are in the HTML for Google, and the main site keeps working for a while if
the training site is briefly down. Option B is the fallback when there is no
server-side rendering available at all.

---

### Option A — Main site is WordPress

Add to the main theme's `functions.php` (or a small mu-plugin):

```php
/**
 * Fetch upcoming training dates from the training website.
 * Cached for 1 hour; falls back to the last good copy if the feed is down.
 */
function radian_get_training_dates( $limit = 6, $type = '' ) {
    $key = 'radian_training_dates_' . md5( $limit . '|' . $type );

    $cached = get_transient( $key );
    if ( false !== $cached ) return $cached;

    $url = add_query_arg(
        array_filter( [ 'limit' => $limit, 'type' => $type ] ),
        'https://training.rhatt.com/wp-json/radian/v1/training-dates'
    );

    $res = wp_remote_get( $url, [ 'timeout' => 8 ] );

    if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
        // Feed unreachable — reuse the last known-good copy rather than showing nothing.
        return get_option( $key . '_backup', [] );
    }

    $body   = json_decode( wp_remote_retrieve_body( $res ), true );
    $events = ( is_array( $body ) && isset( $body['events'] ) ) ? $body['events'] : [];

    set_transient( $key, $events, HOUR_IN_SECONDS );
    update_option( $key . '_backup', $events, false );

    return $events;
}
```

Then in the home-page template:

```php
<?php $dates = radian_get_training_dates( 6 ); ?>
<?php if ( $dates ) : ?>
<section class="training-dates">
  <h2>Upcoming Training Dates</h2>
  <ul class="td-list">
    <?php foreach ( $dates as $ev ) : ?>
      <li class="td-item td-<?php echo esc_attr( $ev['type'] ); ?>">
        <time datetime="<?php echo esc_attr( $ev['date'] ); ?>">
          <?php echo esc_html( $ev['shortDate'] ); ?>
        </time>
        <div class="td-body">
          <h3><?php echo esc_html( $ev['title'] ); ?></h3>
          <p><?php echo esc_html( $ev['duration'] . ' · ' . $ev['venue'] ); ?></p>
          <?php if ( 'filling' === $ev['status'] ) : ?>
            <span class="td-badge">Filling fast</span>
          <?php elseif ( 'full' === $ev['status'] ) : ?>
            <span class="td-badge full">Fully booked</span>
          <?php endif; ?>
        </div>
        <a class="td-cta" href="<?php echo esc_url( $ev['enrolUrl'] ); ?>">Enroll</a>
      </li>
    <?php endforeach; ?>
  </ul>
  <a class="td-all" href="https://training.rhatt.com/#calendar">View the full calendar →</a>
</section>
<?php endif; ?>
```

**Cache busting:** the 1-hour transient means an edit on the training site shows
up on the main site within the hour. If staff need it instantly, add an admin
button that calls `delete_transient()`, or drop the TTL to 15 minutes.

---

### Option B — Static HTML site (no server-side code)

CORS is open, so plain browser `fetch()` works:

```html
<section class="training-dates" id="training-dates" hidden>
  <h2>Upcoming Training Dates</h2>
  <ul class="td-list" id="td-list"></ul>
  <a class="td-all" href="https://training.rhatt.com/#calendar">View the full calendar →</a>
</section>

<script>
(function () {
  var FEED = 'https://training.rhatt.com/wp-json/radian/v1/training-dates?limit=6';
  var sec  = document.getElementById('training-dates');
  var list = document.getElementById('td-list');

  fetch(FEED)
    .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
    .then(function (data) {
      if (!data.events || !data.events.length) return;   // stay hidden
      data.events.forEach(function (ev) {
        var li = document.createElement('li');
        li.className = 'td-item td-' + ev.type;

        var t = document.createElement('time');
        t.dateTime = ev.date;
        t.textContent = ev.shortDate;

        var body = document.createElement('div');
        body.className = 'td-body';
        var h = document.createElement('h3');
        h.textContent = ev.title;                        // textContent = safe
        var p = document.createElement('p');
        p.textContent = ev.duration + ' · ' + ev.venue;
        body.appendChild(h);
        body.appendChild(p);

        if (ev.status !== 'open') {
          var b = document.createElement('span');
          b.className = 'td-badge' + (ev.status === 'full' ? ' full' : '');
          b.textContent = ev.status === 'full' ? 'Fully booked' : 'Filling fast';
          body.appendChild(b);
        }

        var a = document.createElement('a');
        a.className = 'td-cta';
        a.href = ev.enrolUrl;
        a.textContent = 'Enroll';

        li.appendChild(t); li.appendChild(body); li.appendChild(a);
        list.appendChild(li);
      });
      sec.hidden = false;
    })
    .catch(function () { /* leave the section hidden — never show a broken block */ });
})();
</script>
```

Rules for this option:
- Build nodes with `textContent`, **never** `innerHTML` with feed values.
- The section starts `hidden` and only reveals on success, so a feed outage
  degrades to nothing rather than an empty box or a spinner forever.
- No dates in the initial HTML → Google may not index them. Accept that, or
  use Option A/C.

---

### Option C — Next.js / Nuxt / other SSR or SSG

Fetch at build/request time with revalidation. Next.js App Router:

```js
// app/lib/training-dates.js
export async function getTrainingDates(limit = 6) {
  try {
    const res = await fetch(
      `https://training.rhatt.com/wp-json/radian/v1/training-dates?limit=${limit}`,
      { next: { revalidate: 3600 } }   // ISR: re-fetch hourly
    );
    if (!res.ok) return [];
    const data = await res.json();
    return data.events ?? [];
  } catch {
    return [];
  }
}
```

Render it in a server component; return `null` from the section when the array
is empty. For a purely static build (SSG, no ISR), add a scheduled rebuild —
otherwise dates go stale between deploys.

---

### Option D — Calendar subscription (no code)

Point Google/Outlook/Apple Calendar at:

```
https://training.rhatt.com/wp-json/radian/v1/training-dates.ics
```

Useful for staff, or to link as "Subscribe to our training calendar" next to the
dates list on the main site. Add `?type=cisrs` etc. to subscribe to one programme.

---

## Suggested markup contract

Whatever the stack, keep these class names so both sites can share a look later:

```
.training-dates          section wrapper
  .td-list               <ul>
    .td-item             <li>, plus .td-cisrs / .td-getmie / .td-rescue
      time               the date
      .td-body           title + meta
        .td-badge        "Filling fast" (add .full for "Fully booked")
      .td-cta            the Enroll link
  .td-all                link to the training site's full calendar
```

Programme colours used on the training site — reuse them for the type accent:

| Type | Colour |
| --- | --- |
| `cisrs` | `#e8890a` (orange) |
| `getmie` | `#60b4ff` (blue) |
| `rescue` | `#ff7070` (red) |

---

## Testing checklist

1. `curl "https://training.rhatt.com/wp-json/radian/v1/training-dates?limit=3"` → JSON, not HTML.
2. Confirm the CORS header:
   `curl -sI "https://training.rhatt.com/wp-json/radian/v1/training-dates" | grep -i access-control`
   → must show `Access-Control-Allow-Origin: *`.
3. Load the main site's home page — dates render, em dashes intact (no `â€"`).
4. Edit a session in the training site's **Training Calendar** admin, clear the
   cache (or wait the TTL), reload the main site → the change appears.
5. Simulate an outage (point the URL at a bad host) → the section disappears
   cleanly or shows the cached copy. No error text, no empty box, no console spew.
6. Check a session with `"courseId": ""` (Scaffolding Awareness) → its Enroll
   link still works, going to the generic `/enrol/` page.

---

## Where the feed is implemented (training site, for reference)

- `inc/training-feed.php` — the two REST routes and the normaliser
- `functions.php` — `require`s that file
- `assets/data/site-data.json` → `events[]` — the source data
- `inc/admin-events.php` — the wp-admin editor staff use

Do **not** edit the training site from the main-site repo. If the feed needs a
new field, add it in `radian_feed_events()` on the training site first.
