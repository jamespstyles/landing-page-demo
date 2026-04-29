import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { PostContext, PostMeta } from '@10up/block-components';

export const BlockEdit = (props) => {
	const { context } = props;
	const { postId, postType, queryId } = context;
	const blockProps = useBlockProps();

	if (!postId) {
		return (
			<div {...blockProps}>
				<p className="has-text-align-center">{__('This block will display the role of the testimonial authors role.', 'avantis-theme')}</p>
			</div>
		);
	}
	return (
		<PostContext postId={postId} postType={postType} isEditable={!Number.isFinite(queryId)}>
			<div {...blockProps}>
				<PostMeta.String
					metaKey="testimonial_role"
					tagName="p"
					className="has-text-align-center"
					allowedFormats={[]}
					placeholder={__('Testimonial Author Role', 'avantis-theme')}
				/>
			</div>
		</PostContext>
	);
};
