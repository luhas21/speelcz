import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import metadata from '../../../../blocks/divider/block.json';

registerBlockType(metadata, {
  edit: function Edit() {
    const blockProps = useBlockProps({ className: 'wp-block-separator is-style-speel-plane' });
    return <hr {...blockProps} />;
  },
  // Rendered by blocks/divider/render.php.
  save: () => null,
});
