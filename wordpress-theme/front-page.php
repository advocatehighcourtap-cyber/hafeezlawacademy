<?php
get_header();

$videos = array(
  array('A0w7uH2Zb1g','India advocate legal news — income tax, GST, trademark and High Court','Hafeez Law Associates · Channel','Desk roundup of tax, GST, trademark and High Court developments from Advocate Hafeez Mohammed.'),
  array('Knc2S8KPrGY','Land Title Act','Hafeez Law Associates · Lecture','Title, revenue records and registration — the academy lecture on land law.'),
  array('gJanVXJXRm8','India law, free legal aid, writs and PILs — civil, criminal, GST, income tax, trademark','Hafeez Law Associates · Clinic','How the chambers takes writs, PILs and tax work. Call +91 79976 60786.'),
  array('QHKVNT3FzMU','All India legal news today — income tax, GST, and masjid properties','Hafeez Law Associates · News','A same-day legal bulletin from the Nellore desk.'),
  array('Uj45dvMVLz8','India advocate Nellore news','Hafeez Law Associates · Local','Court and chambers notes from Nellore.'),
  array('8Emlz_9xk3M','Academy lecture — 23 February 2024','Hafeez Law Associates · Lecture','A recorded sitting of the National Law Academy Center.')
);

if (!empty($_GET['video'])) {
  $custom = sanitize_text_field(wp_unslash($_GET['video']));
  if (preg_match('/^[A-Za-z0-9_-]{6,20}$/', $custom)) {
      array_unshift($videos, array($custom,'Pinned YouTube video','National Law Academy Center · Pinned','Video pinned on this device from the YouTube link you supplied.'));
  }
}
?>
<main id="main">
  <div class="container">
    <div class="kicker">Video desk</div>
    <h1 class="page-title">Academy lectures</h1>
    <p class="lead">From @advocatehafeez1 — Advocate Hafeez Mohammed, B.Com., B.L. New sittings go up on YouTube first; paste the link below to pin them here.</p>
    <div class="actions">
      <a class="button primary" href="https://www.youtube.com/@advocatehafeez1" target="_blank" rel="noopener">Open YouTube channel</a>
      <a class="button" href="mailto:info@nlac.in">Email a lecture link</a>
    </div>

    <section class="video-add" id="video-desk">
      <label for="yt-url">Add a YouTube video</label>
      <p>Copy the watch link from YouTube (Share → Copy). It appears on this device at once. To publish it for every visitor, add it to this page's video list in the theme.</p>
      <form class="video-form">
        <input id="yt-url" placeholder="https://www.youtube.com/watch?v=…" type="url">
        <button class="button dark" type="submit">Pin to desk</button>
      </form>
    </section>

    <div class="video-grid">
      <?php foreach ($videos as $video): ?>
        <article>
          <div class="video-frame">
            <iframe title="<?php echo esc_attr($video[1]); ?>" src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr($video[0]); ?>" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
          </div>
          <div class="video-title"><?php echo esc_html($video[1]); ?></div>
          <div class="video-meta"><?php echo esc_html($video[2]); ?></div>
          <p class="video-desc"><?php echo esc_html($video[3]); ?></p>
          <?php if ($video[0] === 'Knc2S8KPrGY'): ?>
            <p class="related">Related report: <a href="<?php echo esc_url(home_url('/article/ap-hc-title-verification-adangal-ror-patta/')); ?>">Adangal, ROR and patta are starting points, not a title: Andhra Pradesh High Court on land-record litigation</a></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php get_footer(); ?>
