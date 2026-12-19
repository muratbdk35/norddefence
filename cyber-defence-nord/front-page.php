<?php get_header(); $services = cdn_services(); ?>

<section class="hero">
	<div class="container">
		<div class="hero__meta">
			<p class="hero__tag"><?php echo 'en' === cdn_lang() ? 'IT security<br>from Hamburg' : 'IT-Sicherheit<br>aus Hamburg'; // phpcs:ignore ?></p>
			<p class="hero__coord" aria-hidden="true">53°33′ N · 9°59′ <?php echo 'en' === cdn_lang() ? 'E' : 'O'; ?></p>
		</div>
		<div class="hero__main">
			<h1><?php cdn_e( 'Wir greifen an, bevor es andere tun.', 'We attack before someone else does.' ); ?></h1>
			<p class="hero__lead"><?php cdn_e( 'Penetrationstests, Threat Hunting, SIEM/SOC und ISO‑27001‑Beratung für Unternehmen und Behörden in Norddeutschland. Von Menschen, die Sie persönlich kennen.', 'Penetration testing, threat hunting, SIEM/SOC and ISO 27001 consulting for companies and public bodies in northern Germany. From people you get to know personally.' ); ?></p>
			<div class="hero__actions">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( cdn_url_contact() ); ?>"><?php cdn_e( 'Erstgespräch vereinbaren', 'Book an intro call' ); ?> <?php echo cdn_icon( 'arrow', 18 ); // phpcs:ignore ?></a>
				<a class="link-arrow" href="#leistungen"><?php cdn_e( 'Leistungen', 'Services' ); ?></a>
			</div>
		</div>
	</div>
	<?php get_template_part( 'inc/skyline' ); ?>
</section>

<section class="section index" id="leistungen">
	<div class="container">
		<div class="index__head reveal">
			<p class="label"><?php cdn_e( 'Leistungen', 'Services' ); ?></p>
			<h2><?php cdn_e( 'Sieben Bausteine. Jeder für sich einsetzbar.', 'Seven building blocks. Each one stands on its own.' ); ?></h2>
		</div>
		<ol class="index__list">
			<?php foreach ( $services as $i => $s ) : ?>
				<li class="reveal">
					<a class="index__row" href="<?php echo esc_url( cdn_url_services() . '#' . $s['id'] ); ?>">
						<span class="index__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<span class="index__title"><?php echo esc_html( $s['title'] ); ?></span>
						<span class="index__text"><?php echo esc_html( $s['short'] ); ?><?php if ( cdn_service_video( $s['id'] ) ) : ?> <span class="index__tag"><?php cdn_e( 'Kurzvideo ansehen', 'Watch short video' ); ?></span><?php endif; ?></span>
						<span class="index__go" aria-hidden="true"><?php echo cdn_icon( 'arrow', 22 ); // phpcs:ignore ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="section stance">
	<div class="container stance__grid">
		<div class="stance__lead reveal">
			<p class="label"><?php cdn_e( 'Haltung', 'Approach' ); ?></p>
			<p class="stance__quote"><?php cdn_e( 'Sicherheit ist kein Produkt, das man kauft, sondern eine Gewohnheit, die man pflegt.', 'Security is not a product you buy, but a habit you maintain.' ); ?></p>
		</div>
		<dl class="stance__list reveal">
			<div><dt><?php cdn_e( 'Maßgeschneidert', 'Tailored' ); ?></dt><dd><?php cdn_e( 'Konzepte, die zu Ihren Systemen und Risiken passen – keine Lösungen von der Stange.', 'Concepts that fit your systems and risks – no off-the-shelf solutions.' ); ?></dd></div>
			<div><dt><?php cdn_e( 'Persönlich', 'Personal' ); ?></dt><dd><?php cdn_e( 'Feste Ansprechpersonen, die Ihre Organisation und Ihre Region kennen.', 'Dedicated contacts who know your organisation and your region.' ); ?></dd></div>
			<div><dt><?php cdn_e( 'Verständlich', 'Clear' ); ?></dt><dd><?php cdn_e( 'Priorisierte Maßnahmen statt Datenflut. Sie wissen, was als Nächstes zu tun ist.', 'Prioritised actions instead of data floods. You know what to do next.' ); ?></dd></div>
			<div><dt><?php cdn_e( 'Vertraulich', 'Confidential' ); ?></dt><dd><?php cdn_e( 'Sorgfältiger Umgang mit Ihren Daten – von der ersten Anfrage an.', 'Careful handling of your data – from the very first enquiry.' ); ?></dd></div>
		</dl>
	</div>
</section>

<?php $dora = cdn_media_url( 'cdn_video_dora' ); if ( $dora ) : $poster = cdn_media_url( 'cdn_video_dora_poster' ) ?: get_template_directory_uri() . '/assets/img/dora-poster.webp'; ?>
<section class="section video" id="dora">
	<div class="container video__grid">
		<div class="video__copy reveal">
			<p class="label label--light"><?php cdn_e( 'Wissen', 'Insight' ); ?></p>
			<h2><?php cdn_e( 'DORA in vier Minuten', 'DORA in four minutes' ); ?></h2>
			<p class="video__lead"><?php cdn_e( 'Wie Business Continuity nach DORA aussieht: von der IKT-Leitlinie über Wiederherstellungsziele und Tests bis zum Umgang mit Drittdienstleistern. Ein kompakter Überblick als Erklärvideo.', 'What business continuity under DORA looks like: from the ICT policy through recovery objectives and testing to dealing with third-party providers. A compact overview as an explainer video.' ); ?></p>
			<p class="video__note"><?php cdn_e( 'Allgemeine Orientierung, keine Rechtsberatung. Das Video ist auf Deutsch.', 'General orientation, not legal advice. The video is in German.' ); ?></p>
			<a class="btn btn--light btn--lg" href="<?php echo esc_url( cdn_url_contact() ); ?>"><?php cdn_e( 'Fragen dazu? Sprechen Sie uns an', 'Questions? Talk to us' ); ?> <?php echo cdn_icon( 'arrow', 18 ); // phpcs:ignore ?></a>
		</div>
		<div class="video__player reveal" data-vplayer>
			<div class="vframe">
				<video controls preload="metadata" playsinline poster="<?php echo esc_url( $poster ); ?>" aria-label="<?php echo esc_attr( cdn_t( 'Erklärvideo: DORA und Business Continuity', 'Explainer video: DORA and business continuity' ) ); ?>">
					<source src="<?php echo esc_url( $dora ); ?>" type="video/mp4">
					<?php cdn_e( 'Ihr Browser kann dieses Video nicht abspielen.', 'Your browser cannot play this video.' ); ?>
				</video>
			</div>
			<ol class="vchap" aria-label="<?php echo esc_attr( cdn_t( 'Kapitel', 'Chapters' ) ); ?>">
				<?php foreach ( cdn_dora_chapters() as $c ) : ?>
					<li><button type="button" data-t="<?php echo (int) $c[0]; ?>"><span><?php echo esc_html( sprintf( '%d:%02d', intdiv( $c[0], 60 ), $c[0] % 60 ) ); ?></span> <?php echo esc_html( cdn_t( $c[1], $c[2] ) ); ?></button></li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="section product" id="nordsensor">
	<div class="container product__grid">
		<div class="product__copy reveal">
			<p class="label"><?php cdn_e( 'Unser Produkt', 'Our product' ); ?></p>
			<h2>NordSensor</h2>
			<p class="product__lead"><?php cdn_e( 'Wissen, was Ihre Infrastruktur bedroht. Jede Nacht gleicht NordSensor öffentliche Schwachstellendaten mit den Systemen ab, die Sie tatsächlich betreiben. Das Ergebnis ist eine kurze, priorisierte Liste, und jeder Eintrag zeigt, warum er dort steht.', 'Know what threatens your infrastructure. Every night NordSensor matches public vulnerability data against the systems you actually run. The result is a short, ranked list, and every entry shows why it is there.' ); ?></p>
			<dl class="product__facts">
				<div><dt><?php cdn_e( 'Auf Ihre Versionen abgestimmt', 'Matched to your versions' ); ?></dt><dd><?php cdn_e( 'Jede CVE wird gegen die genau betriebene Version geprüft. Ein gepatchtes System bleibt ruhig.', 'Each CVE is checked against the exact version you run. A patched system stays quiet.' ); ?></dd></div>
				<div><dt><?php cdn_e( 'Nachvollziehbar bewertet', 'Transparent scoring' ); ?></dt><dd><?php cdn_e( 'Schweregrad, Ausnutzung und die Kritikalität Ihrer Systeme ergeben einen offenen Score.', "Severity, exploitation and your asset's criticality combine into an open score." ); ?></dd></div>
				<div><dt><?php cdn_e( 'Mit Quellen belegt', 'Backed by sources' ); ?></dt><dd><?php cdn_e( 'Jeder Fund verweist auf den öffentlichen Eintrag, aus dem er stammt.', 'Every finding links to the public record it comes from.' ); ?></dd></div>
				<div><dt><?php cdn_e( 'Nur beobachten', 'Monitor only' ); ?></dt><dd><?php cdn_e( 'Die Anwendung greift nie auf Ihre Systeme zu. Die Daten liegen in Frankfurt.', 'The app never touches your systems. Your data is hosted in Frankfurt.' ); ?></dd></div>
			</dl>
			<div class="product__actions">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( cdn_url_nordsensor() ); ?>" target="_blank" rel="noopener"><?php cdn_e( 'NordSensor ansehen', 'Visit NordSensor' ); ?> <span class="ext"><?php echo cdn_icon( 'arrow', 18 ); // phpcs:ignore ?></span></a>
				<a class="link-arrow" href="<?php echo esc_url( cdn_url_nordsensor( '#contact' ) ); ?>" target="_blank" rel="noopener"><?php cdn_e( 'Zugang anfragen', 'Request access' ); ?></a>
			</div>
			<p class="product__note"><?php cdn_e( 'Der Einstieg erfolgt mit einer einfachen CSV-Datei Ihres Bestands. Es müssen keine Agenten installiert werden.', 'Getting started takes a simple CSV of your inventory. No agents to install.' ); ?></p>
		</div>
		<figure class="product__card reveal" aria-label="<?php cdn_e( 'Beispielansicht von NordSensor', 'Example view of NordSensor' ); ?>">
			<div class="pc__bar"><span>NordSensor</span><span><?php cdn_e( 'Heute zu prüfen', 'Needs attention today' ); ?></span></div>
			<ul class="pc__list">
				<li><span class="pc__score pc__score--hi">87</span><div><strong>VPN Gateway</strong><span>CVE-2024-21762</span></div><em><?php cdn_e( 'Wird ausgenutzt', 'Exploited' ); ?></em></li>
				<li><span class="pc__score pc__score--hi">80</span><div><strong>Public Web Server</strong><span>CVE-2024-38475</span></div><em><?php cdn_e( 'Wird ausgenutzt', 'Exploited' ); ?></em></li>
				<li><span class="pc__score">67</span><div><strong>Backup Server</strong><span>CVE-2024-40711</span></div><em><?php cdn_e( 'Wird ausgenutzt', 'Exploited' ); ?></em></li>
				<li class="pc__muted"><span class="pc__score pc__score--q">?</span><div><strong>SAP S/4HANA 2022</strong><span><?php cdn_e( 'Versionen nicht vergleichbar', 'Versions not comparable' ); ?></span></div><em><?php cdn_e( 'Prüfung durch Analyst', 'Analyst review' ); ?></em></li>
			</ul>
			<figcaption><?php cdn_e( 'Beispiel mit Demo-Daten. Echte, öffentliche Schwachstellendaten, synthetischer Bestand.', 'Example with demo data. Real public vulnerability data, synthetic inventory.' ); ?></figcaption>
		</figure>
	</div>
</section>

<section class="section process">
	<div class="container">
		<p class="label label--light reveal"><?php cdn_e( 'Vorgehen', 'Process' ); ?></p>
		<ol class="process__list">
			<li class="reveal"><span>1</span><h3><?php cdn_e( 'Analyse', 'Analysis' ); ?></h3><p><?php cdn_e( 'Wir verschaffen uns ein klares Bild Ihrer Systeme, Prozesse und Risiken.', 'We build a clear picture of your systems, processes and risks.' ); ?></p></li>
			<li class="reveal"><span>2</span><h3><?php cdn_e( 'Konzept', 'Concept' ); ?></h3><p><?php cdn_e( 'Sie erhalten priorisierte Maßnahmen – verständlich und umsetzbar.', 'You receive prioritised measures – understandable and actionable.' ); ?></p></li>
			<li class="reveal"><span>3</span><h3><?php cdn_e( 'Umsetzung', 'Implementation' ); ?></h3><p><?php cdn_e( 'Wir setzen gemeinsam mit Ihrem Team um oder begleiten Sie dabei.', 'We implement together with your team or support you along the way.' ); ?></p></li>
			<li class="reveal"><span>4</span><h3><?php cdn_e( 'Betrieb', 'Operations' ); ?></h3><p><?php cdn_e( 'Monitoring, Audits, Weiterentwicklung – damit der Schutz bleibt.', 'Monitoring, audits, continuous improvement – so the protection lasts.' ); ?></p></li>
		</ol>
	</div>
</section>

<section class="section" id="kontakt">
	<div class="container split split--form">
		<div class="reveal">
			<p class="label"><?php cdn_e( 'Kontakt', 'Contact' ); ?></p>
			<h2><?php cdn_e( 'Erzählen Sie uns, was Sie beschäftigt.', 'Tell us what is on your mind.' ); ?></h2>
			<p><?php cdn_e( 'Ein paar Sätze genügen. Wir melden uns mit einem Vorschlag für das weitere Vorgehen.', 'A few sentences are enough. We will get back to you with a proposal for next steps.' ); ?></p>
			<ul class="contact-list">
				<?php if ( cdn_contact( 'email' ) ) : ?>
					<li><?php echo cdn_icon( 'mail', 22 ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( antispambot( cdn_contact( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( cdn_contact( 'email' ) ) ); ?></a></li>
				<?php endif; ?>
				<li><?php echo cdn_icon( 'pin', 22 ); // phpcs:ignore ?><span><?php echo esc_html( trim( cdn_contact( 'address' ) . ' ' . cdn_contact( 'city' ) ) ); ?></span></li>
			</ul>
		</div>
		<div class="panel reveal"><?php cdn_contact_form(); ?></div>
	</div>
</section>

<?php get_footer();
