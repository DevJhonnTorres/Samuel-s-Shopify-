<?php
/**
 * Genera el CSV de importación de WooCommerce a partir de bin/catalog.json.
 *
 *   php bin/catalog-to-csv.php > catalogo/productos-woocommerce.csv
 *
 * Se importa en WooCommerce → Productos → Importar. En "Mapeo de columnas",
 * las columnas "Meta: …" se asignan solas a los campos de Tienda Norte.
 */

$catalog = json_decode( (string) file_get_contents( __DIR__ . '/catalog.json' ), true );
if ( ! is_array( $catalog ) ) {
	fwrite( STDERR, "No se pudo leer bin/catalog.json\n" );
	exit( 1 );
}

$esc = static fn( string $s ): string => htmlspecialchars( $s, ENT_QUOTES | ENT_HTML5, 'UTF-8' );

$out = fopen( 'php://output', 'w' );
fwrite( $out, "\xEF\xBB\xBF" ); // BOM para que Excel abra bien las tildes.
fputcsv(
	$out,
	array(
		'Type', 'SKU', 'Name', 'Published', 'Is featured?', 'Visibility in catalog',
		'Short description', 'Description', 'In stock?', 'Stock', 'Allow customer reviews?',
		'Regular price', 'Sale price', 'Categories',
		'Meta: _tn_supplier_cost', 'Meta: _tn_shipping_cost', 'Meta: _tn_key_points', 'Meta: _tn_category_label',
	),
	',',
	'"',
	''
);

foreach ( $catalog as $item ) {
	$description = '';
	foreach ( $item['sections'] ?? array() as [ $title, $text ] ) {
		$description .= '<h2>' . $esc( $title ) . '</h2><p>' . $esc( $text ) . '</p>';
	}
	if ( ! empty( $item['includes'] ) ) {
		$description .= '<h3>Qué incluye</h3><ul><li>' . implode( '</li><li>', array_map( $esc, $item['includes'] ) ) . '</li></ul>';
	}

	fputcsv(
		$out,
		array(
			'simple',
			$item['sku'],
			$item['name'],
			1,
			$item['featured'] ? 1 : 0,
			'visible',
			$item['short'],
			$description,
			1,
			50,
			1,
			$item['regular'],
			$item['sale'],
			$item['cat'],
			$item['cost'],
			$item['shipping'] ?? '',
			implode( "\n", $item['points'] ),
			$item['eyebrow'] ?? '',
		),
		',',
		'"',
		''
	);
}
