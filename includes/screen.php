<?php
/**
 * @package VoteTap
 */
defined( 'ABSPATH' ) || exit;

?>
<div id="votetap-admin" class="dashboard">
<header class="mast">
  <div class="inner">
    <img class="logo" src="<?php echo esc_url( plugins_url( 'assets/logo.svg', \VoteTap\FILE ) ); ?>" alt="VoteTap" width="132" height="35">
    <nav class="tabs" aria-label="<?php esc_attr_e( 'Plugin settings', 'votetap' ); ?>" role="tablist">
      <button type="button" role="tab" id="t-design" aria-controls="design" aria-selected="true" data-icon="paint"><?php esc_html_e( 'Appearance', 'votetap' ); ?></button>
      <button type="button" role="tab" id="t-place" aria-controls="place" aria-selected="false" tabindex="-1" data-icon="layout"><?php esc_html_e( 'Placement', 'votetap' ); ?></button>
      <button type="button" role="tab" id="t-rules" aria-controls="rules" aria-selected="false" tabindex="-1" data-icon="hand"><?php esc_html_e( 'Voting', 'votetap' ); ?></button>
    </nav>
    <div class="actions">
     <button type="button" id="discard" hidden><?php esc_html_e( 'Cancel', 'votetap' ); ?></button>
     <button type="button" id="save" class="ts-button" data-icon="save"><?php esc_html_e( 'Save changes', 'votetap' ); ?></button>
    </div>
  </div>
 </header>
 <div class="ts-layers">
  <?php \VoteTap\support_panel(); ?>
  <section class="tools">
   <div id="design" role="tabpanel" aria-labelledby="t-design">
    <div class="heading"><h1 class="title ts-title"><?php esc_html_e( 'Button appearance', 'votetap' ); ?></h1><button type="button" class="textbtn defaults" data-icon="reset"><?php esc_html_e( 'Reset appearance', 'votetap' ); ?></button></div>
    <div class="surface setup">
     <fieldset class="styles"><legend><?php esc_html_e( 'Choose a style', 'votetap' ); ?></legend><div id="choices"></div></fieldset>
     <div class="options">
      <div class="row"><label id="label-size"><?php esc_html_e( 'Size', 'votetap' ); ?></label><div id="size" class="segments" role="group" aria-labelledby="label-size"></div></div>
      <div class="row" id="totals-row"><label for="totals"><?php esc_html_e( 'Votes', 'votetap' ); ?></label><div class="sel"><select id="totals">
        <option value="always"><?php esc_html_e( 'Always show', 'votetap' ); ?></option><option value="after"><?php esc_html_e( 'After voting', 'votetap' ); ?></option><option value="never"><?php esc_html_e( 'Hide', 'votetap' ); ?></option>
      </select></div></div>
      <div class="row"><label for="motion"><?php esc_html_e( 'Animate on click', 'votetap' ); ?></label><input type="checkbox" role="switch" id="motion" checked></div>
      <div id="custom" hidden>
       <div id="fields"></div>
      </div>
     </div>
    </div>
   </div>
   <div id="place" role="tabpanel" aria-labelledby="t-place" hidden>
    <div class="heading"><h1 class="title ts-title"><?php esc_html_e( 'Placement', 'votetap' ); ?></h1><button type="button" class="textbtn defaults" data-icon="reset"><?php esc_html_e( 'Reset placement', 'votetap' ); ?></button></div>
    <div class="surface setup">
      <fieldset class="locations"><legend><?php esc_html_e( 'Content type', 'votetap' ); ?></legend><div id="scopes"></div></fieldset>
      <div class="options">
       <div class="row"><label for="active" id="where"></label><input type="checkbox" id="active" role="switch"></div>
       <div id="overrides">
        <div class="row"><label for="override"><?php esc_html_e( 'Button style', 'votetap' ); ?></label><div class="sel"><select id="override"></select></div></div>
        <div class="row"><label for="position"><?php esc_html_e( 'Position', 'votetap' ); ?></label><div class="sel"><select id="position"></select></div></div>
        <div class="row"><label id="label-align"><?php esc_html_e( 'Alignment', 'votetap' ); ?></label><div id="align" class="segments" role="group" aria-labelledby="label-align"></div></div>
       </div>
       <p id="inherited" class="tip"></p>
      </div>
    </div>
   </div>
   <div id="rules" role="tabpanel" aria-labelledby="t-rules" hidden>
    <div class="heading"><h1 class="title ts-title"><?php esc_html_e( 'Voting rules', 'votetap' ); ?></h1><button type="button" class="textbtn defaults" data-icon="reset"><?php esc_html_e( 'Reset rules', 'votetap' ); ?></button></div>
    <div class="surface setup">
     <fieldset class="people"><legend><?php esc_html_e( 'Who can vote?', 'votetap' ); ?></legend>
       <label class="option"><input type="radio" name="access" value="everyone"><span><strong><?php esc_html_e( 'All visitors', 'votetap' ); ?></strong><span><?php esc_html_e( 'Readers can vote without signing in.', 'votetap' ); ?></span></span></label>
       <label class="option"><input type="radio" name="access" value="members"><span><strong><?php esc_html_e( 'Signed-in users only', 'votetap' ); ?></strong><span><?php esc_html_e( 'Guests see the buttons and a prompt to sign in.', 'votetap' ); ?></span></span></label>
     </fieldset>
     <div class="options">
      <div class="row tall"><label for="change"><?php esc_html_e( 'Allow vote changes', 'votetap' ); ?><small><?php esc_html_e( 'Choosing the other thumb replaces the previous vote.', 'votetap' ); ?></small></label><input id="change" type="checkbox" role="switch"></div>
      <div class="row tall"><label for="undo"><?php esc_html_e( 'Allow vote removal', 'votetap' ); ?><small><?php esc_html_e( 'Clicking the same thumb again removes the vote.', 'votetap' ); ?></small></label><input id="undo" type="checkbox" role="switch"></div>
      <p class="tip" id="ruleTip"></p>
     </div>
    </div>
   </div>
  </section>
  <div class="vt-preview-column">
  <section class="preview" aria-label="<?php esc_attr_e( 'Site preview', 'votetap' ); ?>">
    <div class="heading">
     <h2><?php esc_html_e( 'Live preview', 'votetap' ); ?></h2>
     <div class="views">
       <div class="devices" role="group" aria-label="<?php esc_attr_e( 'Preview width', 'votetap' ); ?>">
         <button type="button" class="iconbtn" id="wide" aria-label="<?php esc_attr_e( 'Desktop', 'votetap' ); ?>" title="<?php esc_attr_e( 'Desktop', 'votetap' ); ?>" aria-pressed="true" data-icon="desktop"></button>
         <button type="button" class="iconbtn" id="narrow" aria-label="<?php esc_attr_e( 'Phone', 'votetap' ); ?>" title="<?php esc_attr_e( 'Phone', 'votetap' ); ?>" aria-pressed="false" data-icon="mobile"></button>
       </div>
       <button type="button" class="iconbtn" id="theme" aria-label="<?php esc_attr_e( 'Dark theme', 'votetap' ); ?>" title="<?php esc_attr_e( 'Dark theme', 'votetap' ); ?>" aria-pressed="false" data-icon="moon"></button>
     </div>
    </div>
    <div id="who" class="identity" hidden><span><?php esc_html_e( 'Preview as', 'votetap' ); ?></span><div class="segments" id="ident" role="group" aria-label="<?php esc_attr_e( 'Preview access', 'votetap' ); ?>"></div></div>
    <div id="device" data-theme="light">
     <div class="surface example">
      <div class="art" aria-hidden="true"><img alt="" src="<?php echo esc_url( plugins_url( 'assets/landscape.svg', \VoteTap\FILE ) ); ?>" width="960" height="360"></div>
      <article class="post">
        <div id="articleTitle"><h3></h3><p class="byline"></p></div>
        <div id="paragraph"><p></p></div>
        <div class="ballot">
          <div class="sample"></div>
          <p id="notice" role="status" hidden></p>
        </div>
      </article>
     </div>
    </div>
    <div class="meta"><span id="summary"></span><button class="textbtn" type="button" id="clear" data-icon="reset" hidden><?php esc_html_e( 'Reset preview vote', 'votetap' ); ?></button></div>
    <div class="help" data-icon="pointer"><p><?php esc_html_e( 'Click a thumb to try voting. Preview votes are never saved.', 'votetap' ); ?></p></div>
    <button type="button" class="textbtn back" data-icon="up"><?php esc_html_e( 'Back to settings', 'votetap' ); ?></button>
  </section>
  </div>
  <?php \VoteTap\data_panel(); ?>
 </div>
 <button type="button" id="show" data-icon="eye"><?php esc_html_e( 'Preview', 'votetap' ); ?></button>
<output id="toast" role="status" aria-live="polite" hidden></output>
<output class="live sr" role="status" aria-live="polite"></output>

</div>
