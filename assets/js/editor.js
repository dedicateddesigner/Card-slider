(function () {
	// Security check for Elementor editor environment
	if ( ! window.elementor || ! window.elementorCommon || ! window.$e ) {
		return;
	}

	elementorCommon.elements.$window.on( 'elementor/nested-element-type-loaded', function () {
		// Get NestedView class from Elementor's nested elements component
		const NestedView = $e.components.get( 'nested-elements' ).exports.NestedView;

		// Create view extending NestedView
		const CardSliderNestedView = NestedView.extend( {
			// Extend here if custom editor behaviors are needed later
		} );

		// Create element type extending NestedElementBase
		const CardSliderNestedElementType = elementor.modules.elements.types.NestedElementBase.extend( {
			getType() {
				return 'card-slider-widget'; // Must match PHP widget get_name()
			},
			getView() {
				return CardSliderNestedView;
			}
		} );

		// Register the nested element type in Elementor elements manager
		elementor.elementsManager.registerElementType( new CardSliderNestedElementType() );
	} );
})();
