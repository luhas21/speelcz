import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, InspectorControls, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from '../../../../blocks/grid/block.json';

const allowedBlocks = ['speelcz/grid-item'];
const template = [['speelcz/grid-item'], ['speelcz/grid-item'], ['speelcz/grid-item']];

registerBlockType(metadata, {
  edit: function Edit({ attributes, setAttributes }) {
    const gap = Math.min(120, Math.max(0, Number(attributes.gap) || 0));
    const blockProps = useBlockProps({
      className: `speel-grid--${attributes.variant}`,
      // The default gap (40 px) is left to the stylesheet, which widens it on large screens.
      style: attributes.variant === 'gap' && gap !== 40 ? { '--speel-grid-gap': `${gap}px` } : undefined,
    });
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
                { label: __('S mezerou', 'speelcz'), value: 'gap' },
              ]}
              onChange={(variant) => setAttributes({ variant })}
            />
            {attributes.variant === 'gap' && (
              <RangeControl
                label={__('Mezera mezi buňkami (px)', 'speelcz')}
                help={__('Návrh karet týmu používá 24 px.', 'speelcz')}
                value={gap}
                min={0}
                max={120}
                step={4}
                onChange={(value) => setAttributes({ gap: value ?? 40 })}
              />
            )}
          </PanelBody>
        </InspectorControls>
        <div {...innerBlocksProps} />
      </>
    );
  },
  // The wrapper comes from blocks/grid/render.php; only the cells are saved.
  save: () => <InnerBlocks.Content />,
});
