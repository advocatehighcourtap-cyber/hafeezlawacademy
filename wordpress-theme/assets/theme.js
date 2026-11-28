document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.querySelector('.menu-toggle');
  const mobile = document.querySelector('.mobile-menu');
  if (toggle && mobile) {
    toggle.addEventListener('click', function () {
      mobile.classList.toggle('open');
      toggle.setAttribute('aria-expanded', mobile.classList.contains('open') ? 'true' : 'false');
    });
  }

  const form = document.querySelector('.video-form');
  const input = document.querySelector('#yt-url');
  if (form && input) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const url = input.value.trim();
      if (!url) return;
      const id = window.nlacGetYouTubeId ? window.nlacGetYouTubeId(url) : '';
      if (!id) {
        alert('Please paste a valid YouTube watch or share link.');
        return;
      }
      const params = new URLSearchParams({video: id});
      window.location.href = window.location.pathname + '?' + params.toString() + '#video-desk';
    });
  }
});
window.nlacGetYouTubeId = function(url) {
  try {
    const u = new URL(url);
    if (u.hostname.includes('youtu.be')) return u.pathname.replace(/^\/+/, '').split('/')[0];
    if (u.hostname.includes('youtube.com')) {
      if (u.searchParams.get('v')) return u.searchParams.get('v');
      const m = u.pathname.match(/\/embed\/([^/]+)/);
      return m ? m[1] : '';
    }
  } catch(e) {}
  return '';
};
