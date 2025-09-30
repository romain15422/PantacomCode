<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- Wrapper -->
<div id="wrapper">
    <img class='angle-404-haut-droite' src="<?php echo base_url(); ?>assets/img/vague-haut-droite.svg" alt="image de coin de page qui ressemble a une vague">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="div-page-confirm">
                    <div class="message-confirm">
                        <img src="<?php echo base_url(); ?>assets/img/devis-envoyer.svg" alt="ecran d'ordinateur avec un message ok">
                        <h1 class="title">Pantacom vous remercie pour votre demande de devis.</h1>
                        <p class="message-order-number">n° #<?php echo $order_number; ?></p>
                        <p class="p-complete-payment">Vous allez recevoir une confirmation de demande de devis par mail</p>
                        <p class="p-complete-payment">Un commercial prendra contact avec vous pour discuter de votre projet</p>
                        <div class="search-bar-404">
                            <?php echo form_open(lang_base_url() . 'search', ['id' => 'form_validate_search', 'class' => 'form_search_main', 'method' => 'get']); ?>
                                <input type="hidden" class="search_type_input" name="search_type" value="product">
                                <input type="text" name="search" maxlength="300" pattern=".*\S+.*" id="input_search_pantacom2" class="form-control input-search" value="<?php echo (!empty($filter_search)) ? $filter_search : ''; ?>" placeholder="À la recherche de mon Goodies..." required autocomplete="off">
                                <button class="btn btn-default btn-search"><i class="icon-search"></i></button>
                                <img class="search-baseline-ajax-loader" src="/assets/img/ajax-loader.gif"  alt="trois petits points"/>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                    <div class="btn-message-confirm">
                        <a class="btn-404" href="<?php echo lang_base_url(); ?>">Retour à l'accueil</a>
                        <a class="btn-404" href="/contact">Contactez-nous</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <img class='angle-404-bas-gauche' src="<?php echo base_url(); ?>assets/img/vague-bas-gauche.svg" alt="image de coin de page qui ressemble a une vague">
</div>
<!-- Wrapper End-->

<style>
    .circle-loader{margin-bottom:3.5em;border:1px solid rgba(0,0,0,0.2);border-left-color:#5cb85c;animation:loader-spin 1.2s infinite linear;position:relative;display:inline-block;vertical-align:top;border-radius:50%;width:7em;height:7em}.load-complete{-webkit-animation:none;animation:none;border-color:#5cb85c;transition:border 500ms ease-out}.checkmark{display:none}.checkmark.draw:after{animation-duration:800ms;animation-timing-function:ease;animation-name:checkmark;transform:scaleX(-1) rotate(135deg)}.checkmark:after{opacity:1;height:3.5em;width:1.75em;transform-origin:left top;border-right:3px solid #5cb85c;border-top:3px solid #5cb85c;content:'';left:1.75em;top:3.5em;position:absolute}@keyframes loader-spin{0%{transform:rotate(0deg)}100%{transform:rotate(360deg)}}@keyframes checkmark{0%{height:0;width:0;opacity:1}20%{height:0;width:1.75em;opacity:1}40%{height:3.5em;width:1.75em;opacity:1}100%{height:3.5em;width:1.75em;opacity:1}}.error-circle{margin-bottom:3.5em;border:1px solid #dc3545;position:relative;display:inline-block;vertical-align:top;border-radius:50%;width:7em;height:7em;line-height:7em;color:#dc3545}.error-circle i{font-size:30px}
</style>
<script>
    $(document).ready(function () {
        $('.circle-loader').toggleClass('load-complete');
        $('.checkmark').toggle();
    });
</script>
<?php if (!empty($this->session->userdata('mds_send_email_data'))): ?>
	<script>
        $(document).ready(function () {
            var data = JSON.parse(<?php echo json_encode($this->session->userdata("mds_send_email_data"));?>);
            if (data) {
                data[csfr_token_name] = $.cookie(csfr_cookie_name);
                data['lang_folder'] = lang_folder;
                data['form_lang_base_url'] = '<?php echo lang_base_url(); ?>';
                $.ajax({
                    type: "POST",
                    url: base_url + "ajax_controller/send_email",
                    data: data,
                    success: function (response) {
                    }
                });
            }
        });
	</script>
<?php endif;
$this->session->unset_userdata('mds_send_email_data'); ?>


<?php /*
<script>
var data = '<?php echo $data_layer ?>';
var json = JSON.parse(data);
window.dataLayer = window.dataLayer || [];
dataLayer.push(json);
</script>
*/ ?>


<?php if($_SERVER['SERVER_NAME'] == 'pantacom.fr' && !auth_check()): ?>

  <!-- Google : Event snippet for Demande de devis conversion page -->
  <script>
    gtag('event', 'conversion', {
        'send_to': 'AW-622484504/IyDICLCSquYCEJi46agC',
        'transaction_id': '<?php echo $order->order_number ?>'
    });
  </script>

  <!-- Bing : Event snippet for Demande de devis conversion page -->
  <script>
    window.uetq = window.uetq || [];
    window.uetq.push('event', 'devis', {'event_category': 'devis', 'event_label': 'devis', 'event_value': '1'});
  </script>

  <!-- Linkedin : Event snippet for Demande de devis conversion page -->
  <script>
    window.lintrk('track', { conversion_id: 4580785 });
  </script>

  <?php /*
  <script>
  // Microsoft Ads
  (function(w,d,t,r,u){var f,n,i;w[u]=w[u]||[],f=function(){var o={ti:"134595991"};o.q=w[u],w[u]=new UET(o),w[u].push("pageLoad")},n=d.createElement(t),n.src=r,n.async=1,n.onload=n.onreadystatechange=function(){var s=this.readyState;s&&s!=="loaded"&&s!=="complete"||(f(),n.onload=n.onreadystatechange=null)},i=d.getElementsByTagName(t)[0],i.parentNode.insertBefore(n,i)})(window,document,"script","//bat.bing.com/bat.js","uetq");
  window.uetq = window.uetq || [];
  window.uetq.push('event', '', { 'revenue_value': '<?php echo $order_total ?>', 'currency': 'EUR' });
  </script>
  */ ?>

<?php endif; ?>
