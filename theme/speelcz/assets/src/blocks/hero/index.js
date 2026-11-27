import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, RichText, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, ColorPalette } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

const blockName = 'speelcz/hero';

registerBlockType(blockName, {
  title: __('SPEEL Hero', 'speelcz'),
  description: __('Úvodní blok pro hlavní sdělení stránky.', 'speelcz'),
  icon: 'cover-image',
  category: 'design',
  attributes: {
    eyebrow: { type: 'string', source: 'html', selector: '.speelcz-hero__eyebrow' },
    heading: { type: 'string', source: 'html', selector: 'h1' },
    text: { type: 'string', source: 'html', selector: '.speelcz-hero__text' },
    backgroundColor: { type: 'string', default: '#0f172a' },
  },
  edit: ({ attributes, setAttributes }) => {
    const blockProps = useBlockProps({
      className: 'px-8 py-12 text-white md:px-12 md:py-20',
      style: { backgroundColor: attributes.backgroundColor },
    });

    return (
      <>
        <InspectorControls>
          <PanelBody title={__('Vzhled hero bloku', 'speelcz')} initialOpen={true}>
            <ColorPalette
              label={__('Barva pozadí', 'speelcz')}
              value={attributes.backgroundColor}
              onChange={(backgroundColor) => setAttributes({ backgroundColor })}
              clearable={false}
            />
          </PanelBody>
        </InspectorControls>
        <section {...blockProps}>
        <RichText
          tagName="p"
          className="speelcz-hero__eyebrow mb-4 text-sm font-semibold uppercase tracking-widest text-orange-300"
          value={attributes.eyebrow}
          onChange={(eyebrow) => setAttributes({ eyebrow })}
          placeholder={__('Nadpis nad titulkem', 'speelcz')}
        />
        <RichText
          tagName="h1"
          className="mb-6 max-w-4xl text-4xl font-bold tracking-tight md:text-6xl"
          value={attributes.heading}
          onChange={(heading) => setAttributes({ heading })}
          placeholder={__('Hlavní titulek', 'speelcz')}
        />
        <RichText
          tagName="p"
          className="speelcz-hero__text max-w-2xl text-lg text-slate-300 md:text-xl"
          value={attributes.text}
          onChange={(text) => setAttributes({ text })}
          placeholder={__('Krátké vysvětlení nabídky nebo hlavního sdělení.', 'speelcz')}
        />
        </section>
      </>
    );
  },
  save: ({ attributes }) => {
    const blockProps = useBlockProps.save({
      className: 'px-8 py-12 text-white md:px-12 md:py-20',
      style: { backgroundColor: attributes.backgroundColor },
    });

    return (
      <section {...blockProps}>
        <RichText.Content
          tagName="p"
          className="speelcz-hero__eyebrow mb-4 text-sm font-semibold uppercase tracking-widest text-orange-300"
          value={attributes.eyebrow}
        />
        <RichText.Content
          tagName="h1"
          className="mb-6 max-w-4xl text-4xl font-bold tracking-tight md:text-6xl"
          value={attributes.heading}
        />
        <RichText.Content
          tagName="p"
          className="speelcz-hero__text max-w-2xl text-lg text-slate-300 md:text-xl"
          value={attributes.text}
        />
      </section>
    );
  },
});
