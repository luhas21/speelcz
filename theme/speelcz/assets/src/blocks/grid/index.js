import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, InspectorControls, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from '../../../../blocks/grid/block.json';

const allowedBlocks = ['speelcz/grid-item'];
const template = [['speelcz/grid-item'], ['speelcz/grid-item'], ['speelcz/grid-item']];

registerBlockType(metadata, {
  edit: function Edit({ attributes, setAttributes }) {
    const blockProps = useBlockProps({ className: `speel-grid--${attributes.variant}` });
    const innerBlocksProps = useInnerBlocksProps(blockProps, {
      allowedBlocks,
      template,
      orientation: 'horizontal',
    });

    return (
      <>
        <InspectorControls>
          <PanelBody title={__('Mřížka', 'speelcz')}>
            <SelectControl
              label={__('Vzhled', 'speelcz')}
              value={attributes.variant}
              options={[
                { label: __('Bez mezer s linkami', 'speelcz'), value: 'lines' },
                { label: __('S mezerou 40 px', 'speelcz'), value: 'gap' },
              ]}
              onChange={(variant) => setAttributes({ variant })}
            />
          </PanelBody>
        </InspectorControls>
        <div {...innerBlocksProps} />
      </>
    );
  },
  // The wrapper comes from blocks/grid/render.php; only the cells are saved.
  save: () => <InnerBlocks.Content />,
});
