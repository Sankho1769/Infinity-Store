<?php
require_once 'db.php';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function eventImage($title) {
    $t = strtolower((string)$title);
    if (strpos($t, 'cultural') !== false || strpos($t, 'fest') !== false || strpos($t, 'music') !== false || strpos($t, 'dance') !== false || strpos($t, 'poetry') !== false || strpos($t, 'film') !== false)
        return 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=1400&q=85';
    if (strpos($t, 'workshop') !== false || strpos($t, 'tech') !== false || strpos($t, 'web') !== false)
        return 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1400&q=85';
    if (strpos($t, 'sport') !== false || strpos($t, 'game') !== false || strpos($t, 'athletic') !== false)
        return 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=1400&q=85';
    return 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1400&q=85';
}

$eventId = filter_input(INPUT_GET, 'event_id', FILTER_VALIDATE_INT);
$event = null;

if ($eventId && $eventId > 0) {
    $stmt = $conn->prepare("SELECT e.*, d.overview, d.program, d.bring_along,
        (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS participant_count
        FROM events e LEFT JOIN event_details d ON d.event_id = e.id
        WHERE e.id = ? LIMIT 1");
    $stmt->bind_param("i", $eventId);
    $stmt->execute();
    $event = $stmt->get_result()->fetch_assoc();
}

$programItems = $event && !empty($event['program'])
    ? preg_split('/\r\n|\r|\n/', $event['program'], -1, PREG_SPLIT_NO_EMPTY)
    : [];

if (!$event) {
    http_response_code(404);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#e8dfc5">
  <title><?= $event ? h($event['title']) . ' | Campus Connect' : 'Event not found | Campus Connect' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="interior-page event-detail-page">
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-name">Campus <i>Connect</i></span><span class="brand-caption">BHAWANIPUR GLOBAL CAMPUS</span></a>
  <nav aria-label="Main navigation"><a class="active" href="index.php#events">The events</a><a href="participants.php">Community</a></nav>
</header>
<main class="container event-detail-main">
  <a class="back-link" href="index.php#events">← Back to all events</a>
  <?php if ($event): ?>
    <article class="event-detail-card">
      <div class="event-detail-copy">
        <p class="eyebrow">ABOUT THE EVENT</p>
        <p class="event-detail-date"><span><?= h(date('D', strtotime($event['event_date']))) ?></span> · <time datetime="<?= h($event['event_date']) ?>"><?= h(date('d F Y', strtotime($event['event_date']))) ?></time></p>
        <h1><?= h($event['title']) ?></h1>
        <p class="event-detail-description"><?= nl2br(h($event['description'])) ?></p>
        <div class="event-facts">
          <div><span>WHEN</span><strong><?= h(date('g:i A', strtotime($event['event_time']))) ?></strong></div>
          <div><span>WHERE</span><strong><?= h($event['venue']) ?></strong></div>
          <div><span>COMMUNITY</span><strong><?= (int)$event['participant_count'] ?> registered</strong></div>
        </div>
        <a class="button event-register-button" href="register.php?event_id=<?= (int)$event['id'] ?>">Register for this event <span aria-hidden="true">↗</span></a>
      </div>
      <div class="event-detail-image">
        <img src="<?= h(eventImage($event['title'])) ?>" alt="" onerror="this.style.display='none'">
        <span>BGC · CAMPUS LIFE</span>
        <div class="event-detail-image-mark" aria-hidden="true">✳</div>
      </div>
    </article>
    <section class="event-info-grid" aria-label="More event details">
      <div class="event-info-overview">
        <p class="eyebrow">THE EXPERIENCE</p>
        <h2>A little more about<br><em>the day.</em></h2>
        <p><?= nl2br(h($event['overview'] ?: $event['description'])) ?></p>
      </div>
      <section class="event-program" aria-labelledby="event-program-title">
        <p class="eyebrow">WHAT TO EXPECT</p>
        <h2 id="event-program-title">The plan</h2>
        <?php if ($programItems): ?>
          <ol>
            <?php foreach ($programItems as $index => $item): ?>
              <li><span><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span><?= h(trim($item)) ?></li>
            <?php endforeach; ?>
          </ol>
        <?php else: ?>
          <p class="event-plan-fallback">Check with the event team for the latest programme.</p>
        <?php endif; ?>
      </section>
      <aside class="event-bring-along">
        <span>BEFORE YOU ARRIVE</span>
        <h2>Bring along</h2>
        <p><?= h($event['bring_along'] ?: 'Bring your campus ID and check with the event team for any event-specific items.') ?></p>
        <span class="bring-mark" aria-hidden="true">✳</span>
      </aside>
    </section>
  <?php else: ?>
    <section class="page-intro event-not-found">
      <p class="eyebrow">EVENT NOT FOUND</p>
      <h1>That event isn’t on the calendar.</h1>
      <p>It may have been removed. Browse the current campus events and choose another one.</p>
      <a class="button" href="index.php#events">Browse events <span aria-hidden="true">↗</span></a>
    </section>
  <?php endif; ?>
  <footer>Campus Connect · Bhawanipur Global Campus</footer>
</main>
</body>
</html>
