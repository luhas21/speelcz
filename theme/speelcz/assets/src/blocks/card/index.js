import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, MediaUpload, MediaUploadCheck, RichText, useBlockProps } from '@wordpress/block-editor';
import { Button, PanelBody, SelectControl, TextControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import metadata from '../../../../blocks/card/block.json';

const RATIOS = { '12/11': '12 / 11', '1/1': '1 / 1', '4/3': '4 / 3', '3/4': '3 / 4' };

registerBlockType(metadata, {
  edit: function Edit({ attributes, setAttributes, isSelected }) {
    const { imageId, imageUrl, imageAlt, ratio, title, subtitle, lines, url, radius } = attributes;
    const radiusPx = Math.min(64, Math.max(0, Number(radius) || 0));
    const blockProps = useBlockProps({
      className: radiusPx > 0 ? 'is-rounded' : '',
      style: { '--speel-card-ratio': RATIOS[ratio] ?? RATIOS['12/11'], ...(radiusPx > 0 ? { '--speel-card-radius': `${radiusPx}px` } : {}) },
    });
    const setLine = (index, value) => setAttributes({ lines: lines.map((line, i) => (i === index ? value : line)) });

    return (
      <>
        <InspectorControls>
          <PanelBody title={__('Karta', 'speelcz')}>
            <SelectControl
              label={__('Poměr stran obrázku', 'speelcz')}
              value={ratio}
              options={[
                { label: __('Podle návrhu (12 : 11)', 'speelcz'), value: '12/11' },
                { label: __('Čtverec', 'speelcz'), value: '1/1' },
                { label: __('Na šířku (4 : 3)', 'speelcz'), value: '4/3' },
                { label: __('Na výšku (3 : 4)', 'speelcz'), value: '3/4' },
              ]}
              onChange={(value) => setAttributes({ ratio: value })}
            />
            <TextControl
              label={__('Zaoblení obrázku (px)', 'speelcz')}
              help={__('Prázdné nebo 0 = bez zaoblení. Zaoblený obrázek má i jemný rámeček.', 'speelcz')}
              type="number"
              min={0}
              max={64}
              value={radius > 0 ? radius : ''}
              onChange={(value) => setAttributes({ radius: Math.min(64, Math.max(0, parseInt(value, 10) || 0)) })}
            />
            <TextControl
              label={__('Alternativní text obrázku', 'speelcz')}
              value={imageAlt}
              onChange={(value) => setAttributes({ imageAlt: value })}
            />
            <TextControl
              label={__('Odkaz titulku (nepovinný)', 'speelcz')}
              type="url"
              value={url}
              onChange={(value) => setAttributes({ url: value })}
            />
          </PanelBody>
        </InspectorControls>
        <div {...blockProps}>
          <div className="speel-card__image">
            {imageUrl && <img src={imageUrl} alt={imageAlt} />}
            <MediaUploadCheck>
              <MediaUpload
                allowedTypes={['image']}
                value={imageId}
                onSelect={(media) => setAttributes({ imageId: media.id, imageUrl: media.sizes?.large?.url ?? media.url })}
                render={({ open }) => (
                  <Button className="speel-card__pick" variant={imageUrl ? 'secondary' : 'primary'} onClick={open}>
                    {imageUrl ? __('Změnit obrázek', 'speelcz') : __('Vybrat obrázek', 'speelcz')}
                  </Button>
                )}
              />
            </MediaUploadCheck>
          </div>
          <div className="speel-card__text">
            <RichText
              tagName="p"
              className="speel-card__title"
              value={title}
              allowedFormats={[]}
              disableLineBreaks
              onChange={(value) => setAttributes({ title: value })}
              placeholder={__('Titulek (jméno)', 'speelcz')}
            />
            <RichText
              tagName="p"
              className="speel-card__subtitle"
              value={subtitle}
              allowedFormats={[]}
              disableLineBreaks
              onChange={(value) => setAttributes({ subtitle: value })}
              placeholder={__('Podtitulek (funkce)', 'speelcz')}
            />
            {lines.map((line, index) => (
              <RichText
                key={index}
                tagName="p"
                className="speel-card__line"
                value={line}
                allowedFormats={[]}
                disableLineBreaks
                onChange={(value) => setLine(index, value)}
                placeholder={sprintf(/* translators: %d: line number. */ __('Řádek %d (e-mail a telefon se změní na odkaz)', 'speelcz'), index + 1)}
              />
            ))}
            {isSelected && (
              <div className="speel-card__buttons">
                <Button variant="secondary" onClick={() => setAttributes({ lines: [...lines, ''] })}>
                  {__('Přidat řádek', 'speelcz')}
                </Button>
                {lines.length > 0 && (
                  <Button variant="tertiary" isDestructive onClick={() => setAttributes({ lines: lines.slice(0, -1) })}>
                    {__('Odebrat poslední řádek', 'speelcz')}
                  </Button>
                )}
              </div>
            )}
          </div>
        </div>
      </>
    );
  },
  // Rendered by blocks/card/render.php.
  save: () => null,
});
