<?php
require_once 'db.php';

$sql = "SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id) AS participant_count
        FROM events e ORDER BY e.event_date ASC, e.event_time ASC";
$events = $conn->query($sql);
$eventCount = $events ? $events->num_rows : 0;
$eventRows = [];
if ($events) {
    while ($row = $events->fetch_assoc()) {
        $eventRows[] = $row;
    }
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function eventImage($title) {
    $t = strtolower((string)$title);
    if (strpos($t, 'cultural') !== false || strpos($t, 'fest') !== false || strpos($t, 'music') !== false || strpos($t, 'dance') !== false || strpos($t, 'poetry') !== false || strpos($t, 'film') !== false)
        return 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=1000&q=85';
    if (strpos($t, 'workshop') !== false || strpos($t, 'tech') !== false || strpos($t, 'web') !== false)
        return 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1000&q=85';
    if (strpos($t, 'sport') !== false || strpos($t, 'game') !== false || strpos($t, 'athletic') !== false)
        return 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=1000&q=85';
    return 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1000&q=85';
}

function eventDateLabel($date) {
    return date('D, d M', strtotime($date));
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#e8dfc5">
  <meta name="description" content="Discover and register for student events at Bhawanipur Global Campus.">
  <title>Campus Connect | Bhawanipur Global Campus</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="home-page">
<main>
  <section class="editorial-hero" aria-label="Campus Connect introduction">
    <div class="hero-photo" aria-hidden="true"></div>
    <div class="hero-wash" aria-hidden="true"></div>
    <div class="hero-pattern" aria-hidden="true"></div>
    <svg class="hero-botanical" viewBox="0 0 280 360" aria-hidden="true" focusable="false">
      <path class="branch-stem" d="M34 342C103 277 148 213 244 27"/>
      <path class="branch-leaf" d="M82 296c-37-4-61-26-63-59 32 2 57 20 63 59Z"/>
      <path class="branch-leaf" d="M99 276c3-38 22-62 55-68-1 33-19 58-55 68Z"/>
      <path class="branch-leaf" d="M132 226c-36-6-57-28-58-61 31 4 54 23 58 61Z"/>
      <path class="branch-leaf" d="M149 204c5-36 27-58 59-61-4 31-24 53-59 61Z"/>
      <path class="branch-leaf" d="M180 151c-31-8-48-30-46-60 27 7 45 26 46 60Z"/>
      <path class="branch-leaf" d="M194 130c7-32 27-49 56-49-6 28-24 45-56 49Z"/>
      <ellipse class="branch-olive" cx="105" cy="246" rx="7" ry="10" transform="rotate(-25 105 246)"/>
      <ellipse class="branch-olive" cx="164" cy="181" rx="7" ry="10" transform="rotate(24 164 181)"/>
      <ellipse class="branch-olive" cx="213" cy="102" rx="7" ry="10" transform="rotate(30 213 102)"/>
    </svg>
    <div class="hero-seal" aria-hidden="true"><span class="seal-top">BGC · CAMPUS LIFE</span><strong>Make<br>memories</strong><span class="seal-star">✳</span><span class="seal-bottom">GROW TOGETHER</span></div>
    <header class="site-header">
      <a class="brand" href="index.php" aria-label="Campus Connect home">
        <span class="brand-name">Campus <i>Connect</i></span>
        <span class="brand-caption">BHAWANIPUR GLOBAL CAMPUS</span>
      </a>
      <nav aria-label="Main navigation">
        <a class="active" href="#events">The events</a>
        <a href="participants.php">Community</a>
      </nav>
    </header>

    <div class="hero-layout">
      <div class="hero-copy">
        <p class="eyebrow">A LITTLE MORE LIFE ON CAMPUS</p>
        <h1>Make room for<br>the moments<br><em>that stay.</em></h1>
        <p class="hero-intro">From hands-on workshops to nights worth remembering, find your people and your next favorite thing at BGC.</p>
        <a class="hero-button" href="#events">Explore what’s on <span aria-hidden="true">↗</span></a>
      </div>

      <aside class="agenda-panel" aria-label="Upcoming events">
        <div class="agenda-heading">
          <div><p class="agenda-kicker">BHAVANIPUR GLOBAL CAMPUS</p><h2>On the calendar</h2></div>
          <span class="agenda-count"><?= str_pad((string)min($eventCount, 3), 2, '0', STR_PAD_LEFT) ?></span>
        </div>
        <?php if ($eventRows): ?>
          <ul class="agenda-list">
          <?php foreach (array_slice($eventRows, 0, 3) as $event): ?>
            <li>
              <a href="event.php?event_id=<?= (int)$event['id'] ?>">
                <span class="agenda-event-title"><?= h($event['title']) ?></span>
                <span class="agenda-event-meta"><?= h(eventDateLabel($event['event_date'])) ?> <span>·</span> <?= h(date('g:i A', strtotime($event['event_time']))) ?></span>
              </a>
              <span class="agenda-arrow" aria-hidden="true">↗</span>
            </li>
          <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="agenda-empty">The next good thing is still being planned. Check back soon.</p>
        <?php endif; ?>
        <a class="agenda-link" href="#events">VIEW ALL EVENTS <span aria-hidden="true">↘</span></a>
      </aside>
    </div>

    <div class="hero-bottomline">
      <span>LEARN &nbsp; · &nbsp; MAKE &nbsp; · &nbsp; CELEBRATE</span>
      <a href="#events"><span class="scroll-line"></span>SCROLL TO DISCOVER</a>
    </div>
  </section>

  <section class="events-section" id="events">
    <?php if (isset($_GET['registered'])): ?>
      <div class="notice success"><strong>You're on the list.</strong> Registration successful. Your name has been added to the participant list.</div>
    <?php endif; ?>
    <?php if (isset($_GET['duplicate'])): ?>
      <div class="notice warning">This email is already registered for that event.</div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
      <div class="notice warning"><?= h($_GET['error']) ?></div>
    <?php endif; ?>

    <div class="section-heading">
      <div><p class="eyebrow">GOOD THINGS HAPPEN HERE</p><h2>Find your next <em>favorite thing.</em></h2><p class="section-subtitle">Make a little space in your calendar. We'll take it from here.</p></div>
      <span class="count"><?= $eventCount ?> upcoming <?= $eventCount === 1 ? 'event' : 'events' ?></span>
    </div>

    <section class="event-grid" aria-label="Upcoming campus events">
    <?php if ($eventRows): ?>
      <?php foreach ($eventRows as $event): ?>
        <article class="event-card">
          <a class="event-image" href="event.php?event_id=<?= (int)$event['id'] ?>" aria-label="About <?= h($event['title']) ?>">
            <img src="<?= h(eventImage($event['title'])) ?>" alt="" loading="lazy" onerror="this.style.display='none'">
            <span class="image-label">BGC · CAMPUS LIFE</span>
            <span class="event-date"><span><?= h(date('M', strtotime($event['event_date']))) ?></span><strong><?= h(date('d', strtotime($event['event_date']))) ?></strong></span>
          </a>
          <div class="event-content">
            <span class="tag"><?= h(date('g:i A', strtotime($event['event_time']))) ?> <span>·</span> <?= (int)$event['participant_count'] ?> joined</span>
            <h3><?= h($event['title']) ?></h3>
            <p class="event-description"><?= h($event['description']) ?></p>
            <div class="event-details"><p><?= h($event['venue']) ?></p></div>
            <div class="event-actions">
              <a class="event-link event-about" href="event.php?event_id=<?= (int)$event['id'] ?>">About event <span aria-hidden="true">↗</span></a>
              <a class="event-register" href="register.php?event_id=<?= (int)$event['id'] ?>">Register</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="empty">No events are listed just yet. Please check back soon.</div>
    <?php endif; ?>
    </section>

    <footer class="site-footer"><a class="footer-brand" href="index.php">Campus <i>Connect</i></a><span>Bhawanipur Global Campus · Learn, make, celebrate.</span><a href="participants.php">Participant lists ↗</a></footer>
  </section>
</main>
</body>
</html>
