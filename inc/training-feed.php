<?php
/**
 * Public training-dates feed.
 *
 * Exposes the home-page calendar events (assets/data/site-data.json → "events",
 * edited in wp-admin → Radian Training → Training Calendar) as a read-only,
 * cross-origin JSON + iCalendar feed so the MAIN Radian company website can
 * display the same schedule without anyone re-typing it.
 *
 *   GET /wp-json/radian/v1/training-dates          → JSON
 *   GET /wp-json/radian/v1/training-dates.ics      → iCalendar (subscribeable)
 *
 * Query params (both routes):
 *   from   YYYY-MM-DD   earliest date to include        (default: today)
 *   to     YYYY-MM-DD   latest date to include          (default: none)
 *   type   cisrs|sti|getmie|rescue                      (default: all)
 *   limit  1-100        max events returned             (default: 20)
 *   past   1            include dates already gone by   (default: 0)
 *
 * Read-only and public by design — this is the same information already
 * printed into the home page's HTML. Nothing here writes or accepts input
 * beyond the filters above. Required from functions.php.
 */

defined( 'ABSPATH' ) || exit;

const RADIAN_FEED_NS = 'radian/v1';

/* ── Type labels (mirrors TYPE_COLORS / CAL_TYPES in front-page.php) ── */
function radian_feed_type_label( $type ) {
    $map = [
        'cisrs'  => 'CISRS OSTS Training',
        'sti'    => 'STI (OSHA) Training',
        'getmie' => 'Getmie Safe',
        'rescue' => 'Rescue Training',
    ];
    return $map[ $type ] ?? 'Training';
}

/* ── spotsLevel() from front-page.php, as a status word ────── */
function radian_feed_status( $spots ) {
    $spots = (int) $spots;
    if ( $spots <= 0 ) return 'full';
    if ( $spots <= 5 ) return 'filling';
    return 'open';
}

/**
 * Read + filter + normalise the events.
 *
 * @return array{events:array,total:int}
 */
function radian_feed_events( $args = [] ) {
    $args = wp_parse_args( $args, [
        'from'  => '',
        'to'    => '',
        'type'  => '',
        'limit' => 20,
        'past'  => false,
    ] );

    $data = radian_read_site_data( $err );
    if ( ! $data ) return [ 'events' => [], 'total' => 0 ];

    $from = $args['from'];
    if ( ! $from && ! $args['past'] ) {
        $from = current_time( 'Y-m-d' );   // site timezone, not UTC
    }

    $home  = trailingslashit( home_url() );
    $out   = [];

    foreach ( $data['events'] as $ev ) {
        $date = isset( $ev['date'] ) ? trim( $ev['date'] ) : '';
        if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) continue;

        if ( $from && $date < $from )                continue;
        if ( $args['to'] && $date > $args['to'] )    continue;
        if ( $args['type'] && ( $ev['type'] ?? '' ) !== $args['type'] ) continue;

        $days  = max( 1, (int) ( $ev['duration'] ?? 1 ) );
        $end   = gmdate( 'Y-m-d', strtotime( $date . ' +' . ( $days - 1 ) . ' days' ) );
        $spots = (int) ( $ev['spots'] ?? 0 );
        $cid   = trim( (string) ( $ev['courseId'] ?? '' ) );

        $out[] = [
            'id'           => (int) ( $ev['id'] ?? 0 ),
            'title'        => (string) ( $ev['title'] ?? '' ),
            'type'         => (string) ( $ev['type'] ?? '' ),
            'typeLabel'    => radian_feed_type_label( $ev['type'] ?? '' ),
            'courseId'     => $cid,
            'date'         => $date,
            'endDate'      => $end,
            'dateLabel'    => date_i18n( 'j F Y', strtotime( $date ) ),
            'shortDate'    => date_i18n( 'j M', strtotime( $date ) ),
            'time'         => (string) ( $ev['time'] ?? '' ),
            'duration'     => (string) ( $ev['duration'] ?? '' ),
            'durationDays' => $days,
            'venue'        => (string) ( $ev['venue'] ?? '' ),
            'spots'        => $spots,
            'status'       => radian_feed_status( $spots ),
            'courseUrl'    => $cid ? $home . 'course/?id=' . rawurlencode( $cid ) : '',
            'enrolUrl'     => $cid
                ? $home . 'enrol/?id=' . rawurlencode( $cid ) . '&date=' . $date
                : $home . 'enrol/',
        ];
    }

    usort( $out, function ( $a, $b ) { return strcmp( $a['date'], $b['date'] ); } );

    $total = count( $out );
    $limit = max( 1, min( 100, (int) $args['limit'] ) );

    return [ 'events' => array_slice( $out, 0, $limit ), 'total' => $total ];
}

/* ── Shared arg schema ─────────────────────────────────────── */
function radian_feed_args() {
    return [
        'from'  => [ 'type' => 'string',  'default' => '', 'sanitize_callback' => 'sanitize_text_field' ],
        'to'    => [ 'type' => 'string',  'default' => '', 'sanitize_callback' => 'sanitize_text_field' ],
        'type'  => [ 'type' => 'string',  'default' => '', 'enum' => [ '', 'cisrs', 'sti', 'getmie', 'rescue' ] ],
        'limit' => [ 'type' => 'integer', 'default' => 20 ],
        'past'  => [ 'type' => 'boolean', 'default' => false ],
    ];
}

/* ── Routes ────────────────────────────────────────────────── */
add_action( 'rest_api_init', function () {

    register_rest_route( RADIAN_FEED_NS, '/training-dates', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',   // public read-only feed
        'args'                => radian_feed_args(),
        'callback'            => 'radian_feed_json',
    ] );

    register_rest_route( RADIAN_FEED_NS, '/training-dates.ics', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'args'                => radian_feed_args(),
        'callback'            => 'radian_feed_ics',
    ] );
} );

function radian_feed_json( WP_REST_Request $req ) {
    $res = radian_feed_events( [
        'from'  => $req['from'],
        'to'    => $req['to'],
        'type'  => $req['type'],
        'limit' => $req['limit'],
        'past'  => $req['past'],
    ] );

    $body = [
        'generated' => current_time( 'c' ),
        'source'    => home_url(),
        'timezone'  => wp_timezone_string(),
        'count'     => count( $res['events'] ),
        'total'     => $res['total'],
        'events'    => $res['events'],
    ];

    $response = new WP_REST_Response( $body, 200 );
    $response->header( 'Access-Control-Allow-Origin', '*' );
    $response->header( 'Cache-Control', 'public, max-age=900' );   // 15 min
    $response->header( 'X-Radian-Feed', '1' );
    return $response;
}

function radian_feed_ics( WP_REST_Request $req ) {
    $res = radian_feed_events( [
        'from'  => $req['from'],
        'to'    => $req['to'],
        'type'  => $req['type'],
        'limit' => $req['limit'] ? $req['limit'] : 100,
        'past'  => $req['past'],
    ] );

    $esc = function ( $s ) {
        return str_replace( [ "\\", ';', ',', "\n" ], [ "\\\\", '\;', '\,', '\n' ], (string) $s );
    };

    $host  = wp_parse_url( home_url(), PHP_URL_HOST );
    $lines = [
        'BEGIN:VCALENDAR',
        'VERSION:2.0',
        'PRODID:-//Radian HA Limited//Training//EN',
        'CALSCALE:GREGORIAN',
        'METHOD:PUBLISH',
        'X-WR-CALNAME:Radian Training Dates',
    ];

    foreach ( $res['events'] as $ev ) {
        // All-day VEVENT: DTEND is exclusive, so add a day past the last day.
        $dtend = gmdate( 'Ymd', strtotime( $ev['endDate'] . ' +1 day' ) );
        $lines = array_merge( $lines, [
            'BEGIN:VEVENT',
            'UID:radian-' . $ev['id'] . '@' . $host,
            'DTSTAMP:' . gmdate( 'Ymd\THis\Z' ),
            'DTSTART;VALUE=DATE:' . str_replace( '-', '', $ev['date'] ),
            'DTEND;VALUE=DATE:' . $dtend,
            'SUMMARY:' . $esc( $ev['title'] . ' — Radian Training' ),
            'LOCATION:' . $esc( $ev['venue'] ),
            'DESCRIPTION:' . $esc( $ev['duration'] . ' / ' . $ev['time'] . ' / ' . $ev['spots'] . ' places open' ),
            'URL:' . ( $ev['courseUrl'] ? $ev['courseUrl'] : home_url( '/enrol/' ) ),
            'END:VEVENT',
        ] );
    }

    $lines[] = 'END:VCALENDAR';

    header( 'Content-Type: text/calendar; charset=utf-8' );
    header( 'Content-Disposition: inline; filename="radian-training-dates.ics"' );
    header( 'Access-Control-Allow-Origin: *' );
    header( 'Cache-Control: public, max-age=900' );
    echo implode( "\r\n", $lines );
    exit;
}
