=== Koiranloma Reviews ===
Contributors: varja, sora
Tags: reviews, testimonials
Requires at least: 6.0
Tested up to: 6.6
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Admin adds reviews manually. Frontend shows a “latest reviews” block via shortcode and a public archive page.

== Description ==
- Custom Post Type: krl_review (has_archive at /palautteet).
- Admin flow: Palautteet → Lisää uusi. Title = Client name, Content = Review text.
- Shortcode: [krl_reviews count="5" title="Palautteet"].
- Archive page: /palautteet (or use menu link to the CPT archive).

== Installation ==
1. Upload `koiranloma-reviews` to `/wp-content/plugins/`.
2. Activate via Plugins.
3. Visit Settings → Permalinks and **Save** once to flush rewrites (for /palautteet).
4. Add shortcode to any page.

== Frequently Asked ==
Q: Can I change the archive slug?
A: Change `'rewrite' => [ 'slug' => 'palautteet' ]` in the CPT and re-save permalinks.

Q: Can I add ratings?
A: Yes, next version can add a 1–5 star meta field and sorting.

== License ==
GPLv2 or later.
