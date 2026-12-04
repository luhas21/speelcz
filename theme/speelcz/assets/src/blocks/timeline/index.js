import { registerBlockType } from '@wordpress/blocks';
import { RichText, useBlockProps } from '@wordpress/block-editor';
import { Button } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import metadata from '../../../../blocks/timeline/block.json';

registerBlockType(metadata, {
  edit: function Edit({ attributes, setAttributes, isSelected }) {
    const { items } = attributes;
    const blockProps = useBlockProps({
      className: 'is-editing',
      style: { '--speel-timeline-count': items.length, '--speel-timeline-slots': 2 * Math.max(3, Math.round(45 / items.length)) },
    });
    const setItem = (index, patch) => setAttributes({
      items: items.map((item, i) => (i === index ? { ...item, ...patch } : item)),
    });

    return (
      <div {...blockProps}>
        <ol className="speel-timeline__list">
          {items.map((item, index) => (
            <li className="speel-timeline__item" key={index}>
              <RichText
                tagName="span"
                className="speel-timeline__year"
                value={item.year}
                allowedFormats={[]}
                disableLineBreaks
                onChange={(value) => setItem(index, { year: value })}
                placeholder={__('Rok', 'speelcz')}
              />
              <span className="speel-timeline__tick" aria-hidden="true" />
              <div className="speel-timeline__desc">
                <RichText
                  tagName="p"
                  className="speel-timeline__title"
                  value={item.title}
                  allowedFormats={[]}
                  disableLineBreaks
                  onChange={(value) => setItem(index, { title: value })}
                  placeholder={__('Titulek milníku', 'speelcz')}
                />
                <RichText
                  tagName="p"
                  className="speel-timeline__text"
                  value={item.text}
                  onChange={(value) => setItem(index, { text: value })}
                  placeholder={sprintf(/* translators: %d: milestone number. */ __('Popis milníku %d', 'speelcz'), index + 1)}
                />
              </div>
            </li>
          ))}
        </ol>
        {isSelected && (
          <div className="speel-timeline__buttons">
            <Button variant="secondary" onClick={() => setAttributes({ items: [...items, { year: '', title: '', text: '' }] })}>
              {__('Přidat milník', 'speelcz')}
            </Button>
            {items.length > 1 && (
              <Button variant="tertiary" isDestructive onClick={() => setAttributes({ items: items.slice(0, -1) })}>
                {__('Odebrat poslední milník', 'speelcz')}
              </Button>
            )}
          </div>
        )}
      </div>
    );
  },
  // Rendered by blocks/timeline/render.php.
  save: () => null,
});
