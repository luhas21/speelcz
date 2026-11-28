import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, PanelColorSettings, RichText, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from '../../../../blocks/hero/block.json';

const textAlignmentClasses = {
  left: 'text-left',
  center: 'text-center',
  right: 'text-right',
};
const textAlignmentLayoutClasses = {
  left: 'mr-auto',
  center: 'mx-auto',
  right: 'ml-auto',
};

registerBlockType(metadata, {
  edit: function Edit({ attributes, setAttributes }) {
    const textAlignmentClass = textAlignmentClasses[attributes.textAlign] || textAlignmentClasses.left;
    const textAlignmentLayoutClass = textAlignmentLayoutClasses[attributes.textAlign] || textAlignmentLayoutClasses.left;
    const blockProps = useBlockProps({
      className: `${textAlignmentClass} px-8 py-12 md:px-12 md:py-20`,
      style: { backgroundColor: attributes.backgroundColor },
    });

    return (
      <>
        <InspectorControls>
          <PanelColorSettings
            title={__('Barvy hero bloku', 'speelcz')}
            initialOpen={true}
            colorSettings={[
              {
                label: __('Barva pozadí', 'speelcz'),
                value: attributes.backgroundColor,
                onChange: (backgroundColor) => setAttributes({ backgroundColor }),
              },
              {
                label: __('Barva štítku', 'speelcz'),
                value: attributes.eyebrowColor,
                onChange: (eyebrowColor) => setAttributes({ eyebrowColor }),
              },
              {
                label: __('Barva nadpisu', 'speelcz'),
                value: attributes.headingColor,
                onChange: (headingColor) => setAttributes({ headingColor }),
              },
              {
                label: __('Barva podnadpisu', 'speelcz'),
                value: attributes.textColor,
                onChange: (textColor) => setAttributes({ textColor }),
              },
            ]}
          />
          <PanelBody title={__('Rozložení', 'speelcz')}>
            <SelectControl
              label={__('Zarovnání textů', 'speelcz')}
              value={attributes.textAlign}
              options={[
                { label: __('Vlevo', 'speelcz'), value: 'left' },
                { label: __('Na střed', 'speelcz'), value: 'center' },
                { label: __('Vpravo', 'speelcz'), value: 'right' },
              ]}
              onChange={(textAlign) => setAttributes({ textAlign })}
            />
          </PanelBody>
        </InspectorControls>
        <section {...blockProps}>
        <RichText
          tagName="p"
          className={`speelcz-hero__eyebrow mt-0 mb-4 w-fit text-sm font-semibold uppercase tracking-widest ${textAlignmentLayoutClass}`}
          style={{ color: attributes.eyebrowColor }}
          value={attributes.eyebrow}
          onChange={(eyebrow) => setAttributes({ eyebrow })}
          placeholder={__('Nadpis nad titulkem', 'speelcz')}
        />
        <RichText
          tagName="h1"
          className={`mt-0 mb-6 w-full max-w-4xl text-4xl font-bold tracking-tight md:text-6xl ${textAlignmentLayoutClass}`}
          style={{ color: attributes.headingColor }}
          value={attributes.heading}
          onChange={(heading) => setAttributes({ heading })}
          placeholder={__('Hlavní titulek', 'speelcz')}
        />
        <RichText
          tagName="p"
          className={`speelcz-hero__text my-0 w-full max-w-2xl text-lg md:text-xl ${textAlignmentLayoutClass}`}
          style={{ color: attributes.textColor }}
          value={attributes.text}
          onChange={(text) => setAttributes({ text })}
          placeholder={__('Krátké vysvětlení nabídky nebo hlavního sdělení.', 'speelcz')}
        />
        </section>
      </>
    );
  },
  // Rendered by blocks/hero/render.php, so markup changes never invalidate content.
  save: () => null,
});
