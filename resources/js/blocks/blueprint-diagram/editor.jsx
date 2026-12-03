/**
 * WordPress dependencies
 */
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl, ToggleControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { __ } from '@wordpress/i18n';

/**
 * Edit one row of an array attribute (inputs or outputs).
 */
function ItemFields({ items, onChange, withGate }) {
  const set = (i, key, value) =>
    onChange(items.map((item, n) => (n === i ? { ...item, [key]: value } : item)));

  return items.map((item, i) => (
    <PanelBody key={i} title={item.title || `#${i + 1}`} initialOpen={false}>
      <TextControl label={__('Title', 'nynaeve')} value={item.title} onChange={(v) => set(i, 'title', v)} />
      <TextControl label={__('Sub line', 'nynaeve')} value={item.sub} onChange={(v) => set(i, 'sub', v)} />
      <TextControl label={__('Step tag (empty for none)', 'nynaeve')} value={item.tag} onChange={(v) => set(i, 'tag', v)} />
      <TextControl label={__('Phone list text', 'nynaeve')} value={item.mobile} onChange={(v) => set(i, 'mobile', v)} />
      {withGate && (
        <ToggleControl label={__('Human gate (amber outline)', 'nynaeve')} checked={!!item.gate} onChange={(v) => set(i, 'gate', v)} />
      )}
    </PanelBody>
  ));
}

export default function Edit({ attributes, setAttributes }) {
  const blockProps = useBlockProps();

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Accessibility', 'nynaeve')} initialOpen={false}>
          <TextControl label={__('Title', 'nynaeve')} value={attributes.title} onChange={(v) => setAttributes({ title: v })} />
          <TextareaControl label={__('Description', 'nynaeve')} value={attributes.description} onChange={(v) => setAttributes({ description: v })} />
          <TextControl label={__('Phone list label', 'nynaeve')} value={attributes.mobileLabel} onChange={(v) => setAttributes({ mobileLabel: v })} />
        </PanelBody>
        <PanelBody title={__('Column labels', 'nynaeve')} initialOpen={false}>
          <TextControl label={__('Inputs', 'nynaeve')} value={attributes.labelInputs} onChange={(v) => setAttributes({ labelInputs: v })} />
          <TextControl label={__('Core', 'nynaeve')} value={attributes.labelCore} onChange={(v) => setAttributes({ labelCore: v })} />
          <TextControl label={__('Outputs', 'nynaeve')} value={attributes.labelOutputs} onChange={(v) => setAttributes({ labelOutputs: v })} />
        </PanelBody>
        <PanelBody title={__('Core', 'nynaeve')} initialOpen={false}>
          <TextControl label={__('Title', 'nynaeve')} value={attributes.coreTitle} onChange={(v) => setAttributes({ coreTitle: v })} />
          <TextControl label={__('Sub line', 'nynaeve')} value={attributes.coreSub} onChange={(v) => setAttributes({ coreSub: v })} />
          <TextControl label={__('Stages (comma separated, max 4)', 'nynaeve')} value={attributes.coreStages.join(', ')} onChange={(v) => setAttributes({ coreStages: v.split(',').map((s) => s.trim()).filter(Boolean).slice(0, 4) })} />
          <TextControl label={__('Note', 'nynaeve')} value={attributes.coreNote} onChange={(v) => setAttributes({ coreNote: v })} />
          <TextControl label={__('Phone list text', 'nynaeve')} value={attributes.coreMobile} onChange={(v) => setAttributes({ coreMobile: v })} />
        </PanelBody>
        <PanelBody title={__('Inputs', 'nynaeve')} initialOpen={false}>
          <ItemFields items={attributes.inputs} onChange={(v) => setAttributes({ inputs: v })} />
        </PanelBody>
        <PanelBody title={__('Outputs', 'nynaeve')} initialOpen={false}>
          <ItemFields items={attributes.outputs} onChange={(v) => setAttributes({ outputs: v })} withGate />
        </PanelBody>
        <PanelBody title={__('Training band', 'nynaeve')} initialOpen={false}>
          <TextControl label={__('Band text (empty hides it)', 'nynaeve')} value={attributes.training} onChange={(v) => setAttributes({ training: v })} />
          <TextControl label={__('Phone list title', 'nynaeve')} value={attributes.trainingMobileTitle} onChange={(v) => setAttributes({ trainingMobileTitle: v })} />
          <TextControl label={__('Phone list text', 'nynaeve')} value={attributes.trainingMobile} onChange={(v) => setAttributes({ trainingMobile: v })} />
        </PanelBody>
      </InspectorControls>

      <div {...blockProps}>
        <ServerSideRender block="imagewize/blueprint-diagram" attributes={attributes} />
      </div>
    </>
  );
}
