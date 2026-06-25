const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

module.exports = {
	...defaultConfig,
	entry: {
		'hero/index': './src/blocks/hero/index.js',
		'menu/index': './src/blocks/menu/index.js',
		'menu/view': './src/blocks/menu/view.js',
		'opening-hours/index': './src/blocks/opening-hours/index.js',
		'gallery/index': './src/blocks/gallery/index.js',
		'testimonials/index': './src/blocks/testimonials/index.js',
		'testimonials/view': './src/blocks/testimonials/view.js',
	},
};
