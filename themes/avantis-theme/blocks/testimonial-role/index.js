import { registerBlockType } from '@wordpress/blocks';
import { heading } from '@wordpress/icons';
import { addFilter } from '@wordpress/hooks';

import { BlockEdit } from './edit';
import metadata from './block.json';

registerBlockType(metadata, {
	icon: heading,
	edit: BlockEdit,
	save: () => null,
});

addFilter('editor.postContentBlockTypes', 'avantis-theme/testimonial-role', (blockTypes) => {
	return [...blockTypes, metadata.name];
});
