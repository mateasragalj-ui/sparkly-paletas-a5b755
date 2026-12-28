<?php
/**
 * Template Name: Weddings (EN)
 *
 * Huser Gård & WonderInn Riverside — wedding packages, English.
 * Norwegian sibling: template-bryllup.php. Keep the two in step.
 * Standalone page template; handles its own enquiry form.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/* -------------------------------------------------------------
   SET THESE once both pages are published. They drive hreflang,
   which is what tells Google the two pages are the same content
   in two languages. Leave them wrong and you get the problem the
   old /nl/ page had: an English page under a Dutch path.
   ------------------------------------------------------------- */
$wi_url_no = 'https://wonderinn.no/bryllup/';
$wi_url_en = 'https://wonderinn.no/en/weddings/';

/* -------------------------------------------------------------
   ENQUIRY FORM — handled before any output, so we can redirect.
   ------------------------------------------------------------- */
$wi_notice = '';

if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && isset( $_POST['wi_wedding_nonce'] ) ) {

	// Honeypot: filled in means bot. Fail silently.
	$wi_trap = isset( $_POST['wi_website'] ) ? trim( wp_unslash( $_POST['wi_website'] ) ) : '';

	if ( '' === $wi_trap && wp_verify_nonce( $_POST['wi_wedding_nonce'], 'wi_wedding_send' ) ) {

		$wi_name   = sanitize_text_field( wp_unslash( $_POST['wi_name']   ?? '' ) );
		$wi_email  = sanitize_email(      wp_unslash( $_POST['wi_email']  ?? '' ) );
		$wi_phone  = sanitize_text_field( wp_unslash( $_POST['wi_phone']  ?? '' ) );
		$wi_date   = sanitize_text_field( wp_unslash( $_POST['wi_date']   ?? '' ) );
		$wi_guests = sanitize_text_field( wp_unslash( $_POST['wi_guests'] ?? '' ) );
		$wi_beds   = sanitize_text_field( wp_unslash( $_POST['wi_beds']   ?? '' ) );
		$wi_msg    = sanitize_textarea_field( wp_unslash( $_POST['wi_msg'] ?? '' ) );

		if ( $wi_name && is_email( $wi_email ) ) {

			$wi_body  = "New wedding enquiry from the website (EN)\n\n";
			$wi_body .= "Name:            $wi_name\n";
			$wi_body .= "Email:           $wi_email\n";
			$wi_body .= "Phone:           $wi_phone\n";
			$wi_body .= "Preferred date:  $wi_date\n";
			$wi_body .= "Guests:          $wi_guests\n";
			$wi_body .= "Accommodation:   $wi_beds\n\n";
			$wi_body .= "Message:\n$wi_msg\n";

			wp_mail(
				'post@wonderinn.no',
				'Wedding enquiry (EN) — ' . ( $wi_date ? $wi_date : 'no date given' ) . ' — ' . $wi_name,
				$wi_body,
				array(
					'Content-Type: text/plain; charset=UTF-8',
					'Reply-To: ' . $wi_name . ' <' . $wi_email . '>',
				)
			);

			wp_safe_redirect( add_query_arg( 'sent', '1', get_permalink() ) . '#enquire' );
			exit;
		}

		$wi_notice = 'error';
	}
}

if ( isset( $_GET['sent'] ) && '1' === $_GET['sent'] ) {
	$wi_notice = 'ok';
}

/* Images — already in the media library. */
$WI = 'https://wonderinn.no/wp-content/uploads/';
$img = array(
	'par_elv'      => $WI . '2026/04/DSC07932-21-scaled.webp',
	'elv_bred'     => $WI . '2026/04/DSC08057-2-scaled.webp',
	'gard'         => $WI . '2026/04/Huser-Gard-43-1.webp',
	'vorma'        => $WI . '2026/04/2022_07_09_16_21_IMG_2153-scaled.webp',
	'jorder'       => $WI . '2026/04/2022_07_19_10_04_IMG_2465.webp',
	'fjos_inne'    => $WI . '2025/05/Huser-Gard-40.webp',
	'fjos_detalj'  => $WI . '2025/05/image-18.webp',
	'seremoni'     => $WI . '2025/05/image-12.webp',
	'vielse_elv'   => $WI . '2025/10/Photo-25-06-2022-21-04-57-scaled-e1675529794285-1.webp',
	'brudepar'     => $WI . '2025/12/WhatsApp-Image-2025-12-22-at-15.45.48.webp',
	'overnatting'  => $WI . '2024/11/image.webp',
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="alternate" hreflang="nb-NO" href="<?php echo esc_url( $wi_url_no ); ?>">
<link rel="alternate" hreflang="en"    href="<?php echo esc_url( $wi_url_en ); ?>">
<link rel="alternate" hreflang="x-default" href="<?php echo esc_url( $wi_url_en ); ?>">

<meta property="og:type" content="website">
<meta property="og:locale" content="en_GB">
<meta property="og:site_name" content="WonderInn">
<meta property="og:title" content="Weddings at Huser Gård — WonderInn Riverside">
<meta property="og:description" content="The whole farm to yourselves for two nights. 100 seats in the barn, vows by the river, 25 beds on the yard. Twenty minutes from Oslo Airport.">
<meta property="og:image" content="<?php echo esc_url( $img['par_elv'] ); ?>">
<meta property="og:image:alt" content="Couple by the River Vorma at Huser Gård">
<meta name="twitter:card" content="summary_large_image">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400;1,500&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

<?php wp_head(); ?>
<style>
/* =========================================================
   WONDERINN · BRYLLUP — Huser Gård
   ========================================================= */
:root{
  --ink:#2C2418;
  --ink-soft:#6B6356;
  --paper:#FAF7F2;
  --paper-alt:#F5F0E8;
  --blush:#FDF5F0;
  --sand:#E8E3D8;
  --line:#DED7C9;
  --moss:#3A4A35;
  --moss-deep:#27301F;
  --river:#5C7A6E;
  --gold:#B8965A;
  --gold-soft:#D9C49A;
  --wrap:1240px;
  --ease:cubic-bezier(.22,.61,.36,1);
  --display:'Playfair Display',Georgia,serif;
  --serif:'Cormorant Garamond',Georgia,serif;
  --ui:'Inter',system-ui,sans-serif;
}

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%;}
body{
  background:var(--paper);
  color:var(--ink);
  font-family:var(--serif);
  font-size:20px;
  font-weight:300;
  line-height:1.72;
  overflow-x:hidden;
  -webkit-font-smoothing:antialiased;
}
img{max-width:100%;display:block;}
::selection{background:var(--gold-soft);color:var(--moss-deep);}

.wrap{max-width:var(--wrap);margin:0 auto;padding:0 clamp(20px,5vw,56px);}
section{position:relative;}
.section{padding:clamp(72px,11vh,130px) 0;}
.section-alt{background:var(--paper-alt);}
.section-blush{background:var(--blush);}

/* ---------- typography ---------- */
.eyebrow{
  font-family:var(--ui);font-size:.68rem;font-weight:400;
  letter-spacing:.24em;text-transform:uppercase;color:var(--gold);
  display:block;margin-bottom:1.1rem;
}
h1,h2,h3,h4{font-family:var(--display);font-weight:400;line-height:1.12;}
h2{font-size:clamp(2rem,4.2vw,3.3rem);margin-bottom:.4rem;letter-spacing:-.01em;}
h2 em,h1 em{font-style:italic;}
h3{font-size:clamp(1.3rem,2.4vw,1.9rem);}
h4{font-family:var(--display);font-size:1.05rem;font-weight:500;margin-bottom:.5rem;}
p{margin-bottom:1.1rem;font-size:clamp(1rem,1.4vw,1.14rem);}
p:last-child{margin-bottom:0;}
.lede{font-size:clamp(1.05rem,1.7vw,1.3rem);color:var(--ink-soft);max-width:60ch;}
.rule{width:48px;height:1px;background:var(--gold);margin:1.8rem 0;}
.center{text-align:center;}
.center .rule{margin-left:auto;margin-right:auto;}
.section-head{max-width:720px;margin-bottom:clamp(40px,6vw,68px);}
.section-head.center{margin-left:auto;margin-right:auto;}
.nowrap{white-space:nowrap;}

/* ---------- buttons ---------- */
.btn{
  display:inline-flex;align-items:center;gap:.6rem;
  font-family:var(--ui);font-size:.72rem;font-weight:500;
  letter-spacing:.18em;text-transform:uppercase;text-decoration:none;
  padding:1.05rem 2.2rem;border:1px solid transparent;cursor:pointer;
  transition:background .3s var(--ease),color .3s var(--ease),border-color .3s var(--ease),transform .25s var(--ease);
}
.btn .arr{transition:transform .3s var(--ease);}
.btn:hover .arr{transform:translateX(4px);}
.btn-solid{background:var(--moss);color:var(--paper);}
.btn-solid:hover{background:var(--moss-deep);}
.btn-gold{background:var(--gold);color:#fff;}
.btn-gold:hover{background:var(--ink);}
.btn-line{background:transparent;color:var(--ink);border-color:var(--ink);}
.btn-line:hover{background:var(--ink);color:var(--paper);}
.btn-light{background:transparent;color:#fff;border-color:rgba(255,255,255,.55);}
.btn-light:hover{background:#fff;color:var(--ink);border-color:#fff;}

/* ---------- nav ---------- */
.site-nav{
  position:fixed;top:0;left:0;right:0;z-index:300;
  display:flex;align-items:center;justify-content:space-between;gap:24px;
  padding:1.4rem clamp(20px,4vw,56px);
  transition:background .45s var(--ease),padding .45s var(--ease),box-shadow .45s var(--ease);
}
.site-nav.scrolled{
  background:rgba(250,247,242,.94);
  -webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);
  padding:.9rem clamp(20px,4vw,56px);
  box-shadow:0 1px 0 rgba(184,150,90,.18);
}
.nav-logo{
  font-family:var(--display);font-size:1.05rem;font-weight:500;
  letter-spacing:.1em;text-transform:uppercase;text-decoration:none;
  color:#fff;transition:color .4s var(--ease);white-space:nowrap;
}
.site-nav.scrolled .nav-logo{color:var(--ink);}
.nav-links{display:flex;gap:2rem;list-style:none;}
.nav-links a{
  font-family:var(--ui);font-size:.72rem;letter-spacing:.14em;
  text-transform:uppercase;text-decoration:none;
  color:rgba(255,255,255,.82);transition:color .3s;
}
.site-nav.scrolled .nav-links a{color:var(--ink-soft);}
.nav-links a:hover{color:var(--gold);}
.nav-cta{
  font-family:var(--ui);font-size:.72rem;font-weight:500;letter-spacing:.16em;
  text-transform:uppercase;text-decoration:none;color:#fff;
  border:1px solid rgba(255,255,255,.55);padding:.6rem 1.4rem;
  transition:all .3s var(--ease);white-space:nowrap;
}
.site-nav.scrolled .nav-cta{color:var(--ink);border-color:var(--ink);}
.nav-cta:hover{background:var(--gold);border-color:var(--gold);color:#fff;}

/* ---------- hero ---------- */
.hero{position:relative;min-height:100svh;display:flex;align-items:flex-end;overflow:hidden;}
.hero-bg{position:absolute;inset:0;}
.hero-slide{
  position:absolute;inset:0;background-size:cover;background-position:center 20%;
  opacity:0;transition:opacity 1.6s var(--ease);
  transform:scale(1.04);animation:heroDrift 18s ease-out forwards;
}
.hero-slide.on{opacity:1;}
@keyframes heroDrift{to{transform:scale(1);}}
.hero-bg::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(to top,rgba(26,21,14,.86) 0%,rgba(26,21,14,.42) 42%,rgba(26,21,14,.14) 100%);
}
.hero-inner{
  position:relative;z-index:2;width:100%;max-width:var(--wrap);
  margin:0 auto;padding:0 clamp(20px,5vw,56px) clamp(84px,12vh,120px);
  display:grid;grid-template-columns:1.35fr .85fr;gap:clamp(28px,5vw,64px);align-items:end;
}
.hero h1{
  font-size:clamp(2.6rem,6.4vw,5.4rem);color:#fff;letter-spacing:-.015em;line-height:1.08;
}
.hero h1 .line{display:block;overflow:hidden;}
.hero h1 .line>span{display:block;transform:translateY(105%);animation:heroLine 1.05s var(--ease) forwards;}
.hero h1 .line:nth-child(1)>span{animation-delay:.15s;}
.hero h1 .line:nth-child(2)>span{animation-delay:.29s;}
.hero h1 .line:nth-child(3)>span{animation-delay:.43s;}
@keyframes heroLine{to{transform:translateY(0);}}
.hero-eyebrow{
  font-family:var(--ui);font-size:.7rem;letter-spacing:.24em;text-transform:uppercase;
  color:var(--gold-soft);margin-bottom:1.3rem;opacity:0;animation:fadeUp .9s var(--ease) .05s forwards;
}
.hero-side{padding-bottom:.5rem;opacity:0;animation:fadeUp 1s var(--ease) .62s forwards;}
.hero-side p{color:rgba(255,255,255,.8);font-size:clamp(1.02rem,1.5vw,1.2rem);margin-bottom:1.6rem;}
@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:none;}}
.scroll-cue{
  position:absolute;right:clamp(20px,5vw,56px);bottom:clamp(28px,5vh,44px);z-index:2;
  display:flex;flex-direction:column;align-items:center;gap:.6rem;
  font-family:var(--ui);font-size:.62rem;letter-spacing:.2em;text-transform:uppercase;
  color:rgba(255,255,255,.55);writing-mode:vertical-rl;
}
.scroll-cue span{
  width:1px;height:46px;background:linear-gradient(to bottom,rgba(255,255,255,.6),transparent);
  animation:cue 2.2s ease-in-out infinite;
}
@keyframes cue{0%,100%{opacity:.35;transform:scaleY(.85);}50%{opacity:1;transform:scaleY(1.15);}}
.hero-dots{position:absolute;left:clamp(20px,5vw,56px);bottom:clamp(28px,5vh,44px);z-index:2;display:flex;gap:.55rem;}
.hero-dots button{
  width:7px;height:7px;border-radius:50%;border:0;padding:0;cursor:pointer;
  background:rgba(255,255,255,.35);transition:background .3s,transform .3s;
}
.hero-dots button[aria-current="true"]{background:var(--gold);transform:scale(1.35);}

/* ---------- marquee ---------- */
.marquee{background:var(--moss);color:rgba(255,255,255,.72);overflow:hidden;padding:.9rem 0;}
.marquee-track{display:flex;gap:2rem;width:max-content;animation:march 44s linear infinite;}
.marquee span{
  font-family:var(--ui);font-size:.68rem;letter-spacing:.22em;text-transform:uppercase;white-space:nowrap;
}
.marquee i{color:var(--gold);font-style:normal;}
@keyframes march{to{transform:translateX(-50%);}}

/* ---------- welcome ---------- */
.welcome{display:grid;grid-template-columns:.95fr 1.05fr;gap:clamp(36px,7vw,92px);align-items:center;}
.welcome-media{position:relative;}
.arch{
  border-radius:50% 50% 6px 6px / 34% 34% 6px 6px;overflow:hidden;
  aspect-ratio:3/4;background:var(--sand);
}
.arch img{width:100%;height:100%;object-fit:cover;}
.float{
  position:absolute;right:-6%;bottom:-7%;width:46%;aspect-ratio:4/3;
  border:7px solid var(--paper);box-shadow:0 22px 56px rgba(44,36,24,.22);overflow:hidden;
}
.float img{width:100%;height:100%;object-fit:cover;}
.badge{
  position:absolute;left:-7%;top:7%;width:116px;height:116px;border-radius:50%;
  background:var(--moss);display:grid;place-items:center;
}
.badge svg{position:absolute;inset:0;width:100%;height:100%;animation:spin 26s linear infinite;}
.badge b{
  font-family:var(--display);font-style:italic;font-weight:400;font-size:.95rem;
  color:#fff;text-align:center;line-height:1.15;
}
@keyframes spin{to{transform:rotate(360deg);}}
.intro-statement{
  font-family:var(--display);font-size:clamp(1.5rem,3.4vw,2.6rem);line-height:1.3;
  max-width:22ch;margin-bottom:.9rem;
}
.intro-statement em{font-style:italic;color:var(--moss);}
.intro-sign{
  font-family:var(--ui);font-size:.68rem;letter-spacing:.24em;text-transform:uppercase;
  color:var(--ink-soft);margin-bottom:clamp(40px,6vw,70px);
}
.pull{
  font-family:var(--display);font-size:clamp(1.15rem,2vw,1.5rem);font-style:italic;
  color:var(--moss);line-height:1.42;border-left:2px solid var(--gold);
  padding-left:1.5rem;margin:1.6rem 0;
}
.all-yours{font-family:var(--display);font-size:clamp(1.05rem,1.7vw,1.25rem);line-height:1.6;}
.all-yours em{font-style:italic;color:var(--gold);}

/* ---------- stats ---------- */
.stats{
  display:grid;grid-template-columns:repeat(5,1fr);gap:1rem;
  border-top:1px solid var(--line);border-bottom:1px solid var(--line);
  padding:clamp(28px,4vw,44px) 0;
}
.stat{text-align:center;}
.stat .num{font-family:var(--display);font-size:clamp(1.9rem,3.4vw,2.9rem);color:var(--moss);line-height:1;}
.stat .num .suf{font-size:.55em;color:var(--gold);}
.stat .lbl{
  font-family:var(--ui);font-size:.63rem;letter-spacing:.16em;text-transform:uppercase;
  color:var(--ink-soft);margin-top:.6rem;line-height:1.5;
}

/* ---------- expect ---------- */
.expect{display:grid;grid-template-columns:1fr 1fr;gap:clamp(36px,6vw,80px);align-items:center;}
.mosaic{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.mosaic .frame{overflow:hidden;background:var(--sand);}
.mosaic .frame:first-child{grid-column:span 2;aspect-ratio:16/10;}
.mosaic .frame:not(:first-child){aspect-ratio:4/5;}
.mosaic img{width:100%;height:100%;object-fit:cover;transition:transform .9s var(--ease);}
.mosaic .frame:hover img{transform:scale(1.045);}
.expect-words{
  font-family:var(--display);font-size:clamp(1.3rem,2.4vw,1.9rem);line-height:1.35;margin:1rem 0 1.8rem;
}
.expect-words em{font-style:italic;color:var(--gold);}
.checks{list-style:none;margin:0 0 1.6rem;}
.checks li{
  display:flex;gap:1rem;align-items:flex-start;padding:.85rem 0;
  border-bottom:1px solid var(--line);font-size:clamp(.98rem,1.4vw,1.1rem);
}
.checks .n{
  font-family:var(--ui);font-size:.66rem;letter-spacing:.1em;color:var(--gold);
  padding-top:.42em;min-width:1.9rem;flex-shrink:0;
}
.checks strong{font-weight:500;color:var(--moss-deep);}

/* ---------- parallax break ---------- */
.break{
  position:relative;min-height:62vh;display:grid;place-items:center;
  background-size:cover;background-position:center 42%;background-attachment:fixed;
  padding:clamp(60px,10vh,110px) clamp(20px,6vw,56px);
}
.break::after{content:'';position:absolute;inset:0;background:rgba(26,21,14,.56);}
.break blockquote{position:relative;z-index:2;max-width:860px;text-align:center;}
.break blockquote p{
  font-family:var(--display);font-style:italic;font-size:clamp(1.4rem,3.3vw,2.5rem);
  line-height:1.38;color:#fff;margin-bottom:1.4rem;
}
.break blockquote p em{font-style:italic;color:var(--gold-soft);}
.break cite{
  font-family:var(--ui);font-style:normal;font-size:.66rem;letter-spacing:.24em;
  text-transform:uppercase;color:rgba(255,255,255,.6);
}

/* ---------- timeline ---------- */
.days{display:grid;grid-template-columns:.8fr 1.2fr;gap:clamp(32px,5vw,72px);align-items:start;}
.day-visual{position:sticky;top:110px;}
.day-visual .arch{aspect-ratio:4/5;position:relative;}
.day-visual .arch img{position:absolute;inset:0;opacity:0;transition:opacity .8s var(--ease);}
.day-visual .arch img.on{opacity:1;}
.day-caption{
  font-family:var(--ui);font-size:.66rem;letter-spacing:.2em;text-transform:uppercase;
  color:var(--ink-soft);margin-top:1rem;text-align:center;
}
.day-tabs{display:flex;gap:0;border-bottom:1px solid var(--line);margin-bottom:2rem;}
.day-tab{
  flex:1;background:none;border:0;cursor:pointer;padding:1rem .6rem;
  font-family:var(--ui);font-size:.72rem;font-weight:400;letter-spacing:.16em;
  text-transform:uppercase;color:var(--ink-soft);
  border-bottom:2px solid transparent;margin-bottom:-1px;transition:color .3s,border-color .3s;
}
.day-tab[aria-selected="true"]{color:var(--moss-deep);border-bottom-color:var(--gold);}
.day-tab:hover{color:var(--ink);}
.day-panel h3{margin-bottom:.2rem;}
.day-panel h3 em{font-style:italic;}
.day-panel .sub{
  font-family:var(--ui);font-size:.66rem;letter-spacing:.2em;text-transform:uppercase;
  color:var(--gold);margin-bottom:1.6rem;
}
.t-row{display:grid;grid-template-columns:92px 1fr;gap:1.2rem;padding:1.05rem 0;border-bottom:1px solid var(--line);}
.t-row:last-child{border-bottom:0;}
.t-time{
  font-family:var(--ui);font-size:.72rem;letter-spacing:.1em;color:var(--gold);
  padding-top:.3em;white-space:nowrap;
}
.t-title{font-family:var(--display);font-size:1.08rem;font-weight:500;margin-bottom:.25rem;}
.t-desc{font-size:.98rem;color:var(--ink-soft);margin:0;line-height:1.62;}
.t-note{
  font-family:var(--ui);font-size:.68rem;letter-spacing:.1em;color:var(--ink-soft);
  margin-top:1.6rem;padding-top:1.2rem;border-top:1px solid var(--line);font-style:normal;
}

/* ---------- included ---------- */
.inc-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:clamp(20px,2.6vw,34px);}
.inc-card{background:var(--paper);padding:clamp(26px,3vw,38px);border:1px solid var(--line);}
.section-alt .inc-card{background:var(--paper);}
.inc-num{
  font-family:var(--ui);font-size:.66rem;letter-spacing:.2em;color:var(--gold);display:block;margin-bottom:1.1rem;
}
.inc-card p{font-size:.98rem;color:var(--ink-soft);margin:0;}
.inc-card svg{width:26px;height:26px;stroke:var(--gold);fill:none;stroke-width:1.4;stroke-linecap:round;stroke-linejoin:round;margin-bottom:1rem;}
.byob{
  margin-top:clamp(28px,4vw,46px);background:var(--moss);color:#fff;
  padding:clamp(28px,4vw,46px);display:grid;grid-template-columns:auto 1fr;gap:clamp(20px,3vw,38px);align-items:center;
}
.byob .big{font-family:var(--display);font-size:clamp(2.2rem,5vw,3.6rem);line-height:1;color:var(--gold-soft);white-space:nowrap;}
.byob h3{color:#fff;margin-bottom:.5rem;}
.byob p{color:rgba(255,255,255,.78);margin:0;font-size:1.02rem;}

/* ---------- accommodation ---------- */
.stay-head{display:grid;grid-template-columns:1fr 1fr;gap:clamp(32px,6vw,80px);align-items:center;margin-bottom:clamp(40px,6vw,66px);}
.stay-head .frame{overflow:hidden;aspect-ratio:4/3;background:var(--sand);}
.stay-head img{width:100%;height:100%;object-fit:cover;}
.sleeps{font-family:var(--display);font-size:clamp(1.2rem,2.2vw,1.65rem);margin:1.2rem 0;}
.sleeps em{font-style:italic;color:var(--gold);}
.room-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:clamp(16px,2vw,26px);}
.room{border:1px solid var(--line);background:var(--paper);padding:clamp(20px,2.4vw,28px);display:flex;flex-direction:column;}
.room .rname{font-family:var(--display);font-size:1.08rem;font-weight:500;margin-bottom:.35rem;}
.room .rmeta{
  font-family:var(--ui);font-size:.63rem;letter-spacing:.14em;text-transform:uppercase;
  color:var(--gold);margin-bottom:.9rem;
}
.room p{font-size:.94rem;color:var(--ink-soft);margin:0 0 1.1rem;line-height:1.6;}
.room .beds{
  margin-top:auto;font-family:var(--ui);font-size:.68rem;letter-spacing:.12em;
  text-transform:uppercase;color:var(--ink);padding-top:.9rem;border-top:1px solid var(--line);
}

/* ---------- gallery + lightbox ---------- */
.gallery{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;}
.gallery button{
  border:0;padding:0;cursor:zoom-in;background:var(--sand);
  aspect-ratio:1/1;overflow:hidden;display:block;
}
.gallery img{width:100%;height:100%;object-fit:cover;transition:transform .9s var(--ease);}
.gallery button:hover img{transform:scale(1.05);}
.lightbox{
  position:fixed;inset:0;z-index:500;background:rgba(20,16,10,.95);
  display:none;place-items:center;padding:clamp(20px,5vw,64px);
}
.lightbox.open{display:grid;}
.lightbox img{max-width:100%;max-height:84vh;object-fit:contain;}
.lb-btn{
  position:absolute;background:none;border:1px solid rgba(255,255,255,.35);color:#fff;
  width:46px;height:46px;cursor:pointer;font-size:1.1rem;transition:background .25s,border-color .25s;
}
.lb-btn:hover{background:rgba(255,255,255,.12);border-color:#fff;}
.lb-close{top:clamp(16px,3vw,32px);right:clamp(16px,3vw,32px);}
.lb-prev{left:clamp(10px,2vw,28px);top:50%;transform:translateY(-50%);}
.lb-next{right:clamp(10px,2vw,28px);top:50%;transform:translateY(-50%);}
.lb-count{
  position:absolute;bottom:clamp(16px,3vw,30px);left:50%;transform:translateX(-50%);
  font-family:var(--ui);font-size:.68rem;letter-spacing:.2em;color:rgba(255,255,255,.65);
}

/* ---------- pricing ---------- */
.pricing{display:grid;grid-template-columns:.85fr 1.15fr;gap:clamp(36px,6vw,84px);align-items:start;}
.pricing .arch{aspect-ratio:3/4;position:sticky;top:110px;}
.price-table{width:100%;border-collapse:collapse;margin-top:1.4rem;}
.price-table caption{
  font-family:var(--ui);font-size:.66rem;letter-spacing:.2em;text-transform:uppercase;
  color:var(--ink-soft);text-align:left;padding-bottom:1rem;
}
.price-table th{
  font-family:var(--ui);font-size:.62rem;font-weight:500;letter-spacing:.16em;
  text-transform:uppercase;color:var(--ink-soft);text-align:right;
  padding:0 0 .8rem;border-bottom:1px solid var(--line);
}
.price-table th:first-child{text-align:left;}
.price-table td{
  padding:.85rem 0;border-bottom:1px solid var(--line);
  font-size:1rem;text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap;
}
.price-table td:first-child{text-align:left;white-space:normal;}
.price-table .qty{font-family:var(--ui);font-size:.66rem;letter-spacing:.1em;color:var(--ink-soft);display:block;}
.price-table tr.sum td{
  border-bottom:2px solid var(--ink);border-top:1px solid var(--ink);
  font-family:var(--display);font-size:1.18rem;padding-top:1.1rem;padding-bottom:1.1rem;
}
.price-table tr.venue td{background:rgba(184,150,90,.09);font-weight:500;}
.price-table tr.venue td:first-child{padding-left:.7rem;}
.price-table tr.venue td:last-child{padding-right:.7rem;}
.price-callout{
  margin-top:clamp(26px,3.4vw,40px);background:var(--moss);color:#fff;padding:clamp(26px,3.4vw,40px);
}
.price-callout .kr{font-family:var(--display);font-size:clamp(2rem,4.4vw,3.1rem);line-height:1;color:var(--gold-soft);}
.price-callout h3{color:#fff;font-size:1.3rem;margin:.6rem 0 .7rem;}
.price-callout p{color:rgba(255,255,255,.8);font-size:1rem;margin:0;}
.price-note{
  font-family:var(--ui);font-size:.72rem;letter-spacing:.04em;line-height:1.75;
  color:var(--ink-soft);margin-top:1.4rem;
}
.season{
  margin-top:1.4rem;border:1px solid var(--gold);padding:1.1rem 1.4rem;
  font-family:var(--ui);font-size:.74rem;letter-spacing:.05em;line-height:1.7;color:var(--ink);
}
.season b{font-weight:500;}

/* ---------- extras ---------- */
.extras{list-style:none;columns:2;column-gap:clamp(28px,4vw,58px);}
.extras li{
  break-inside:avoid;display:flex;justify-content:space-between;gap:1.4rem;
  padding:.8rem 0;border-bottom:1px solid var(--line);font-size:1rem;
}
.extras .kr{font-family:var(--ui);font-size:.86rem;color:var(--moss);white-space:nowrap;font-variant-numeric:tabular-nums;}

/* ---------- FAQ ---------- */
.faq-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 clamp(28px,4vw,62px);}
.faq-item{border-bottom:1px solid var(--line);}
.faq-item summary{
  list-style:none;cursor:pointer;padding:1.15rem 2.2rem 1.15rem 0;position:relative;
  font-family:var(--display);font-size:1.04rem;font-weight:500;line-height:1.45;
}
.faq-item summary::-webkit-details-marker{display:none;}
.faq-item .pm{
  position:absolute;right:0;top:1.15rem;color:var(--gold);font-family:var(--ui);
  font-size:1.1rem;line-height:1.3;transition:transform .3s var(--ease);
}
.faq-item[open] .pm{transform:rotate(45deg);}
.faq-item .ans{padding:0 2.2rem 1.3rem 0;}
.faq-item .ans p{font-size:.98rem;color:var(--ink-soft);margin:0 0 .7rem;line-height:1.68;}
.faq-item .ans p:last-child{margin-bottom:0;}

/* editorial placeholder — must not ship */
.tbd{
  background:#FFF3CD;color:#6b5600;border-left:3px solid #D9A400;
  padding:.5rem .8rem;font-family:var(--ui);font-size:.78rem;letter-spacing:.03em;display:block;
}

/* ---------- closing ---------- */
.closing{display:grid;grid-template-columns:1fr 1fr;gap:clamp(36px,6vw,84px);align-items:center;}
.closing .frame{overflow:hidden;aspect-ratio:4/5;background:var(--sand);}
.closing img{width:100%;height:100%;object-fit:cover;}
.closing .lead{font-family:var(--display);font-size:clamp(1.3rem,2.6vw,2rem);line-height:1.38;margin-bottom:1.4rem;}
.closing .lead em{font-style:italic;color:var(--moss);}
.signature{
  font-family:var(--display);font-style:italic;font-size:clamp(1.3rem,2.4vw,1.8rem);
  color:var(--moss);margin-top:1.8rem;
}

/* ---------- CTA + form ---------- */
.final-cta{position:relative;padding:clamp(80px,13vh,140px) 0;overflow:hidden;}
.final-cta .bg{position:absolute;inset:0;background-size:cover;background-position:center 38%;filter:brightness(.4) saturate(.85);}
.final-cta .inner{position:relative;z-index:2;max-width:980px;margin:0 auto;padding:0 clamp(20px,5vw,56px);}
.final-cta h2{color:#fff;}
.final-cta .lede{color:rgba(255,255,255,.76);margin:0 auto;}
.final-cta .eyebrow{color:var(--gold-soft);}
.form-card{
  margin-top:clamp(34px,5vw,56px);background:rgba(250,247,242,.97);
  -webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);
  padding:clamp(28px,4vw,50px);text-align:left;
}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.1rem 1.4rem;}
.field{display:flex;flex-direction:column;}
.field.full{grid-column:1 / -1;}
.field label{
  font-family:var(--ui);font-size:.66rem;font-weight:500;letter-spacing:.16em;
  text-transform:uppercase;color:var(--ink-soft);margin-bottom:.5rem;
}
.field label .req{color:var(--gold);}
.field input,.field select,.field textarea{
  font-family:var(--serif);font-size:1.02rem;color:var(--ink);
  background:#fff;border:1px solid var(--line);padding:.85rem 1rem;width:100%;
  transition:border-color .25s,box-shadow .25s;
}
.field textarea{resize:vertical;min-height:120px;}
.field input:focus,.field select:focus,.field textarea:focus{
  outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(184,150,90,.16);
}
.hp{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;}
.form-actions{display:flex;align-items:center;gap:1.4rem;flex-wrap:wrap;margin-top:1.6rem;}
.form-actions .btn{border:0;}
.form-fine{font-family:var(--ui);font-size:.72rem;color:var(--ink-soft);line-height:1.6;margin:0;}
.form-fine a{color:var(--moss);}
.notice{
  padding:1rem 1.2rem;margin-bottom:1.4rem;font-family:var(--ui);font-size:.86rem;line-height:1.6;
}
.notice-ok{background:rgba(58,74,53,.1);border-left:3px solid var(--moss);color:var(--moss-deep);}
.notice-err{background:rgba(176,101,74,.12);border-left:3px solid #B0654A;color:#7a4230;}
.alt-contact{
  margin-top:clamp(26px,3.4vw,40px);font-family:var(--ui);font-size:.76rem;
  letter-spacing:.1em;color:rgba(255,255,255,.66);
}
.alt-contact a{color:var(--gold-soft);}

/* ---------- footer ---------- */
footer{background:var(--ink);color:rgba(255,255,255,.55);padding:clamp(44px,6vw,70px) 0 clamp(26px,3vw,40px);}
.foot-top{display:flex;justify-content:space-between;align-items:center;gap:1.6rem;flex-wrap:wrap;padding-bottom:1.8rem;border-bottom:1px solid rgba(255,255,255,.12);}
.foot-logo{font-family:var(--display);font-size:1rem;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.8);}
.foot-links{display:flex;gap:1.7rem;flex-wrap:wrap;}
.foot-links a,.foot-bottom a{
  font-family:var(--ui);font-size:.68rem;letter-spacing:.13em;text-transform:uppercase;
  text-decoration:none;color:rgba(255,255,255,.45);transition:color .3s;
}
.foot-links a:hover,.foot-bottom a:hover{color:var(--gold-soft);}
.foot-bottom{
  display:flex;justify-content:space-between;gap:1.2rem;flex-wrap:wrap;padding-top:1.5rem;
  font-family:var(--ui);font-size:.7rem;letter-spacing:.06em;color:rgba(255,255,255,.35);
}

/* ---------- reveal ---------- */
.reveal{opacity:0;transform:translateY(26px);transition:opacity .9s var(--ease),transform .9s var(--ease);}
.reveal.in{opacity:1;transform:none;}
.d1{transition-delay:.12s;}.d2{transition-delay:.24s;}.d3{transition-delay:.36s;}
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.01ms !important;animation-iteration-count:1 !important;transition-duration:.01ms !important;}
  .reveal{opacity:1;transform:none;}
  .hero h1 .line>span{transform:none;}
  .hero-side,.hero-eyebrow{opacity:1;}
  .break{background-attachment:scroll;}
}

/* ---------- responsive ---------- */
@media (max-width:1100px){
  .hero-inner{grid-template-columns:1fr;align-items:start;gap:1.6rem;}
  .welcome,.expect,.days,.pricing,.stay-head,.closing{grid-template-columns:1fr;}
  .day-visual,.pricing .arch{position:static;}
  .pricing .arch{aspect-ratio:16/9;}
  .expect .mosaic{order:-1;}
  .inc-grid{grid-template-columns:1fr 1fr;}
  .room-grid{grid-template-columns:1fr 1fr;}
  .stats{grid-template-columns:repeat(3,1fr);gap:1.6rem 1rem;}
  .nav-links{display:none;}
}
@media (max-width:760px){
  body{font-size:18px;}
  .hero-inner{padding-bottom:clamp(96px,16vh,130px);}
  .badge{width:88px;height:88px;left:-4%;}
  .float{right:-3%;width:50%;}
  .stats{grid-template-columns:repeat(2,1fr);}
  .stat:last-child{grid-column:span 2;}
  .inc-grid,.room-grid,.faq-grid,.form-grid{grid-template-columns:1fr;}
  .extras{columns:1;}
  .gallery{grid-template-columns:repeat(2,1fr);}
  .gallery button:last-child{grid-column:span 2;aspect-ratio:16/10;}
  .byob{grid-template-columns:1fr;text-align:left;}
  .t-row{grid-template-columns:1fr;gap:.3rem;}
  .t-time{padding-top:0;}
  .day-tab{font-size:.66rem;letter-spacing:.1em;padding:.9rem .3rem;}
  .price-table td,.price-table th{font-size:.92rem;}
  .foot-top,.foot-bottom{flex-direction:column;align-items:flex-start;}
  .scroll-cue{display:none;}
}
</style>
</head>
<body <?php body_class(); ?>>

<header class="site-nav" id="siteNav">
  <a href="#top" class="nav-logo">Huser Gård</a>
  <ul class="nav-links">
    <li><a href="#welcome">The Place</a></li>
    <li><a href="#weekend">The Weekend</a></li>
    <li><a href="#barn">The Barn</a></li>
    <li><a href="#stay">Stay</a></li>
    <li><a href="#pricing">Pricing</a></li>
    <li><a href="#questions">Questions</a></li>
    <li><a href="<?php echo esc_url( $wi_url_no ); ?>" hreflang="nb-NO">Norsk</a></li>
  </ul>
  <a href="#enquire" class="nav-cta">Enquire</a>
</header>

<!-- ============ HERO ============ -->
<section class="hero" id="top">
  <div class="hero-bg">
    <div class="hero-slide on" style="background-image:url('<?php echo esc_url( $img['par_elv'] ); ?>');background-position:center 15%;"></div>
    <div class="hero-slide" style="background-image:url('<?php echo esc_url( $img['elv_bred'] ); ?>');background-position:55% center;"></div>
    <div class="hero-slide" style="background-image:url('<?php echo esc_url( $img['vielse_elv'] ); ?>');background-position:center 30%;"></div>
  </div>

  <div class="hero-inner">
    <div>
      <p class="hero-eyebrow">Huser Gård &amp; WonderInn Riverside · Fenstad, Norway</p>
      <h1>
        <span class="line"><span>Two nights.</span></span>
        <span class="line"><span>The whole farm.</span></span>
        <span class="line"><span><em>Yours alone.</em></span></span>
      </h1>
    </div>
    <div class="hero-side">
      <p>A hundred guests in the barn, vows down by the Vorma, twenty-five beds on the yard. Twenty minutes from Oslo Airport, and far enough from everything else.</p>
      <a href="#pricing" class="btn btn-light">See what it costs <span class="arr">→</span></a>
    </div>
  </div>

  <div class="hero-dots" id="heroDots">
    <button type="button" aria-label="Photo 1" aria-current="true"></button>
    <button type="button" aria-label="Photo 2"></button>
    <button type="button" aria-label="Photo 3"></button>
  </div>

  <div class="scroll-cue" aria-hidden="true"><span></span>Scroll</div>
</section>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <span>slow mornings</span><i>✦</i><span>the sound of the river</span><i>✦</i><span>a fire burning down</span><i>✦</i><span>alpacas in the field</span><i>✦</i><span>two whole days</span><i>✦</i><span>only your people</span><i>✦</i><span>a dance floor in the barn</span><i>✦</i>
    <span>slow mornings</span><i>✦</i><span>the sound of the river</span><i>✦</i><span>a fire burning down</span><i>✦</i><span>alpacas in the field</span><i>✦</i><span>two whole days</span><i>✦</i><span>only your people</span><i>✦</i><span>a dance floor in the barn</span><i>✦</i>
  </div>
</div>

<!-- ============ WELCOME ============ -->
<section class="section" id="welcome">
  <div class="wrap">
    <p class="intro-statement reveal">A place where the river runs <em>slowly</em>, the barn has seen generations, and the weekend belongs to <em>you alone</em>.</p>
    <p class="intro-sign reveal d1">Huservegen 128 · 2170 Fenstad · Norway</p>

    <div class="welcome">
      <div class="welcome-media reveal">
        <div class="arch">
          <img src="<?php echo esc_url( $img['brudepar'] ); ?>" alt="Couple at Huser Gård" loading="lazy" width="900" height="1200">
        </div>
        <div class="float">
          <img src="<?php echo esc_url( $img['gard'] ); ?>" alt="The fields and the river at Huser Gård" loading="lazy" width="800" height="600">
        </div>
        <div class="badge" aria-hidden="true">
          <svg viewBox="0 0 128 128">
            <defs><path id="wiCirc" d="M64,64 m-50,0 a50,50 0 1,1 100,0 a50,50 0 1,1 -100,0"/></defs>
            <text font-size="9" letter-spacing="3" fill="rgba(255,255,255,.85)" font-family="Inter, sans-serif">
              <textPath href="#wiCirc">WEDDINGS AT HUSER GÅRD · FENSTAD · </textPath>
            </text>
          </svg>
          <b>one<br>wedding<br>at a time</b>
        </div>
      </div>

      <div class="welcome-body">
        <span class="eyebrow reveal">Welcome</span>
        <h2 class="reveal d1">welcome to <em>Huser</em></h2>
        <p class="pull reveal d2">Your wedding is not one day on a tight schedule.</p>
        <p class="reveal">Huser Gård has stood here since long before most wedding traditions were invented. First church property, later a widow's seat, today a working farm where Erle and Jeremy have built something there is very little of: a place that carries its history without being frozen in it.</p>
        <p class="reveal">From Friday to Sunday the farm is yours. Not a hall you rent for eight hours, but an entire yard, with enough time for people to find their footing before the party has even begun.</p>
        <p class="all-yours reveal">The barn. The fields. The riverbank. The cabins. The fire pits. The quiet. <em>All of it yours.</em></p>
      </div>
    </div>
  </div>
</section>

<!-- ============ NUMBERS ============ -->
<div class="wrap" style="padding-bottom:clamp(60px,9vh,110px);">
  <div class="stats reveal">
    <div class="stat"><div class="num" data-count="100">100</div><div class="lbl">Seats in the barn</div></div>
    <div class="stat"><div class="num" data-count="25">25</div><div class="lbl">Beds on the yard</div></div>
    <div class="stat"><div class="num" data-count="20">20<span class="suf">min</span></div><div class="lbl">From Oslo Airport</div></div>
    <div class="stat"><div class="num" data-count="1">1</div><div class="lbl">Wedding at a time</div></div>
    <div class="stat"><div class="num" data-count="2">2</div><div class="lbl">Nights, Friday–Sunday</div></div>
  </div>
</div>

<!-- ============ WHAT YOU GET ============ -->
<section class="section section-alt" id="what">
  <div class="wrap expect">
    <div class="mosaic reveal">
      <div class="frame"><img src="<?php echo esc_url( $img['fjos_inne'] ); ?>" alt="Long tables set for dinner inside Kulturfjøset" loading="lazy" width="1200" height="750"></div>
      <div class="frame"><img src="<?php echo esc_url( $img['seremoni'] ); ?>" alt="Outdoor ceremony by the river" loading="lazy" width="800" height="1000"></div>
      <div class="frame"><img src="<?php echo esc_url( $img['jorder'] ); ?>" alt="The fields around Huser Gård" loading="lazy" width="800" height="1000"></div>
    </div>

    <div>
      <span class="eyebrow reveal">What you get</span>
      <h2 class="reveal d1">what <em>comes with it</em></h2>
      <p class="expect-words reveal d2">Unhurried. Private. <em>Entirely yours.</em> No package deal.</p>

      <ul class="checks reveal">
        <li><span class="n">i.</span><span><strong>The whole farm</strong> — one wedding at a time, no other guests on the yard</span></li>
        <li><span class="n">ii.</span><span><strong>Up to 100 seats</strong> inside, tables and chairs included</span></li>
        <li><span class="n">iii.</span><span><strong>25 beds</strong> across mirrored cabins, domes, the shepherd's hut and Mormorhuset</span></li>
        <li><span class="n">iv.</span><span><strong>Vows outdoors</strong> by the Vorma — or inside the barn if the weather turns</span></li>
        <li><span class="n">v.</span><span><strong>Bring whatever you want to drink</strong>, with no markup from us</span></li>
        <li><span class="n">vi.</span><span><strong>Free choice of supplier</strong> for catering, tableware and décor</span></li>
      </ul>

      <p class="reveal">Huser is not a function room with a set menu and a décor package. The barn is empty when you take it over, and that is deliberate. You bring the caterer you want, the drinks you want, and the décor you actually like.</p>
      <p class="reveal">It asks a little more of you. In return, it becomes your wedding rather than our standard version of one.</p>
    </div>
  </div>
</section>

<!-- ============ QUOTE ============ -->
<div class="break" style="background-image:url('<?php echo esc_url( $img['vorma'] ); ?>');" role="img" aria-label="The River Vorma running past the fields at Huser Gård">
  <blockquote class="reveal">
    <p>Coffee on the yard before anyone else is awake. Alpacas on the other side of the fence. <em>The river that has been here the whole time.</em></p>
    <cite>A weekend at Huser</cite>
  </blockquote>
</div>

<!-- ============ THE WEEKEND ============ -->
<section class="section" id="weekend">
  <div class="wrap">
    <div class="section-head center">
      <span class="eyebrow reveal">Friday to Sunday</span>
      <h2 class="reveal d1">how the weekend <em>might run</em></h2>
      <p class="lede reveal d2">An example, not a fixed plan. You set the times yourselves.</p>
    </div>

    <div class="days">
      <div class="day-visual reveal">
        <div class="arch">
          <img class="on" data-day="fri" src="<?php echo esc_url( $img['gard'] ); ?>" alt="Arriving at the yard at Huser Gård" loading="lazy">
          <img data-day="sat" src="<?php echo esc_url( $img['vielse_elv'] ); ?>" alt="Ceremony by the Vorma" loading="lazy">
          <img data-day="sun" src="<?php echo esc_url( $img['overnatting'] ); ?>" alt="Morning on the yard" loading="lazy">
        </div>
        <p class="day-caption" id="dayCaption">arrival and setup</p>
      </div>

      <div class="reveal d1">
        <div class="day-tabs" role="tablist" aria-label="Days of the wedding weekend">
          <button class="day-tab" role="tab" aria-selected="true"  aria-controls="p-fri" id="t-fri" data-day="fri" data-cap="arrival and setup">Friday</button>
          <button class="day-tab" role="tab" aria-selected="false" aria-controls="p-sat" id="t-sat" data-day="sat" data-cap="the day itself" tabindex="-1">Saturday</button>
          <button class="day-tab" role="tab" aria-selected="false" aria-controls="p-sun" id="t-sun" data-day="sun" data-cap="a slow ending" tabindex="-1">Sunday</button>
        </div>

        <div class="day-panel" role="tabpanel" id="p-fri" aria-labelledby="t-fri">
          <h3><em>Friday</em></h3>
          <p class="sub">Arrival and setup</p>
          <div class="t-row"><div class="t-time">3:00 PM</div><div><div class="t-title">Check-in</div><p class="t-desc">The cabins, the domes and Mormorhuset are ready. People arrive as they arrive, drop their bags and walk the yard.</p></div></div>
          <div class="t-row"><div class="t-time">4:00 PM</div><div><div class="t-title">Setting up the barn</div><p class="t-desc">The room is empty when you take it over. Tables and chairs for 100 are there; everything else is your call. If you need longer, an extra setup day can be booked for the day before.</p></div></div>
          <div class="t-row"><div class="t-time">7:00 PM</div><div><div class="t-title">An evening with no plan</div><p class="t-desc">The grill, the fire pit, and whoever came early. No speeches, no seating chart — just people getting the conversation out of the way before tomorrow.</p></div></div>
        </div>

        <div class="day-panel" role="tabpanel" id="p-sat" aria-labelledby="t-sat" hidden>
          <h3><em>Saturday</em></h3>
          <p class="sub">The day itself</p>
          <div class="t-row"><div class="t-time">9:00 AM</div><div><div class="t-title">Breakfast on the yard</div><p class="t-desc">Mormorhuset has two kitchens. Most people sort breakfast out themselves, slowly, with nobody chasing a schedule.</p></div></div>
          <div class="t-row"><div class="t-time">12:00</div><div><div class="t-title">Getting ready</div><p class="t-desc">The bridal suite at Huser can be booked as an add-on, with room for the whole party to get ready in one place.</p></div></div>
          <div class="t-row"><div class="t-time">2:00 PM</div><div><div class="t-title">Vows by the Vorma</div><p class="t-desc">Down at the river, fields on either side and the water behind you. If the weather turns, we move into the barn.</p></div></div>
          <div class="t-row"><div class="t-time">3:00 PM</div><div><div class="t-title">Congratulations outside</div><p class="t-desc">Bubbles on the yard while the photographer steals you for half an hour. Nobody drifts off — there is nowhere else to be.</p></div></div>
          <div class="t-row"><div class="t-time">5:00 PM</div><div><div class="t-title">Dinner in Kulturfjøset</div><p class="t-desc">Long tables under the rafters. Your caterer, your menu, your wine. We provide the room, the tables and the chairs.</p></div></div>
          <div class="t-row"><div class="t-time">9:00 PM</div><div><div class="t-title">Dancing and fire</div><p class="t-desc">The barn floor can take it. Outside, the fire pit is there for anyone who wants a break from the music.</p></div></div>
        </div>

        <div class="day-panel" role="tabpanel" id="p-sun" aria-labelledby="t-sun" hidden>
          <h3><em>Sunday</em></h3>
          <p class="sub">A slow ending</p>
          <div class="t-row"><div class="t-time">10:00 AM</div><div><div class="t-title">Breakfast and the aftermath</div><p class="t-desc">The best hour of the whole weekend, by most accounts. Coffee, leftovers from last night, and people who finally have time.</p></div></div>
          <div class="t-row"><div class="t-time">12:00</div><div><div class="t-title">Check-out</div><p class="t-desc">The barn is handed back the way you took it on. If you would rather skip the clean-up, we can do it — booked as an add-on.</p></div></div>
          <p class="t-note">In June, July and August, weekends are offered as two nights only, Friday to Sunday.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ THE BARN ============ -->
<section class="section section-alt" id="barn">
  <div class="wrap">
    <div class="section-head center">
      <span class="eyebrow reveal">Kulturfjøset</span>
      <h2 class="reveal d1">big enough for everyone, <em>small enough to matter</em></h2>
      <p class="lede reveal d2">The heart of the farm takes over 100 guests without the evening stopping feeling like yours.</p>
    </div>

    <div class="inc-grid">
      <div class="inc-card reveal">
        <span class="inc-num">01</span>
        <svg viewBox="0 0 24 24"><path d="M3 10h18M5 10V6a2 2 0 012-2h10a2 2 0 012 2v4M4 10v10M20 10v10M4 20h16"/></svg>
        <h4>Tables and chairs for 100</h4>
        <p>Rectangular folding tables and chairs are included in the hire. How they stand is entirely up to you.</p>
      </div>
      <div class="inc-card reveal d1">
        <span class="inc-num">02</span>
        <svg viewBox="0 0 24 24"><path d="M12 3v4M8 5l1.5 2.5M16 5l-1.5 2.5M5 10h14l-1.2 9.2a2 2 0 01-2 1.8H8.2a2 2 0 01-2-1.8z"/></svg>
        <h4>Your own caterer</h4>
        <p>Food and tableware come from whichever supplier you choose. We stay out of the menu entirely.</p>
      </div>
      <div class="inc-card reveal d2">
        <span class="inc-num">03</span>
        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 20V9"/></svg>
        <h4>An empty room</h4>
        <p>The barn is empty on handover. The décor is yours to do, exactly the way you want it.</p>
      </div>
    </div>

    <div class="byob reveal">
      <div class="big">0 %</div>
      <div>
        <h3>Bring whatever you want to drink</h3>
        <p>No markup, no bar package, no minimum spend. For a hundred guests this is the single line that separates Huser most sharply from a traditional venue — and it is worth doing the maths on before you compare prices anywhere.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ STAY ============ -->
<section class="section" id="stay">
  <div class="wrap">
    <div class="stay-head">
      <div class="frame reveal">
        <img src="<?php echo esc_url( $img['overnatting'] ); ?>" alt="Mirrored glass cabin by the river at WonderInn Riverside" loading="lazy" width="1200" height="900">
      </div>
      <div>
        <span class="eyebrow reveal">Accommodation</span>
        <h2 class="reveal d1">stay until <em>Sunday</em></h2>
        <p class="reveal d2">The best weddings don't end at midnight. On the yard there are mirrored glass cabins down by the river, two glamping domes, a shepherd's hut with a bathtub, and Mormorhuset with two apartments.</p>
        <p class="sleeps reveal">Twenty-five beds in all, <em>on the farm itself</em>.</p>
        <p class="reveal">Guests can book and pay for their own cabin directly. It is the most common arrangement, and the one that changes your total the most.</p>
      </div>
    </div>

    <div class="room-grid">
      <div class="room reveal">
        <div class="rname">The mirrored cabins</div>
        <div class="rmeta">Koti · Mara · Lush</div>
        <p>Three mirror-clad cabins down by the river. The same cabins WonderInn is known for.</p>
        <div class="beds">3 cabins · 2 people each</div>
      </div>
      <div class="room reveal d1">
        <div class="rname">The glamping domes</div>
        <div class="rmeta">Pano &amp; Nest</div>
        <p>Two domes at the edge of the woods. Pano has a double bed for two; Nest takes two adults and one or two children.</p>
        <div class="beds">2 domes · 4–6 people</div>
      </div>
      <div class="room reveal d2">
        <div class="rname">Boho Shepherd's Hut</div>
        <div class="rmeta">The hut</div>
        <p>One shepherd's hut with its own indoor bathroom and a bathtub. The obvious candidate for the bridal suite.</p>
        <div class="beds">1 hut · 2 people</div>
      </div>
      <div class="room reveal d3">
        <div class="rname">Mormorhuset</div>
        <div class="rmeta">Two apartments</div>
        <p>Two apartments with three bedrooms, a bathroom and a kitchen each. Family usually ends up here, and so does breakfast.</p>
        <div class="beds">2 apartments · up to 12 people</div>
      </div>
    </div>
  </div>
</section>

<!-- ============ GALLERY ============ -->
<section class="section section-blush" id="gallery">
  <div class="wrap">
    <div class="section-head center">
      <span class="eyebrow reveal">Photos</span>
      <h2 class="reveal d1">from the farm</h2>
      <p class="lede reveal d2">Tap a photo to see it larger.</p>
    </div>
    <div class="gallery" id="galleri-grid">
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['brudepar'] ); ?>" alt="Couple at Huser Gård" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['vielse_elv'] ); ?>" alt="Ceremony by the river" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['seremoni'] ); ?>" alt="Outdoor ceremony" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['fjos_inne'] ); ?>" alt="Kulturfjøset set for dinner" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['fjos_detalj'] ); ?>" alt="Detail from the barn" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['par_elv'] ); ?>" alt="Couple by the river" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['vorma'] ); ?>" alt="The Vorma at Huser Gård" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['jorder'] ); ?>" alt="The fields around the farm" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['overnatting'] ); ?>" alt="Accommodation on the yard" loading="lazy"></button>
    </div>
  </div>
</section>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Photo viewer">
  <button type="button" class="lb-btn lb-close" aria-label="Close">✕</button>
  <button type="button" class="lb-btn lb-prev" aria-label="Previous photo">←</button>
  <img id="lbImg" alt="">
  <button type="button" class="lb-btn lb-next" aria-label="Next photo">→</button>
  <div class="lb-count" id="lbCount"></div>
</div>

<!-- ============ PRICING ============ -->
<section class="section" id="pricing">
  <div class="wrap pricing">
    <div class="arch reveal">
      <img src="<?php echo esc_url( $img['gard'] ); ?>" alt="Huser Gård with the river behind" loading="lazy" width="900" height="1200">
    </div>

    <div>
      <span class="eyebrow reveal">Pricing 2027</span>
      <h2 class="reveal d1">what it <em>costs</em></h2>
      <p class="lede reveal d2">All of it is here. No package prices you have to ask for.</p>

      <table class="price-table reveal">
        <caption>Weekend 2027 · all prices in NOK</caption>
        <thead>
          <tr><th scope="col">Hire</th><th scope="col">One night</th><th scope="col">Two nights</th></tr>
        </thead>
        <tbody>
          <tr class="venue">
            <td><strong>Kulturfjøset</strong><span class="qty">The barn, with tables and chairs for 100</span></td>
            <td>32&nbsp;200</td><td>36&nbsp;900</td>
          </tr>
          <tr><td>Mirrored glass cabins<span class="qty">Koti, Mara, Lush — price per cabin</span></td><td>4&nbsp;450</td><td>7&nbsp;900</td></tr>
          <tr><td>Boho Shepherd's Hut<span class="qty">2 people, own bathroom with bathtub</span></td><td>2&nbsp;950</td><td>5&nbsp;550</td></tr>
          <tr><td>Glamping dome Nest<span class="qty">2 adults + 1–2 children</span></td><td>3&nbsp;550</td><td>5&nbsp;900</td></tr>
          <tr><td>Glamping dome Pano<span class="qty">2 people</span></td><td>2&nbsp;950</td><td>5&nbsp;550</td></tr>
          <tr><td>Mormorhuset, ground floor<span class="qty">3 bedrooms, bathroom and kitchen</span></td><td>4&nbsp;950</td><td>8&nbsp;450</td></tr>
          <tr><td>Mormorhuset, first floor<span class="qty">3 bedrooms, bathroom and kitchen</span></td><td>4&nbsp;950</td><td>8&nbsp;450</td></tr>
          <tr><td><em>All accommodation combined</em><span class="qty">25 beds</span></td><td>32&nbsp;700</td><td>57&nbsp;600</td></tr>
          <tr class="sum"><td>The whole farm</td><td>64&nbsp;900</td><td>94&nbsp;500</td></tr>
        </tbody>
      </table>

      <div class="price-callout reveal">
        <div class="kr">36&nbsp;900</div>
        <h3>This is often your entire cost</h3>
        <p>Most couples let guests book and pay for their own cabin. You then pay for Kulturfjøset, and the 57&nbsp;600 for accommodation is spread across the people actually sleeping here. Work out both before you compare us with anywhere else.</p>
      </div>

      <p class="season reveal"><b>High season:</b> June, July and August. In those months, weekends are offered as two nights only, Friday to Sunday.</p>

      <p class="price-note reveal">
        Prices are for weekends in 2027, in Norwegian kroner. Catering, tableware, décor and drinks come on top and are arranged by you — drinks may be brought in with no markup.
        <span class="tbd">TO ADD: VAT treatment, deposit and payment schedule, cancellation terms.</span>
      </p>
    </div>
  </div>
</section>

<!-- ============ ADD-ONS ============ -->
<section class="section section-alt" id="addons">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow reveal">Add-ons</span>
      <h2 class="reveal d1">what you can <em>add on</em></h2>
      <p class="lede reveal d2">Booked with the hire, or later on in the planning.</p>
    </div>
    <ul class="extras reveal">
      <li><span>Bridal suite and ceremony at Huser</span><span class="kr">3 500</span></li>
      <li><span>Extra setup day before the party</span><span class="kr">3 450</span></li>
      <li><span>Clean-up and waste removal</span><span class="kr">3 450</span></li>
      <li><span>Sound system, basic</span><span class="kr">950</span></li>
      <li><span>Sound system, deluxe</span><span class="kr">2 450</span></li>
      <li><span>Projector and screen</span><span class="kr">500</span></li>
      <li><span>Wedding car, vintage MG</span><span class="kr">3 450</span></li>
      <li><span>Bride vs. Groom beer pong</span><span class="kr">950</span></li>
      <li><span>Telephone voice recorder</span><span class="kr">500</span></li>
    </ul>
    <p class="price-note reveal" style="margin-top:1.6rem;">All add-on prices in NOK.</p>
  </div>
</section>

<!-- ============ QUESTIONS ============ -->
<section class="section" id="questions">
  <div class="wrap">
    <div class="section-head center">
      <span class="eyebrow reveal">Questions</span>
      <h2 class="reveal d1">what people <em>ask</em></h2>
    </div>

    <div class="faq-grid reveal">
      <div>
        <details class="faq-item" open><summary>How many guests is there room for?<span class="pm">+</span></summary><div class="ans"><p>Up to 100 seated inside Kulturfjøset, plus a large outdoor area. For standing and mingling outside, the yard takes more.</p></div></details>

        <details class="faq-item"><summary>How many can sleep on the farm?<span class="pm">+</span></summary><div class="ans"><p>25 beds across three mirrored glass cabins, two glamping domes, the shepherd's hut, and the two apartments in Mormorhuset.</p></div></details>

        <details class="faq-item"><summary>What about guests who can't sleep here?<span class="pm">+</span></summary><div class="ans"><p>With 100 guests and 25 beds, most people travel home the same evening. The farm is 20 minutes from Oslo Airport and a short drive from Oslo, so it is manageable for most.</p><p class="tbd">TO ADD: names of the nearest hotels with rough driving times, and whether you recommend or arrange a shuttle.</p></div></details>

        <details class="faq-item"><summary>Can we bring our own drinks?<span class="pm">+</span></summary><div class="ans"><p>Yes. Any drinks may be brought in, and we take no markup. There is no bar package and no minimum spend.</p></div></details>

        <details class="faq-item"><summary>Do you provide the food?<span class="pm">+</span></summary><div class="ans"><p>No. Catering and tableware are ordered from whichever supplier you choose. We don't get involved in the menu.</p><p class="tbd">TO ADD: do you have a list of caterers who know the barn? It is one of the first things couples ask for.</p></div></details>

        <details class="faq-item"><summary>Is décor included?<span class="pm">+</span></summary><div class="ans"><p>No. The room is empty on handover and the décor is yours to do. Rectangular folding tables and chairs for 100 people are included in the hire.</p></div></details>

        <details class="faq-item"><summary>Can we marry outdoors?<span class="pm">+</span></summary><div class="ans"><p>Yes, down by the Vorma. A bridal suite and ceremony at Huser can be booked as an add-on for 3 500 NOK.</p></div></details>

        <details class="faq-item"><summary>What happens if it rains?<span class="pm">+</span></summary><div class="ans"><p>The ceremony moves into Kulturfjøset, which seats the whole party anyway.</p></div></details>
      </div>

      <div>
        <details class="faq-item"><summary>When do we get access, and when do we leave?<span class="pm">+</span></summary><div class="ans"><p class="tbd">TO ADD: exact check-in and check-out. The times in the example weekend above (3:00 PM and 12:00) are assumed, not confirmed — correct them or confirm them.</p><p>If you need more time to set up, an extra setup day the day before can be booked for 3 450 NOK.</p></div></details>

        <details class="faq-item"><summary>Can guests book and pay for the cabins themselves?<span class="pm">+</span></summary><div class="ans"><p>Yes, and it is the most common arrangement. You then pay for Kulturfjøset, while the 57 600 for accommodation is spread across the people actually sleeping here.</p></div></details>

        <details class="faq-item"><summary>How late can we play music?<span class="pm">+</span></summary><div class="ans"><p class="tbd">TO ADD: the time music must be turned down or moved indoors, and whether it applies outdoors, indoors or both. This is one of the questions couples ask before booking.</p></div></details>

        <details class="faq-item"><summary>Is there parking?<span class="pm">+</span></summary><div class="ans"><p>Yes, there is a large car park on site.</p><p class="tbd">TO ADD: roughly how many cars.</p></div></details>

        <details class="faq-item"><summary>What does it take to hold a date?<span class="pm">+</span></summary><div class="ans"><p class="tbd">TO ADD: deposit, when it falls due, the rest of the payment schedule, and cancellation terms. Without this paragraph everyone has to email to find out, and a good share simply won't.</p></div></details>

        <details class="faq-item"><summary>Can we visit before booking?<span class="pm">+</span></summary><div class="ans"><p>Yes. Get in touch and we'll arrange a time. The barn is much easier to understand once you're standing in it.</p></div></details>

        <details class="faq-item"><summary>Is the farm accessible?<span class="pm">+</span></summary><div class="ans"><p>Yes, the grounds are set up so all guests can get around.</p><p class="tbd">TO ADD: does this cover the cabins and the barn as well, or only the outdoor areas? Be specific here.</p></div></details>

        <details class="faq-item"><summary>How do we pay?<span class="pm">+</span></summary><div class="ans"><p>We accept card payments.</p><p class="tbd">TO ADD: invoicing, instalments, and what applies to add-ons booked along the way.</p></div></details>
      </div>
    </div>
  </div>
</section>

<!-- ============ CLOSING ============ -->
<section class="section section-blush" id="closing">
  <div class="wrap closing">
    <div class="frame reveal">
      <img src="<?php echo esc_url( $img['jorder'] ); ?>" alt="The fields and the river at Huser Gård" loading="lazy" width="900" height="1125">
    </div>
    <div>
      <p class="lead reveal">We take one wedding at a time, and that is <em>deliberate</em>.</p>
      <p class="reveal">It means your weekend isn't shared with anyone, that we get to know you before the day arrives, and that the farm stays yours for as long as you're here.</p>
      <p class="reveal">We're looking forward to making it a day you won't forget.</p>
      <p class="signature reveal">Jeremy and Erle</p>
    </div>
  </div>
</section>

<!-- ============ ENQUIRE ============ -->
<section class="final-cta" id="enquire">
  <div class="bg" style="background-image:url('<?php echo esc_url( $img['par_elv'] ); ?>');" role="img" aria-label="Couple by the River Vorma"></div>
  <div class="inner">
    <div class="center">
      <span class="eyebrow reveal">Get in touch</span>
      <h2 class="reveal d1">See if your date <em>is free</em></h2>
      <p class="lede reveal d2">Tell us when you're thinking, how many of you there are, and whether guests will be sleeping here. We'll come back with what actually applies to that weekend.</p>
    </div>

    <div class="form-card reveal d3">
      <?php if ( 'ok' === $wi_notice ) : ?>
        <p class="notice notice-ok">Thank you — your enquiry has been sent. We usually reply within a couple of days.</p>
      <?php elseif ( 'error' === $wi_notice ) : ?>
        <p class="notice notice-err">Something went wrong. Check that your name and email address are filled in correctly, or email us directly.</p>
      <?php endif; ?>

      <form method="post" action="<?php echo esc_url( get_permalink() ); ?>#enquire" novalidate>
        <?php wp_nonce_field( 'wi_wedding_send', 'wi_wedding_nonce' ); ?>
        <div class="hp" aria-hidden="true">
          <label for="wi_website">Leave this field empty</label>
          <input type="text" id="wi_website" name="wi_website" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-grid">
          <div class="field">
            <label for="wi_name">Name <span class="req">*</span></label>
            <input type="text" id="wi_name" name="wi_name" required autocomplete="name">
          </div>
          <div class="field">
            <label for="wi_email">Email <span class="req">*</span></label>
            <input type="email" id="wi_email" name="wi_email" required autocomplete="email">
          </div>
          <div class="field">
            <label for="wi_phone">Phone</label>
            <input type="tel" id="wi_phone" name="wi_phone" autocomplete="tel">
          </div>
          <div class="field">
            <label for="wi_date">Preferred date</label>
            <input type="date" id="wi_date" name="wi_date">
          </div>
          <div class="field">
            <label for="wi_guests">Number of guests</label>
            <select id="wi_guests" name="wi_guests">
              <option value="">Choose</option>
              <option>Under 40</option>
              <option>40–70</option>
              <option>70–100</option>
              <option>Over 100</option>
            </select>
          </div>
          <div class="field">
            <label for="wi_beds">Accommodation</label>
            <select id="wi_beds" name="wi_beds">
              <option value="">Choose</option>
              <option>Guests will book their own cabins</option>
              <option>We want to hire the whole farm</option>
              <option>Venue only, no accommodation</option>
              <option>Not sure yet</option>
            </select>
          </div>
          <div class="field full">
            <label for="wi_msg">Anything else we should know?</label>
            <textarea id="wi_msg" name="wi_msg" rows="5"></textarea>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-gold">Send enquiry <span class="arr">→</span></button>
          <p class="form-fine">We only use your details to reply. You can also email <a href="mailto:post@wonderinn.no">post@wonderinn.no</a>.</p>
        </div>
      </form>
    </div>

    <p class="alt-contact center">Huservegen 128, 2170 Fenstad, Norway · <a href="mailto:post@wonderinn.no">post@wonderinn.no</a> · <a href="https://www.instagram.com/wonderinn_norway/" target="_blank" rel="noopener">@wonderinn_norway</a></p>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="foot-top">
      <span class="foot-logo">Huser Gård &amp; WonderInn Riverside</span>
      <nav class="foot-links" aria-label="Footer">
        <a href="#weekend">The Weekend</a><a href="#barn">The Barn</a><a href="#stay">Stay</a><a href="#pricing">Pricing</a><a href="#enquire">Enquire</a><a href="<?php echo esc_url( $wi_url_no ); ?>" hreflang="nb-NO">Norsk</a>
      </nav>
    </div>
    <div class="foot-bottom">
      <span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> WonderInn Riverside · Huservegen 128, 2170 Fenstad, Norway</span>
      <span><a href="mailto:post@wonderinn.no">post@wonderinn.no</a></span>
    </div>
  </div>
</footer>
<script>
(function () {
  'use strict';

  /* ---------- nav ---------- */
  var nav = document.getElementById('siteNav');
  function navState() { nav.classList.toggle('scrolled', window.scrollY > 60); }
  document.addEventListener('scroll', navState, { passive: true });
  navState();

  /* ---------- reveal ---------- */
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });

  /* ---------- hero slideshow ----------
     Note: the internal function is showSlide, not setSlide. A global
     setSlide that calls itself recurses until the stack overflows. */
  var slides = Array.prototype.slice.call(document.querySelectorAll('.hero-slide'));
  var dots   = Array.prototype.slice.call(document.querySelectorAll('#heroDots button'));
  var cur = 0, heroTimer = null;

  function showSlide(i) {
    if (!slides.length || i === cur) { return; }
    slides[cur].classList.remove('on');
    if (dots[cur]) { dots[cur].removeAttribute('aria-current'); }
    cur = (i + slides.length) % slides.length;
    slides[cur].classList.add('on');
    if (dots[cur]) { dots[cur].setAttribute('aria-current', 'true'); }
  }
  function startHero() {
    stopHero();
    if (slides.length > 1) { heroTimer = setInterval(function () { showSlide(cur + 1); }, 6000); }
  }
  function stopHero() { if (heroTimer) { clearInterval(heroTimer); heroTimer = null; } }

  dots.forEach(function (dot, i) {
    dot.addEventListener('click', function () { showSlide(i); startHero(); });
  });
  document.addEventListener('visibilitychange', function () {
    if (document.hidden) { stopHero(); } else { startHero(); }
  });
  startHero();

  /* ---------- count-up numbers ---------- */
  var statIO = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) { return; }
      e.target.querySelectorAll('[data-count]').forEach(function (el) {
        var end = parseInt(el.dataset.count, 10);
        var suffix = el.querySelector('.suf');
        var suffixHTML = suffix ? suffix.outerHTML : '';
        var t0 = performance.now(), dur = 1400;
        function tick(t) {
          var p = Math.min((t - t0) / dur, 1);
          var val = Math.round(end * (1 - Math.pow(1 - p, 3)));
          el.innerHTML = val + suffixHTML;
          if (p < 1) { requestAnimationFrame(tick); }
        }
        requestAnimationFrame(tick);
      });
      statIO.unobserve(e.target);
    });
  }, { threshold: 0.4 });
  document.querySelectorAll('.stats').forEach(function (el) { statIO.observe(el); });

  /* ---------- weekend programme: tabs ---------- */
  var tabs    = Array.prototype.slice.call(document.querySelectorAll('.day-tab'));
  var caption = document.getElementById('dayCaption');
  var dayImgs = Array.prototype.slice.call(document.querySelectorAll('.day-visual img'));

  function selectDay(tab) {
    tabs.forEach(function (t) {
      var active = (t === tab);
      t.setAttribute('aria-selected', active ? 'true' : 'false');
      t.tabIndex = active ? 0 : -1;
      var panel = document.getElementById(t.getAttribute('aria-controls'));
      if (panel) { panel.hidden = !active; }
    });
    dayImgs.forEach(function (im) { im.classList.toggle('on', im.dataset.day === tab.dataset.day); });
    if (caption) { caption.textContent = tab.dataset.cap || ''; }
  }

  tabs.forEach(function (tab, i) {
    tab.addEventListener('click', function () { selectDay(tab); });
    tab.addEventListener('keydown', function (ev) {
      var next = null;
      if (ev.key === 'ArrowRight') { next = tabs[(i + 1) % tabs.length]; }
      if (ev.key === 'ArrowLeft')  { next = tabs[(i - 1 + tabs.length) % tabs.length]; }
      if (ev.key === 'Home')       { next = tabs[0]; }
      if (ev.key === 'End')        { next = tabs[tabs.length - 1]; }
      if (next) { ev.preventDefault(); selectDay(next); next.focus(); }
    });
  });

  /* ---------- gallery / lightbox ---------- */
  var lb      = document.getElementById('lightbox');
  var lbImg   = document.getElementById('lbImg');
  var lbCount = document.getElementById('lbCount');
  var shots   = Array.prototype.slice.call(document.querySelectorAll('#galleri-grid button'));
  var at = 0, lastFocus = null;

  function paint() {
    var src = shots[at].querySelector('img');
    lbImg.src = src.src;
    lbImg.alt = src.alt;
    lbCount.textContent = (at + 1) + ' / ' + shots.length;
  }
  function openLb(i) {
    at = i; lastFocus = document.activeElement;
    paint(); lb.classList.add('open');
    document.body.style.overflow = 'hidden';
    lb.querySelector('.lb-close').focus();
  }
  function closeLb() {
    lb.classList.remove('open');
    document.body.style.overflow = '';
    if (lastFocus) { lastFocus.focus(); }
  }
  function step(d) { at = (at + d + shots.length) % shots.length; paint(); }

  shots.forEach(function (b, i) { b.addEventListener('click', function () { openLb(i); }); });
  lb.querySelector('.lb-close').addEventListener('click', closeLb);
  lb.querySelector('.lb-prev').addEventListener('click', function () { step(-1); });
  lb.querySelector('.lb-next').addEventListener('click', function () { step(1); });
  lb.addEventListener('click', function (e) { if (e.target === lb) { closeLb(); } });
  document.addEventListener('keydown', function (e) {
    if (!lb.classList.contains('open')) { return; }
    if (e.key === 'Escape')     { closeLb(); }
    if (e.key === 'ArrowLeft')  { step(-1); }
    if (e.key === 'ArrowRight') { step(1); }
  });
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
