<?php
/**
 * B5-05 · Business library.
 *
 * @package WPLBusiness
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve a product language without changing the administration locale.
 *
 * @param int $id Product ID.
 */
function wpl_language( $id ) {
	$market = get_post_meta( $id, '_wpl_market', true );
	return isset( wpl_markets()[ $market ] ) ? $market : get_bloginfo( 'language' );
}

/**
 * Translate interface labels independently of product copy.
 *
 * @param string $text English label.
 * @param int    $id Product ID.
 */
function wpl_label( $text, $id ) {
	static $labels = array(
		'Home'                                       => array(
			'de-DE' => 'Startseite',
			'pl-PL' => 'Strona główna',
		),
		'Products'                                   => array(
			'de-DE' => 'Produkte',
			'pl-PL' => 'Produkty',
		),
		'Breadcrumb'                                 => array(
			'de-DE' => 'Brotkrumennavigation',
			'pl-PL' => 'Ścieżka nawigacji',
		),
		'Markets'                                    => array(
			'de-DE' => 'Märkte',
			'pl-PL' => 'Rynki',
		),
		'Contact'                                    => array(
			'de-DE' => 'Kontakt',
			'pl-PL' => 'Kontakt',
		),
		'Model'                                      => array(
			'de-DE' => 'Modell',
			'pl-PL' => 'Model',
		),
		'Finish'                                     => array(
			'de-DE' => 'Oberfläche',
			'pl-PL' => 'Wykończenie',
		),
		'Profile'                                    => array(
			'de-DE' => 'Profil',
			'pl-PL' => 'Profil',
		),
		'Technical sheet (PDF)'                      => array(
			'de-DE' => 'Datenblatt (PDF)',
			'pl-PL' => 'Karta techniczna (PDF)',
		),
		'Business email'                             => array(
			'de-DE' => 'Geschäftliche E-Mail',
			'pl-PL' => 'E-mail firmowy',
		),
		'Request'                                    => array(
			'de-DE' => 'Anfrage',
			'pl-PL' => 'Zapytanie',
		),
		'Quote'                                      => array(
			'de-DE' => 'Angebot',
			'pl-PL' => 'Wycena',
		),
		'Sample'                                     => array(
			'de-DE' => 'Muster',
			'pl-PL' => 'Próbka',
		),
		'Dealership'                                 => array(
			'de-DE' => 'Vertriebspartnerschaft',
			'pl-PL' => 'Współpraca handlowa',
		),
		'Project details'                            => array(
			'de-DE' => 'Projektdetails',
			'pl-PL' => 'Szczegóły projektu',
		),
		'Contact me about this request.'             => array(
			'de-DE' => 'Bitte kontaktieren Sie mich zu dieser Anfrage.',
			'pl-PL' => 'Proszę o kontakt w sprawie tego zapytania.',
		),
		'Allow transfer of this enquiry to our CRM for follow-up (optional).' => array(
			'de-DE' => 'Übermittlung an unser CRM zur Bearbeitung erlauben (optional).',
			'pl-PL' => 'Zgoda na przekazanie zapytania do naszego systemu CRM (opcjonalnie).',
		),
		'Send enquiry'                               => array(
			'de-DE' => 'Anfrage senden',
			'pl-PL' => 'Wyślij zapytanie',
		),
		'Allow session analytics (optional)'         => array(
			'de-DE' => 'Sitzungsanalyse erlauben (optional)',
			'pl-PL' => 'Zezwól na analizę sesji (opcjonalnie)',
		),
		'Allow ad conversion tracking (optional)'    => array(
			'de-DE' => 'Werbe-Conversions erfassen (optional)',
			'pl-PL' => 'Zezwól na pomiar konwersji reklam (opcjonalnie)',
		),
		'Sending…'                                   => array(
			'de-DE' => 'Wird gesendet…',
			'pl-PL' => 'Wysyłanie…',
		),
		'Thank you. Your enquiry has been received.' => array(
			'de-DE' => 'Vielen Dank. Ihre Anfrage ist eingegangen.',
			'pl-PL' => 'Dziękujemy. Otrzymaliśmy zapytanie.',
		),
		'Unable to confirm receipt. Please check before retrying.' => array(
			'de-DE' => 'Eingang unklar. Bitte vor erneutem Senden prüfen.',
			'pl-PL' => 'Nie potwierdzono odbioru. Sprawdź przed ponownym wysłaniem.',
		),
		'Refresh and check the form.'                => array(
			'de-DE' => 'Bitte neu laden und Eingaben prüfen.',
			'pl-PL' => 'Odśwież stronę i sprawdź formularz.',
		),
		'Already received. Please wait.'             => array(
			'de-DE' => 'Bereits erhalten. Bitte warten.',
			'pl-PL' => 'Już otrzymano. Proszę czekać.',
		),
		'Unable to save. Try again later.'           => array(
			'de-DE' => 'Speichern fehlgeschlagen. Bitte später erneut versuchen.',
			'pl-PL' => 'Zapis nie powiódł się. Spróbuj ponownie później.',
		),

	);
	$lang = wpl_language( $id );
	return apply_filters( 'wpl_label', $labels[ $text ][ $lang ] ?? $text, $text, $lang );
}
add_filter(
	'language_attributes',
	static function ( $attrs ) {
		if ( ! is_singular( 'wpl_product' ) || defined( 'ICL_SITEPRESS_VERSION' ) || function_exists( 'pll_languages_list' ) || ! apply_filters( 'wpl_local_language', true ) ) {
			return $attrs;
		}
		$lang = wpl_language( get_queried_object_id() );
		if ( ! preg_match( '/^[a-zA-Z]{2,3}(?:-[a-zA-Z0-9]+)*$/D', $lang ) ) {
			return $attrs;
		}
		return preg_match( '/\blang="/', $attrs ) ? preg_replace( '/\blang="[^"]*"/', 'lang="' . $lang . '"', $attrs ) : $attrs . ' lang="' . $lang . '"';
	}
);
