import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, RichText, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from '../../../../blocks/cta/block.json';

registerBlockType(metadata, {
  edit: function Edit({ attributes, setAttributes }) {
    const { title, text, level, buttonLabel, buttonUrl, newTab, arrow } = attributes;
    const blockProps = useBlockProps();
    const Heading = `h${level}`;

    return (
      <>
        <InspectorControls>
          <PanelBody title={__('Výzva k akci', 'speelcz')}>
            <SelectControl
              label={__('Úroveň nadpisu', 'speelcz')}
              value={level}
              options={[2, 3, 4].map((value) => ({ label: `H${value}`, value }))}
              onChange={(value) => setAttributes({ level: Number(value) })}
            />
            <TextControl
              label={__('Odkaz tlačítka', 'speelcz')}
              help={__('Bez odkazu se tlačítko na webu nezobrazí.', 'speelcz')}
              type="url"
              value={buttonUrl}
              onChange={(value) => setAttributes({ buttonUrl: value })}
            />
            <ToggleControl
              label={__('Otevřít v novém okně', 'speelcz')}
              checked={newTab}
              onChange={(value) => setAttributes({ newTab: value })}
            />
            <ToggleControl
              label={__('Šipka v tlačítku', 'speelcz')}
              checked={arrow}
              onChange={(value) => setAttributes({ arrow: value })}
            />
          </PanelBody>
        </InspectorControls>
        <div {...blockProps}>
          <div className="speel-cta__box">
            <RichText
              tagName={Heading}
              className="speel-cta__title"
              value={title}
              allowedFormats={[]}
              disableLineBreaks
              onChange={(value) => setAttributes({ title: value })}
              placeholder={__('Nadpis', 'speelcz')}
            />
            <RichText
              tagName="p"
              className="speel-cta__text"
              value={text}
              onChange={(value) => setAttributes({ text: value })}
              placeholder={__('Text výzvy', 'speelcz')}
            />
          </div>
          <span className="speel-cta__button">
            <RichText
              tagName="span"
              className="speel-cta__label"
              value={buttonLabel}
              allowedFormats={[]}
              disableLineBreaks
              onChange={(value) => setAttributes({ buttonLabel: value })}
              placeholder={__('Popisek tlačítka', 'speelcz')}
            />
            {arrow && <span className="speel-cta__arrow" aria-hidden="true" />}
          </span>
        </div>
      </>
    );
  },
  // Rendered by blocks/cta/render.php.
  save: () => null,
});
