import '../../css/admin/admin-style.css';

import { useDispatch, useSelect } from '@wordpress/data';
import { useEffect } from '@wordpress/element';
import { registerPlugin } from '@wordpress/plugins';
import { store as editorStore } from '@wordpress/editor';

const TEMPLATE_LOCKED_POST_TYPES = [ 'avantis-testimonial' ];

registerPlugin( 'set-default-template-rendering-mode', {
	render: function Edit() {
		const { setRenderingMode } = useDispatch( editorStore );
		const [ postType ] = useSelect(
			( select ) => [ select( editorStore ).getCurrentPostType() ],
			[]
		);

		useEffect( () => {
			if ( ! TEMPLATE_LOCKED_POST_TYPES.includes( postType ) ) {
				return;
			}
			setRenderingMode( 'template-locked' );
		}, [ setRenderingMode, postType ] );

		return null;
	},
} );