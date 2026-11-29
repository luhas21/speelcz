import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, RichText, useBlockProps } from '@wordpress/block-editor';
import { Button, PanelBody, RangeControl, SelectControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import metadata from '../../../../blocks/title/block.json';

registerBlockType(metadata, {
  edit: function Edit({ attributes, setAttributes, isSelected }) {
    const { lines, aside, below, level, size, variant, offset, align } = attributes;
    const showAside = isSelected || aside !== '';
    const blockProps = useBlockProps({
      className: `speel-title--${size} speel-title--${variant} is-placed-${align}${showAside ? ' has-aside' : ''}`,
      style: { '--speel-offset': `${offset}px`, '--speel-rows': lines.length },
    });
    const Heading = `h${level}`;
    const setLine = (index, value) => setAttributes({ lines: lines.map((line, i) => (i === index ? value : line)) });
    const addLine = () => setAttributes({ lines: [...lines, ''] });
    const removeLine = (index) => setAttributes({ lines: lines.filter((line, i) => i !== index) });

    return (
      <>
        <InspectorControls>
          <PanelBody title={__('Rámečkovaný nadpis', 'speelcz')}>
            <SelectControl
              label={__('Úroveň nadpisu', 'speelcz')}
              value={level}
              options={[1, 2, 3].map((value) => ({ label: `H${value}`, value }))}
              onChange={(value) => setAttributes({ level: Number(value) })}
            />
            <SelectControl
              label={__('Velikost', 'speelcz')}
              value={size}
              options={[
                { label: __('Velký (úvod stránky)', 'speelcz'), value: 'display' },
                { label: __('Sekce', 'speelcz'), value: 'section' },
                { label: __('Menší', 'speelcz'), value: 'small' },
              ]}
              onChange={(value) => setAttributes({ size: value })}
            />
            <SelectControl
              label={__('Vzhled', 'speelcz')}
              value={variant}
              options={[
                { label: __('Obrys', 'speelcz'), value: 'outline' },
                { label: __('Modrá výplň', 'speelcz'), value: 'filled' },
              ]}
              onChange={(value) => setAttributes({ variant: value })}
            />
            <SelectControl
              label={__('Umístění', 'speelcz')}
              value={align}
              options={[
                { label: __('Vlevo', 'speelcz'), value: 'left' },
                { label: __('Na střed', 'speelcz'), value: 'center' },
                { label: __('Vpravo', 'speelcz'), value: 'right' },
              ]}
              onChange={(value) => setAttributes({ align: value })}
            />
            <RangeControl
              label={__('Odsazení řádků (px)', 'speelcz')}
              value={offset}
              min={0}
              max={240}
              step={4}
              onChange={(value) => setAttributes({ offset: value ?? 100 })}
            />
          </PanelBody>
        </InspectorControls>
        <div {...blockProps}>
          <div className="speel-title__inner">
          <Heading className="speel-title__heading">
            {lines.map((line, index) => (
              <RichText
                key={index}
                tagName="span"
                className="speel-title__line"
                style={{ '--speel-line': index }}
                value={line}
                allowedFormats={[]}
                disableLineBreaks
                onChange={(value) => setLine(index, value)}
                placeholder={sprintf(/* translators: %d: line number. */ __('Řádek %d', 'speelcz'), index + 1)}
              />
            ))}
          </Heading>
            {showAside && (
              <RichText
                tagName="p"
                className="speel-title__aside"
                value={aside}
                onChange={(value) => setAttributes({ aside: value })}
                placeholder={__('Text vedle prvního řádku (nepovinný)', 'speelcz')}
              />
            )}
            {(isSelected || below !== '') && (
              <RichText
                tagName="p"
                className="speel-title__below"
                value={below}
                onChange={(value) => setAttributes({ below: value })}
                placeholder={__('Odstavec pod posledním řádkem (nepovinný)', 'speelcz')}
              />
            )}
          </div>
          {isSelected && (
            <div className="speel-title__buttons">
              <Button variant="secondary" onClick={addLine}>
                {__('Přidat řádek', 'speelcz')}
              </Button>
              {lines.length > 1 && (
                <Button variant="tertiary" isDestructive onClick={() => removeLine(lines.length - 1)}>
                  {__('Odebrat poslední řádek', 'speelcz')}
                </Button>
              )}
            </div>
          )}
        </div>
      </>
    );
  },
  // Rendered by blocks/title/render.php.
  save: () => null,
});
