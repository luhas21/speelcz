import { registerBlockType } from '@wordpress/blocks';
import {
  BlockControls,
  BlockVerticalAlignmentToolbar,
  InnerBlocks,
  InspectorControls,
  useBlockProps,
  useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl, ToggleControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import metadata from '../../../../blocks/grid-item/block.json';

registerBlockType(metadata, {
  edit: function Edit({ attributes, setAttributes, clientId }) {
    const { columns, rows, verticalAlign, fill } = attributes;
    const isEmpty = useSelect(
      (select) => select('core/block-editor').getBlockCount(clientId) === 0,
      [clientId],
    );
    const blockProps = useBlockProps({
      className: `speel-col-${columns} speel-row-${rows} speel-align-${verticalAlign}${fill ? ' is-filled' : ''}`,
    });
    const innerBlocksProps = useInnerBlocksProps(blockProps, {
      templateLock: false,
      renderAppender: isEmpty ? InnerBlocks.ButtonBlockAppender : undefined,
    });

    return (
      <>
        <BlockControls>
          <BlockVerticalAlignmentToolbar
            value={verticalAlign}
            onChange={(value) => setAttributes({ verticalAlign: value || 'top' })}
          />
        </BlockControls>
        <InspectorControls>
          <PanelBody title={__('Buňka', 'speelcz')}>
            <RangeControl
              label={__('Šířka ve sloupcích', 'speelcz')}
              value={columns}
              min={1}
              max={3}
              onChange={(value) => setAttributes({ columns: value || 1 })}
            />
            <RangeControl
              label={__('Výška v řádcích', 'speelcz')}
              value={rows}
              min={1}
              max={12}
              onChange={(value) => setAttributes({ rows: value || 1 })}
            />
            <ToggleControl
              label={__('Bez okrajů, obrázek vyplní buňku', 'speelcz')}
              checked={fill}
              onChange={(value) => setAttributes({ fill: value })}
            />
          </PanelBody>
        </InspectorControls>
        <div {...innerBlocksProps} />
      </>
    );
  },
  save: () => <InnerBlocks.Content />,
});
