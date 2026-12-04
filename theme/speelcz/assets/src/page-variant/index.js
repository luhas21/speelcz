import { SelectControl, ToggleControl } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { useEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';

// The canvas may be an iframe which loads late and is recreated by the device
// preview, so the class is re-applied periodically.
function applyVariant(variant) {
  const frame = document.querySelector('iframe[name="editor-canvas"]');
  const canvas = (frame ? frame.contentDocument : document)?.querySelector('.editor-styles-wrapper');
  canvas?.classList.toggle('speel-variant-blue', variant === 'blue');
}

function PageVariantPanel() {
  const { postType, meta } = useSelect((select) => {
    const editor = select('core/editor');
    return {
      postType: editor.getCurrentPostType(),
      meta: editor.getEditedPostAttribute('meta'),
    };
  }, []);
  const { editPost } = useDispatch('core/editor');
  const variant = meta?.speelcz_variant || 'light';

  useEffect(() => {
    if (postType !== 'page') {
      return undefined;
    }
    applyVariant(variant);
    const timer = setInterval(() => applyVariant(variant), 500);
    return () => clearInterval(timer);
  }, [postType, variant]);

  if (postType !== 'page') {
    return null;
  }

  return (
    <PluginDocumentSettingPanel name="speelcz-variant" title={__('Vzhled stránky', 'speelcz')}>
      <SelectControl
        __nextHasNoMarginBottom
        label={__('Barevná varianta', 'speelcz')}
        value={variant}
        options={[
          { label: __('Světlá', 'speelcz'), value: 'light' },
          { label: __('Modrá', 'speelcz'), value: 'blue' },
        ]}
        onChange={(value) => editPost({ meta: { speelcz_variant: value } })}
      />
      <div style={{ marginTop: 24 }}>
        <ToggleControl
          __nextHasNoMarginBottom
          label={__('Skrýt název stránky', 'speelcz')}
          help={__('Použijte, když má stránka vlastní nadpis v obsahu.', 'speelcz')}
          checked={Boolean(meta?.speelcz_hide_title)}
          onChange={(value) => editPost({ meta: { speelcz_hide_title: value } })}
        />
      </div>
    </PluginDocumentSettingPanel>
  );
}

registerPlugin('speelcz-page-variant', { render: PageVariantPanel });
