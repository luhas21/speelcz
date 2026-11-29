import { registerBlockType } from '@wordpress/blocks';
import {
  BlockControls,
  BlockVerticalAlignmentToolbar,
  InnerBlocks,
  InspectorControls,
  useBlockProps,
  useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl, ToggleControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import metadata from '../../../../blocks/grid-item/block.json';

registerBlockType(metadata, {
  edit: function Edit({ attributes, setAttributes, clientId }) {
    const { columns, rows, verticalAlign, border, fill } = attributes;
    const isEmpty = useSelect(
      (select) => select('core/block-editor').getBlockCount(clientId) === 0,
      [clientId],
    );
    const blockProps = useBlockProps({
      className: `speel-col-${columns} speel-row-${rows} speel-align-${verticalAlign}${border === 'auto' ? '' : ` speel-border-${border}`}${fill ? ' is-filled' : ''}`,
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
            onChange={(value) => setAttributes({ verticalAlign: value || 'center' })}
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
            <SelectControl
              label={__('Rámeček', 'speelcz')}
              value={border}
              options={[
                { label: __('Podle mřížky', 'speelcz'), value: 'auto' },
                { label: __('Zobrazit', 'speelcz'), value: 'on' },
                { label: __('Skrýt', 'speelcz'), value: 'off' },
              ]}
              onChange={(value) => setAttributes({ border: value })}
            />
            <ToggleControl
              label={__('Bez vnitřního odsazení, obrázek vyplní buňku', 'speelcz')}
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
