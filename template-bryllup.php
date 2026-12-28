<?php
/**
 * Template Name: Bryllup
 *
 * Huser Gård & WonderInn Riverside — bryllupspakker.
 * Selvstendig sidemal. Håndterer sitt eget skjema via admin-post-mønsteret.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/* -------------------------------------------------------------
   SKJEMA: behandles før noe sendes til nettleseren (redirect).
   ------------------------------------------------------------- */
$wi_notice = '';

if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && isset( $_POST['wi_bryllup_nonce'] ) ) {

	// Honeypot: fylt ut = bot. Vi later som alt gikk bra.
	$wi_trap = isset( $_POST['wi_website'] ) ? trim( wp_unslash( $_POST['wi_website'] ) ) : '';

	if ( '' === $wi_trap && wp_verify_nonce( $_POST['wi_bryllup_nonce'], 'wi_bryllup_send' ) ) {

		$wi_navn    = sanitize_text_field( wp_unslash( $_POST['wi_navn']    ?? '' ) );
		$wi_epost   = sanitize_email(      wp_unslash( $_POST['wi_epost']   ?? '' ) );
		$wi_tlf     = sanitize_text_field( wp_unslash( $_POST['wi_tlf']     ?? '' ) );
		$wi_dato    = sanitize_text_field( wp_unslash( $_POST['wi_dato']    ?? '' ) );
		$wi_gjester = sanitize_text_field( wp_unslash( $_POST['wi_gjester'] ?? '' ) );
		$wi_senger  = sanitize_text_field( wp_unslash( $_POST['wi_senger']  ?? '' ) );
		$wi_melding = sanitize_textarea_field( wp_unslash( $_POST['wi_melding'] ?? '' ) );

		if ( $wi_navn && is_email( $wi_epost ) ) {

			$wi_body  = "Ny bryllupsforespørsel fra nettsiden\n\n";
			$wi_body .= "Navn:               $wi_navn\n";
			$wi_body .= "E-post:             $wi_epost\n";
			$wi_body .= "Telefon:            $wi_tlf\n";
			$wi_body .= "Ønsket dato:        $wi_dato\n";
			$wi_body .= "Antall gjester:     $wi_gjester\n";
			$wi_body .= "Overnatting:        $wi_senger\n\n";
			$wi_body .= "Melding:\n$wi_melding\n";

			wp_mail(
				'post@wonderinn.no',
				'Bryllupsforespørsel — ' . ( $wi_dato ? $wi_dato : 'dato ikke oppgitt' ) . ' — ' . $wi_navn,
				$wi_body,
				array(
					'Content-Type: text/plain; charset=UTF-8',
					'Reply-To: ' . $wi_navn . ' <' . $wi_epost . '>',
				)
			);

			wp_safe_redirect( add_query_arg( 'sendt', '1', get_permalink() ) . '#kontakt' );
			exit;
		}

		$wi_notice = 'feil';
	}
}

if ( isset( $_GET['sendt'] ) && '1' === $_GET['sendt'] ) {
	$wi_notice = 'ok';
}

/* -------------------------------------------------------------
   SETT DISSE når begge sidene er publisert. De styrer hreflang,
   som forteller Google at de to sidene er samme innhold på to
   språk. Står de feil, får dere samme problem som den gamle
   /nl/-siden: engelsk innhold under en nederlandsk sti.
   ------------------------------------------------------------- */
$wi_url_no = 'https://wonderinn.no/bryllup/';
$wi_url_en = 'https://wonderinn.no/en/weddings/';

/* Bildebase — alt ligger allerede i mediebiblioteket. */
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
<meta property="og:locale" content="nb_NO">
<meta property="og:site_name" content="WonderInn">
<meta property="og:title" content="Bryllup på Huser Gård — WonderInn Riverside">
<meta property="og:description" content="Hele gården for dere selv i to døgn. 100 sitteplasser i Kulturfjøset, vielse ved Vorma, 25 senger på tunet. 20 minutter fra Gardermoen.">
<meta property="og:image" content="<?php echo esc_url( $img['par_elv'] ); ?>">
<meta property="og:image:alt" content="Brudepar ved Vorma på Huser Gård">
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
  <a href="#topp" class="nav-logo">Huser Gård</a>
  <ul class="nav-links">
    <li><a href="#velkommen">Stedet</a></li>
    <li><a href="#helgen">Helgen</a></li>
    <li><a href="#fjoset">Fjøset</a></li>
    <li><a href="#overnatting">Overnatting</a></li>
    <li><a href="#priser">Priser</a></li>
    <li><a href="#sporsmal">Spørsmål</a></li>
    <li><a href="<?php echo esc_url( $wi_url_en ); ?>" hreflang="en">English</a></li>
  </ul>
  <a href="#kontakt" class="nav-cta">Send forespørsel</a>
</header>

<!-- ============ HERO ============ -->
<section class="hero" id="topp">
  <div class="hero-bg">
    <div class="hero-slide on" style="background-image:url('<?php echo esc_url( $img['par_elv'] ); ?>');background-position:center 15%;"></div>
    <div class="hero-slide" style="background-image:url('<?php echo esc_url( $img['elv_bred'] ); ?>');background-position:55% center;"></div>
    <div class="hero-slide" style="background-image:url('<?php echo esc_url( $img['vielse_elv'] ); ?>');background-position:center 30%;"></div>
  </div>

  <div class="hero-inner">
    <div>
      <p class="hero-eyebrow">Huser Gård &amp; WonderInn Riverside · Fenstad</p>
      <h1>
        <span class="line"><span>To netter.</span></span>
        <span class="line"><span>Hele gården.</span></span>
        <span class="line"><span><em>Bare dere.</em></span></span>
      </h1>
    </div>
    <div class="hero-side">
      <p>Hundre gjester i Kulturfjøset, vielse nede ved Vorma og tjuefem senger på tunet. Tjue minutter fra Gardermoen, og langt nok unna alt det andre.</p>
      <a href="#priser" class="btn btn-light">Se hva det koster <span class="arr">→</span></a>
    </div>
  </div>

  <div class="hero-dots" id="heroDots">
    <button type="button" aria-label="Bilde 1" aria-current="true"></button>
    <button type="button" aria-label="Bilde 2"></button>
    <button type="button" aria-label="Bilde 3"></button>
  </div>

  <div class="scroll-cue" aria-hidden="true"><span></span>Bla ned</div>
</section>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <span>stille morgener</span><i>✦</i><span>lyden av elva</span><i>✦</i><span>bålet som brenner ned</span><i>✦</i><span>alpakkaer på jordet</span><i>✦</i><span>to hele døgn</span><i>✦</i><span>bare deres folk</span><i>✦</i><span>dansegulv i fjøset</span><i>✦</i>
    <span>stille morgener</span><i>✦</i><span>lyden av elva</span><i>✦</i><span>bålet som brenner ned</span><i>✦</i><span>alpakkaer på jordet</span><i>✦</i><span>to hele døgn</span><i>✦</i><span>bare deres folk</span><i>✦</i><span>dansegulv i fjøset</span><i>✦</i>
  </div>
</div>

<!-- ============ VELKOMMEN ============ -->
<section class="section" id="velkommen">
  <div class="wrap">
    <p class="intro-statement reveal">Et sted der elva går <em>sakte</em>, fjøset har sett generasjoner, og helgen er <em>deres alene</em>.</p>
    <p class="intro-sign reveal d1">Huservegen 128 · 2170 Fenstad</p>

    <div class="welcome">
      <div class="welcome-media reveal">
        <div class="arch">
          <img src="<?php echo esc_url( $img['brudepar'] ); ?>" alt="Brudepar på Huser Gård" loading="lazy" width="900" height="1200">
        </div>
        <div class="float">
          <img src="<?php echo esc_url( $img['gard'] ); ?>" alt="Jordene og elva ved Huser Gård" loading="lazy" width="800" height="600">
        </div>
        <div class="badge" aria-hidden="true">
          <svg viewBox="0 0 128 128">
            <defs><path id="wiCirc" d="M64,64 m-50,0 a50,50 0 1,1 100,0 a50,50 0 1,1 -100,0"/></defs>
            <text font-size="9" letter-spacing="3" fill="rgba(255,255,255,.85)" font-family="Inter, sans-serif">
              <textPath href="#wiCirc">BRYLLUP PÅ HUSER GÅRD · FENSTAD · </textPath>
            </text>
          </svg>
          <b>ett<br>bryllup<br>om gangen</b>
        </div>
      </div>

      <div class="welcome-body">
        <span class="eyebrow reveal">Velkommen</span>
        <h2 class="reveal d1">velkommen til <em>Huser</em></h2>
        <p class="pull reveal d2">Bryllupet deres er ikke én dag med stram timeplan.</p>
        <p class="reveal">Huser Gård har stått her lenge før de fleste bryllupstradisjoner ble funnet opp. Først kirkegods, siden enkesete, i dag en gård i drift der Erle og Jeremy har bygget noe det finnes lite av: et sted som bærer historien sin uten å være fryst fast i den.</p>
        <p class="reveal">Fra fredag til søndag er gården deres. Ikke en sal dere leier i åtte timer, men et helt tun, med tid til at folk rekker å finne roen før festen i det hele tatt begynner.</p>
        <p class="all-yours reveal">Fjøset. Jordene. Elvebredden. Hyttene. Bålpannene. Stillheten. <em>Alt sammen deres.</em></p>
      </div>
    </div>
  </div>
</section>

<!-- ============ TALL ============ -->
<div class="wrap" style="padding-bottom:clamp(60px,9vh,110px);">
  <div class="stats reveal">
    <div class="stat"><div class="num" data-count="100">100</div><div class="lbl">Sitteplasser i fjøset</div></div>
    <div class="stat"><div class="num" data-count="25">25</div><div class="lbl">Senger på tunet</div></div>
    <div class="stat"><div class="num" data-count="20">20<span class="suf">min</span></div><div class="lbl">Fra Gardermoen</div></div>
    <div class="stat"><div class="num" data-count="1">1</div><div class="lbl">Bryllup om gangen</div></div>
    <div class="stat"><div class="num" data-count="2">2</div><div class="lbl">Netter, fredag–søndag</div></div>
  </div>
</div>

<!-- ============ HVA DERE FÅR ============ -->
<section class="section section-alt" id="hva">
  <div class="wrap expect">
    <div class="mosaic reveal">
      <div class="frame"><img src="<?php echo esc_url( $img['fjos_inne'] ); ?>" alt="Langbord dekket til fest inne i Kulturfjøset" loading="lazy" width="1200" height="750"></div>
      <div class="frame"><img src="<?php echo esc_url( $img['seremoni'] ); ?>" alt="Vielse utendørs ved elva" loading="lazy" width="800" height="1000"></div>
      <div class="frame"><img src="<?php echo esc_url( $img['jorder'] ); ?>" alt="Jordene rundt Huser Gård" loading="lazy" width="800" height="1000"></div>
    </div>

    <div>
      <span class="eyebrow reveal">Hva dere får</span>
      <h2 class="reveal d1">hva som <em>følger med</em></h2>
      <p class="expect-words reveal d2">Rolig. Privat. <em>Deres eget.</em> Uten pakkeløsning.</p>

      <ul class="checks reveal">
        <li><span class="n">i.</span><span><strong>Hele gården</strong> — ett bryllup om gangen, ingen andre gjester på tunet</span></li>
        <li><span class="n">ii.</span><span><strong>Inntil 100 sitteplasser</strong> inne, bord og stoler inkludert</span></li>
        <li><span class="n">iii.</span><span><strong>25 senger</strong> i speilglasshytter, domer, gjeterhytte og Mormorhuset</span></li>
        <li><span class="n">iv.</span><span><strong>Vielse ute</strong> ved Vorma — eller inne i fjøset om været snur</span></li>
        <li><span class="n">v.</span><span><strong>Alle drikkevarer kan medbringes</strong>, uten påslag fra oss</span></li>
        <li><span class="n">vi.</span><span><strong>Fri leverandørvalg</strong> på catering, dekketøy og pynt</span></li>
      </ul>

      <p class="reveal">Huser er ikke et selskapslokale med fast meny og dekorpakke. Fjøset står tomt når dere overtar det, og det er med vilje. Dere tar med den caterern dere vil ha, det dere vil drikke og den pynten dere faktisk liker.</p>
      <p class="reveal">Det krever litt mer av dere. Til gjengjeld blir det deres bryllup, ikke vår standardversjon av det.</p>
    </div>
  </div>
</section>

<!-- ============ SITAT ============ -->
<div class="break" style="background-image:url('<?php echo esc_url( $img['vorma'] ); ?>');" role="img" aria-label="Vorma renner forbi jordene ved Huser Gård">
  <blockquote class="reveal">
    <p>Kaffe på tunet før noen andre er våkne. Alpakkaer på andre siden av gjerdet. <em>Elva som har vært her hele tiden.</em></p>
    <cite>En helg på Huser</cite>
  </blockquote>
</div>

<!-- ============ HELGEN ============ -->
<section class="section" id="helgen">
  <div class="wrap">
    <div class="section-head center">
      <span class="eyebrow reveal">Fredag til søndag</span>
      <h2 class="reveal d1">slik kan helgen <em>se ut</em></h2>
      <p class="lede reveal d2">Et eksempel, ikke en fastsatt plan. Dere setter tidene selv.</p>
    </div>

    <div class="days">
      <div class="day-visual reveal">
        <div class="arch">
          <img class="on" data-day="fre" src="<?php echo esc_url( $img['gard'] ); ?>" alt="Ankomst til tunet på Huser Gård" loading="lazy">
          <img data-day="lor" src="<?php echo esc_url( $img['vielse_elv'] ); ?>" alt="Vielse ved Vorma" loading="lazy">
          <img data-day="son" src="<?php echo esc_url( $img['overnatting'] ); ?>" alt="Morgen på tunet" loading="lazy">
        </div>
        <p class="day-caption" id="dayCaption">ankomst og rigg</p>
      </div>

      <div class="reveal d1">
        <div class="day-tabs" role="tablist" aria-label="Dagene i bryllupshelgen">
          <button class="day-tab" role="tab" aria-selected="true"  aria-controls="p-fre" id="t-fre" data-day="fre" data-cap="ankomst og rigg">Fredag</button>
          <button class="day-tab" role="tab" aria-selected="false" aria-controls="p-lor" id="t-lor" data-day="lor" data-cap="selve dagen" tabindex="-1">Lørdag</button>
          <button class="day-tab" role="tab" aria-selected="false" aria-controls="p-son" id="t-son" data-day="son" data-cap="rolig avslutning" tabindex="-1">Søndag</button>
        </div>

        <div class="day-panel" role="tabpanel" id="p-fre" aria-labelledby="t-fre">
          <h3><em>Fredag</em></h3>
          <p class="sub">Ankomst og rigg</p>
          <div class="t-row"><div class="t-time">15:00</div><div><div class="t-title">Innsjekk</div><p class="t-desc">Hyttene, domene og Mormorhuset er klare. Folk kommer etter hvert, setter fra seg bagasjen og går en runde på tunet.</p></div></div>
          <div class="t-row"><div class="t-time">16:00</div><div><div class="t-title">Rigging i fjøset</div><p class="t-desc">Lokalet er tomt når dere overtar det. Bord og stoler står klare til 100; resten bestemmer dere. Trenger dere bedre tid, kan ekstra riggedag dagen før bestilles.</p></div></div>
          <div class="t-row"><div class="t-time">19:00</div><div><div class="t-title">Uformell kveld</div><p class="t-desc">Grill, bålpanne og de som kom tidlig. Ingen taler, ingen bordkart — bare folk som får snakket ferdig før dagen i morgen.</p></div></div>
        </div>

        <div class="day-panel" role="tabpanel" id="p-lor" aria-labelledby="t-lor" hidden>
          <h3><em>Lørdag</em></h3>
          <p class="sub">Selve dagen</p>
          <div class="t-row"><div class="t-time">09:00</div><div><div class="t-title">Frokost på tunet</div><p class="t-desc">Mormorhuset har to kjøkken. De fleste ordner frokosten selv, i ro, uten at noen maser om en timeplan.</p></div></div>
          <div class="t-row"><div class="t-time">12:00</div><div><div class="t-title">Stell og forberedelser</div><p class="t-desc">Brudesalong på Huser kan bestilles som tillegg, med plass til at hele følget gjør seg klare på samme sted.</p></div></div>
          <div class="t-row"><div class="t-time">14:00</div><div><div class="t-title">Vielse ved Vorma</div><p class="t-desc">Nede ved elva, med jordene på begge sider og vannet bak dere. Blir været dårlig, flytter vi inn i fjøset.</p></div></div>
          <div class="t-row"><div class="t-time">15:00</div><div><div class="t-title">Gratulasjoner ute</div><p class="t-desc">Bobler på tunet mens fotografen stjeler dere en halvtime. Gjestene blir stående — det er ingen andre steder de skal.</p></div></div>
          <div class="t-row"><div class="t-time">17:00</div><div><div class="t-title">Middag i Kulturfjøset</div><p class="t-desc">Langbord under takstolene. Deres caterer, deres meny, deres vin. Vi stiller med rommet, bordene og stolene.</p></div></div>
          <div class="t-row"><div class="t-time">21:00</div><div><div class="t-title">Dans og bål</div><p class="t-desc">Gulvet i fjøset tåler det. Ute står bålpanna for dem som vil ha pause fra musikken.</p></div></div>
        </div>

        <div class="day-panel" role="tabpanel" id="p-son" aria-labelledby="t-son" hidden>
          <h3><em>Søndag</em></h3>
          <p class="sub">Rolig avslutning</p>
          <div class="t-row"><div class="t-time">10:00</div><div><div class="t-title">Frokost og ettersnakk</div><p class="t-desc">Den beste timen i hele helgen, etter manges mening. Kaffe, rester fra i går og folk som endelig har tid.</p></div></div>
          <div class="t-row"><div class="t-time">12:00</div><div><div class="t-title">Utsjekk</div><p class="t-desc">Fjøset leveres som dere overtok det. Vil dere slippe ryddingen, kan vi ta den — det bestilles som tilleggstjeneste.</p></div></div>
          <p class="t-note">I juni, juli og august tilbys helgene kun som to netter, fredag til søndag.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ FJØSET ============ -->
<section class="section section-alt" id="fjoset">
  <div class="wrap">
    <div class="section-head center">
      <span class="eyebrow reveal">Kulturfjøset</span>
      <h2 class="reveal d1">stort nok til alle, <em>lite nok til å bety noe</em></h2>
      <p class="lede reveal d2">Hjertet i gården tar over 100 gjester uten at kvelden slutter å føles som deres.</p>
    </div>

    <div class="inc-grid">
      <div class="inc-card reveal">
        <span class="inc-num">01</span>
        <svg viewBox="0 0 24 24"><path d="M3 10h18M5 10V6a2 2 0 012-2h10a2 2 0 012 2v4M4 10v10M20 10v10M4 20h16"/></svg>
        <h4>Bord og stoler til 100</h4>
        <p>Rektangulære klappbord og stoler er inkludert i leien. Dere bestemmer hvordan de står.</p>
      </div>
      <div class="inc-card reveal d1">
        <span class="inc-num">02</span>
        <svg viewBox="0 0 24 24"><path d="M12 3v4M8 5l1.5 2.5M16 5l-1.5 2.5M5 10h14l-1.2 9.2a2 2 0 01-2 1.8H8.2a2 2 0 01-2-1.8z"/></svg>
        <h4>Egen catering</h4>
        <p>Mat og dekketøy bestilles fra leverandøren dere selv velger. Vi legger oss ikke borti menyen.</p>
      </div>
      <div class="inc-card reveal d2">
        <span class="inc-num">03</span>
        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 20V9"/></svg>
        <h4>Tomt lokale</h4>
        <p>Fjøset står tomt ved overtagelse. Pyntingen ordner dere selv, akkurat slik dere vil ha det.</p>
      </div>
    </div>

    <div class="byob reveal">
      <div class="big">0 %</div>
      <div>
        <h3>Alle drikkevarer kan medbringes</h3>
        <p>Null påslag, ingen barpakke, ingen minimumsomsetning. For hundre gjester er dette den enkeltposten som skiller mest mellom Huser og et tradisjonelt selskapslokale — og den er verdt å regne på før dere sammenligner priser.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ OVERNATTING ============ -->
<section class="section" id="overnatting">
  <div class="wrap">
    <div class="stay-head">
      <div class="frame reveal">
        <img src="<?php echo esc_url( $img['overnatting'] ); ?>" alt="Speilglasshytte ved elva på WonderInn Riverside" loading="lazy" width="1200" height="900">
      </div>
      <div>
        <span class="eyebrow reveal">Overnatting</span>
        <h2 class="reveal d1">bli til <em>søndag</em></h2>
        <p class="reveal d2">De beste bryllupene slutter ikke ved midnatt. På tunet står speilglasshytter ved elva, to glampingdomer, en gjeterhytte med badekar og Mormorhuset med to leiligheter.</p>
        <p class="sleeps reveal">Til sammen <em>25 senger</em> på selve gården.</p>
        <p class="reveal">Gjestene kan booke og betale hver sin hytte direkte. Det er den vanligste løsningen, og den som gjør mest med totalregningen deres.</p>
      </div>
    </div>

    <div class="room-grid">
      <div class="room reveal">
        <div class="rname">Speilglasshyttene</div>
        <div class="rmeta">Koti · Mara · Lush</div>
        <p>Tre hytter med speilfasade nede ved elva. Den samme typen hytte WonderInn er kjent for.</p>
        <div class="beds">3 hytter · 2 personer i hver</div>
      </div>
      <div class="room reveal d1">
        <div class="rname">Glampingdomene</div>
        <div class="rmeta">Pano &amp; Nest</div>
        <p>To domer i skogkanten. Pano har dobbeltseng for to; Nest tar to voksne og ett til to barn.</p>
        <div class="beds">2 domer · 4–6 personer</div>
      </div>
      <div class="room reveal d2">
        <div class="rname">Boho Shepherd's Hut</div>
        <div class="rmeta">Gjeterhytta</div>
        <p>Én gjeterhytte med eget bad innendørs og badekar. Den åpenbare kandidaten til brudesuite.</p>
        <div class="beds">1 hytte · 2 personer</div>
      </div>
      <div class="room reveal d3">
        <div class="rname">Mormorhuset</div>
        <div class="rmeta">To leiligheter</div>
        <p>To leiligheter med tre soverom, bad og kjøkken hver. Her bor gjerne familien, og her lages frokosten.</p>
        <div class="beds">2 leiligheter · inntil 12 personer</div>
      </div>
    </div>
  </div>
</section>

<!-- ============ GALLERI ============ -->
<section class="section section-blush" id="galleri">
  <div class="wrap">
    <div class="section-head center">
      <span class="eyebrow reveal">Bilder</span>
      <h2 class="reveal d1">fra gården</h2>
      <p class="lede reveal d2">Trykk på et bilde for å se det større.</p>
    </div>
    <div class="gallery" id="galleri-grid">
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['brudepar'] ); ?>" alt="Brudepar på Huser Gård" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['vielse_elv'] ); ?>" alt="Vielse ved elva" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['seremoni'] ); ?>" alt="Seremoni utendørs" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['fjos_inne'] ); ?>" alt="Kulturfjøset dekket til fest" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['fjos_detalj'] ); ?>" alt="Detalj fra fjøset" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['par_elv'] ); ?>" alt="Par ved elva" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['vorma'] ); ?>" alt="Vorma ved Huser Gård" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['jorder'] ); ?>" alt="Jordene rundt gården" loading="lazy"></button>
      <button type="button" class="reveal"><img src="<?php echo esc_url( $img['overnatting'] ); ?>" alt="Overnatting på tunet" loading="lazy"></button>
    </div>
  </div>
</section>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Bildevisning">
  <button type="button" class="lb-btn lb-close" aria-label="Lukk">✕</button>
  <button type="button" class="lb-btn lb-prev" aria-label="Forrige bilde">←</button>
  <img id="lbImg" alt="">
  <button type="button" class="lb-btn lb-next" aria-label="Neste bilde">→</button>
  <div class="lb-count" id="lbCount"></div>
</div>

<!-- ============ PRISER ============ -->
<section class="section" id="priser">
  <div class="wrap pricing">
    <div class="arch reveal">
      <img src="<?php echo esc_url( $img['gard'] ); ?>" alt="Huser Gård med elva bak" loading="lazy" width="900" height="1200">
    </div>

    <div>
      <span class="eyebrow reveal">Priser 2027</span>
      <h2 class="reveal d1">hva det <em>koster</em></h2>
      <p class="lede reveal d2">Alt står her. Ingen pakkepriser dere må be om for å få se.</p>

      <table class="price-table reveal">
        <caption>Helg 2027 · alle priser i NOK</caption>
        <thead>
          <tr><th scope="col">Leie</th><th scope="col">Én natt</th><th scope="col">To netter</th></tr>
        </thead>
        <tbody>
          <tr class="venue">
            <td><strong>Kulturfjøset</strong><span class="qty">Festlokalet, bord og stoler til 100</span></td>
            <td>32&nbsp;200</td><td>36&nbsp;900</td>
          </tr>
          <tr><td>Speilglasshytter<span class="qty">Koti, Mara, Lush — pris per hytte</span></td><td>4&nbsp;450</td><td>7&nbsp;900</td></tr>
          <tr><td>Boho Shepherd's Hut<span class="qty">2 personer, eget bad med badekar</span></td><td>2&nbsp;950</td><td>5&nbsp;550</td></tr>
          <tr><td>Glampingdome Nest<span class="qty">2 voksne + 1–2 barn</span></td><td>3&nbsp;550</td><td>5&nbsp;900</td></tr>
          <tr><td>Glampingdome Pano<span class="qty">2 personer</span></td><td>2&nbsp;950</td><td>5&nbsp;550</td></tr>
          <tr><td>Mormorhuset, 1. etasje<span class="qty">3 soverom, bad og kjøkken</span></td><td>4&nbsp;950</td><td>8&nbsp;450</td></tr>
          <tr><td>Mormorhuset, 2. etasje<span class="qty">3 soverom, bad og kjøkken</span></td><td>4&nbsp;950</td><td>8&nbsp;450</td></tr>
          <tr><td><em>All overnatting samlet</em><span class="qty">25 senger</span></td><td>32&nbsp;700</td><td>57&nbsp;600</td></tr>
          <tr class="sum"><td>Hele gården</td><td>64&nbsp;900</td><td>94&nbsp;500</td></tr>
        </tbody>
      </table>

      <div class="price-callout reveal">
        <div class="kr">36&nbsp;900</div>
        <h3>Dette er ofte hele deres egen kostnad</h3>
        <p>De fleste par lar gjestene booke og betale hver sin hytte direkte. Da betaler dere for Kulturfjøset, og overnattingen på 57&nbsp;600 fordeler seg på dem som faktisk sover her. Regn på begge deler før dere sammenligner oss med andre steder.</p>
      </div>

      <p class="season reveal"><b>Høysesong:</b> juni, juli og august. I disse månedene tilbys helgene kun som to netter, fredag til søndag.</p>

      <p class="price-note reveal">
        Prisene gjelder helg i 2027. Catering, dekketøy, pynt og drikke kommer i tillegg og bestilles av dere selv — drikkevarer kan medbringes uten påslag.
        <span class="tbd">UTFYLLES: mva-behandling, depositum og betalingsplan, samt avbestillingsvilkår.</span>
      </p>
    </div>
  </div>
</section>

<!-- ============ EKSTRATJENESTER ============ -->
<section class="section section-alt" id="ekstra">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow reveal">Ekstratjenester</span>
      <h2 class="reveal d1">det dere <em>kan legge til</em></h2>
      <p class="lede reveal d2">Bestilles sammen med leien, eller underveis i planleggingen.</p>
    </div>
    <ul class="extras reveal">
      <li><span>Brudesalong og vielse på Huser</span><span class="kr">3 500</span></li>
      <li><span>Ekstra riggedag før festen</span><span class="kr">3 450</span></li>
      <li><span>Hjelp med rydding og bortkjøring av søppel</span><span class="kr">3 450</span></li>
      <li><span>Høyttaleranlegg, enkelt</span><span class="kr">950</span></li>
      <li><span>Høyttaleranlegg, deluxe</span><span class="kr">2 450</span></li>
      <li><span>Projektor og lerret</span><span class="kr">500</span></li>
      <li><span>Bryllupsbil, MG veteran</span><span class="kr">3 450</span></li>
      <li><span>Bride vs. Groom beerpong</span><span class="kr">950</span></li>
      <li><span>Telefon taleopptaker</span><span class="kr">500</span></li>
    </ul>
  </div>
</section>

<!-- ============ SPØRSMÅL ============ -->
<section class="section" id="sporsmal">
  <div class="wrap">
    <div class="section-head center">
      <span class="eyebrow reveal">Spørsmål</span>
      <h2 class="reveal d1">det folk <em>lurer på</em></h2>
    </div>

    <div class="faq-grid reveal">
      <div>
        <details class="faq-item" open><summary>Hvor mange gjester er det plass til?<span class="pm">+</span></summary><div class="ans"><p>Inntil 100 sitteplasser inne i Kulturfjøset, i tillegg til et stort uteområde. Til mingling ute tar tunet flere.</p></div></details>

        <details class="faq-item"><summary>Hvor mange kan overnatte på gården?<span class="pm">+</span></summary><div class="ans"><p>25 senger fordelt på tre speilglasshytter, to glampingdomer, gjeterhytta og Mormorhusets to leiligheter.</p></div></details>

        <details class="faq-item"><summary>Hva med gjestene som ikke får plass til å sove her?<span class="pm">+</span></summary><div class="ans"><p>Med 100 gjester og 25 senger reiser de fleste hjem samme kveld. Gården ligger 20 minutter fra Gardermoen og kort vei fra Oslo, så det er overkommelig for de fleste.</p><p class="tbd">UTFYLLES: navn på nærmeste hoteller og omtrentlig kjøretid, samt om dere anbefaler eller setter opp busstransport.</p></div></details>

        <details class="faq-item"><summary>Kan vi ta med egen drikke?<span class="pm">+</span></summary><div class="ans"><p>Ja. Alle drikkevarer kan medbringes, og vi tar ikke påslag. Det er ingen barpakke og ingen minimumsomsetning.</p></div></details>

        <details class="faq-item"><summary>Står dere for maten?<span class="pm">+</span></summary><div class="ans"><p>Nei. Catering og dekketøy bestiller dere fra den leverandøren dere selv velger. Vi blander oss ikke inn i menyen.</p><p class="tbd">UTFYLLES: har dere en liste over caterere som kjenner fjøset? Det er noe av det første par spør om.</p></div></details>

        <details class="faq-item"><summary>Er pynt og dekor inkludert?<span class="pm">+</span></summary><div class="ans"><p>Nei. Lokalet er tomt ved overtagelse, og pyntingen ordner dere selv. Rektangulære klappbord og stoler til 100 personer er inkludert i leien.</p></div></details>

        <details class="faq-item"><summary>Kan vi gifte oss utendørs?<span class="pm">+</span></summary><div class="ans"><p>Ja, nede ved Vorma. Brudesalong og vielse på Huser kan bestilles som tilleggstjeneste til 3 500 kroner.</p></div></details>

        <details class="faq-item"><summary>Hva gjør vi hvis det regner?<span class="pm">+</span></summary><div class="ans"><p>Seremonien flyttes inn i Kulturfjøset, som uansett har plass til hele følget.</p></div></details>
      </div>

      <div>
        <details class="faq-item"><summary>Når får vi tilgang, og når må vi ut?<span class="pm">+</span></summary><div class="ans"><p class="tbd">UTFYLLES: eksakt innsjekk og utsjekk. Tidene i eksempelprogrammet over (15:00 og 12:00) er antatt, ikke bekreftet — rett dem eller bekreft dem.</p><p>Trenger dere mer tid til rigging, kan ekstra riggedag dagen før bestilles til 3 450 kroner.</p></div></details>

        <details class="faq-item"><summary>Kan gjestene booke og betale hyttene selv?<span class="pm">+</span></summary><div class="ans"><p>Ja, og det er den vanligste løsningen. Da betaler dere for Kulturfjøset, mens overnattingen på 57 600 fordeler seg på dem som faktisk sover her.</p></div></details>

        <details class="faq-item"><summary>Hvor lenge kan vi spille musikk?<span class="pm">+</span></summary><div class="ans"><p class="tbd">UTFYLLES: tidspunkt for når musikken må dempes eller flyttes inn, og om det gjelder ute, inne eller begge deler. Dette er et av spørsmålene par stiller før de booker.</p></div></details>

        <details class="faq-item"><summary>Er det parkering?<span class="pm">+</span></summary><div class="ans"><p>Ja, det er stor parkering på området.</p><p class="tbd">UTFYLLES: omtrentlig antall biler.</p></div></details>

        <details class="faq-item"><summary>Hva kreves for å holde av datoen?<span class="pm">+</span></summary><div class="ans"><p class="tbd">UTFYLLES: depositum, når det forfaller, resten av betalingsplanen og avbestillingsvilkår. Uten dette avsnittet må alle spørre på e-post, og en del lar være.</p></div></details>

        <details class="faq-item"><summary>Kan vi komme på visning først?<span class="pm">+</span></summary><div class="ans"><p>Ja. Ta kontakt, så avtaler vi en tid. Det er lettere å forstå hva fjøset er når man står i det.</p></div></details>

        <details class="faq-item"><summary>Er gården tilgjengelig for alle?<span class="pm">+</span></summary><div class="ans"><p>Ja, området er tilrettelagt slik at alle gjestene kommer seg rundt.</p><p class="tbd">UTFYLLES: gjelder dette også hyttene og fjøset, eller bare uteområdet? Vær presis her.</p></div></details>

        <details class="faq-item"><summary>Hvordan betaler vi?<span class="pm">+</span></summary><div class="ans"><p>Vi tar kortbetaling.</p><p class="tbd">UTFYLLES: faktura, delbetaling, og hva som gjelder for tilleggstjenester bestilt underveis.</p></div></details>
      </div>
    </div>
  </div>
</section>

<!-- ============ AVSLUTNING ============ -->
<section class="section section-blush" id="avslutning">
  <div class="wrap closing">
    <div class="frame reveal">
      <img src="<?php echo esc_url( $img['jorder'] ); ?>" alt="Jordene og elva ved Huser Gård" loading="lazy" width="900" height="1125">
    </div>
    <div>
      <p class="lead reveal">Vi tar ett bryllup om gangen, og det er <em>med vilje</em>.</p>
      <p class="reveal">Det betyr at helgen deres ikke deles med noen, at vi rekker å bli kjent med dere før dagen kommer, og at gården får være deres så lenge dere er her.</p>
      <p class="reveal">Vi gleder oss til å gjøre det til en uforglemmelig dag for dere.</p>
      <p class="signature reveal">Jeremy og Erle</p>
    </div>
  </div>
</section>

<!-- ============ KONTAKT ============ -->
<section class="final-cta" id="kontakt">
  <div class="bg" style="background-image:url('<?php echo esc_url( $img['par_elv'] ); ?>');" role="img" aria-label="Brudepar ved Vorma"></div>
  <div class="inner">
    <div class="center">
      <span class="eyebrow reveal">Ta kontakt</span>
      <h2 class="reveal d1">Sjekk om datoen <em>er ledig</em></h2>
      <p class="lede reveal d2">Fortell oss når dere tenker, hvor mange dere er, og om gjestene skal sove her. Så svarer vi med det som faktisk gjelder for den helgen.</p>
    </div>

    <div class="form-card reveal d3">
      <?php if ( 'ok' === $wi_notice ) : ?>
        <p class="notice notice-ok">Takk — forespørselen er sendt. Vi svarer så fort vi kan, som regel innen et par dager.</p>
      <?php elseif ( 'feil' === $wi_notice ) : ?>
        <p class="notice notice-err">Noe gikk galt. Sjekk at navn og e-postadresse er fylt ut riktig, eller send oss en e-post direkte.</p>
      <?php endif; ?>

      <form method="post" action="<?php echo esc_url( get_permalink() ); ?>#kontakt" novalidate>
        <?php wp_nonce_field( 'wi_bryllup_send', 'wi_bryllup_nonce' ); ?>
        <div class="hp" aria-hidden="true">
          <label for="wi_website">La dette feltet stå tomt</label>
          <input type="text" id="wi_website" name="wi_website" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-grid">
          <div class="field">
            <label for="wi_navn">Navn <span class="req">*</span></label>
            <input type="text" id="wi_navn" name="wi_navn" required autocomplete="name">
          </div>
          <div class="field">
            <label for="wi_epost">E-post <span class="req">*</span></label>
            <input type="email" id="wi_epost" name="wi_epost" required autocomplete="email">
          </div>
          <div class="field">
            <label for="wi_tlf">Telefon</label>
            <input type="tel" id="wi_tlf" name="wi_tlf" autocomplete="tel">
          </div>
          <div class="field">
            <label for="wi_dato">Ønsket dato</label>
            <input type="date" id="wi_dato" name="wi_dato">
          </div>
          <div class="field">
            <label for="wi_gjester">Antall gjester</label>
            <select id="wi_gjester" name="wi_gjester">
              <option value="">Velg</option>
              <option>Under 40</option>
              <option>40–70</option>
              <option>70–100</option>
              <option>Over 100</option>
            </select>
          </div>
          <div class="field">
            <label for="wi_senger">Overnatting</label>
            <select id="wi_senger" name="wi_senger">
              <option value="">Velg</option>
              <option>Gjestene booker hyttene selv</option>
              <option>Vi vil leie hele gården samlet</option>
              <option>Bare lokalet, ingen overnatting</option>
              <option>Vet ikke ennå</option>
            </select>
          </div>
          <div class="field full">
            <label for="wi_melding">Noe mer vi bør vite?</label>
            <textarea id="wi_melding" name="wi_melding" rows="5"></textarea>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-gold">Send forespørsel <span class="arr">→</span></button>
          <p class="form-fine">Vi bruker opplysningene kun til å svare deg. Du kan også sende e-post til <a href="mailto:post@wonderinn.no">post@wonderinn.no</a>.</p>
        </div>
      </form>
    </div>

    <p class="alt-contact center">Huservegen 128, 2170 Fenstad · <a href="mailto:post@wonderinn.no">post@wonderinn.no</a> · <a href="https://www.instagram.com/wonderinn_norway/" target="_blank" rel="noopener">@wonderinn_norway</a></p>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="foot-top">
      <span class="foot-logo">Huser Gård &amp; WonderInn Riverside</span>
      <nav class="foot-links" aria-label="Bunnmeny">
        <a href="#helgen">Helgen</a><a href="#fjoset">Fjøset</a><a href="#overnatting">Overnatting</a><a href="#priser">Priser</a><a href="#kontakt">Kontakt</a><a href="<?php echo esc_url( $wi_url_en ); ?>" hreflang="en">English</a>
      </nav>
    </div>
    <div class="foot-bottom">
      <span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> WonderInn Riverside · Huservegen 128, 2170 Fenstad</span>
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
     Merk: den interne funksjonen heter showSlide, ikke setSlide.
     Et globalt setSlide som kaller seg selv gir uendelig rekursjon. */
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

  /* ---------- tellende tall ---------- */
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

  /* ---------- helgeprogram: faner ---------- */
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

  /* ---------- galleri / lightbox ---------- */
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
