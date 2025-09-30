<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: { body: ["Montserrat", "sans-serif"] },
        colors: {
          blue: "#175A72",
          yellow: "#FFBB24",
          dark_yellow: "#FFA916",
          green: "#1AB91A",
          red: "#DF2F2F",
          dark_blue: "#003399",
          orange: "#FB8E0B",
          gray: "#D2D2D2",
          dark_gray: "#B8B8B8",
          light_gray: "#F1F1F1",
        },
        backgroundColor: {
          default: "#ffffff",
          paper: "#FFBB24",
          neutral: "#ECECEC",
        },
        textColor: {
          body: "#262626",
          heading: "#175A72",
        },
        boxShadow: {
          md: "0px 0px 10px rgba(38, 38, 38, 0.1)",
          lg: "0px 0px 10px rgba(38, 38, 38, 0.2)",
          xl: "0px 0px 10px rgba(38, 38, 38, 0.3)",
        },
      },
    },
  };
</script>
<!-- Banner -->
<section class="firstsectioncontact">
  <div class="relative">
    <img src="assets/img/contact/banniere.svg" alt="cover img" class="w-full h-auto"/>
    <div class="absolute top-0 left-0 w-full h-full bg-black opacity-40"></div>
    <span class="uppercase absolute top-1/2 left-1/2 text-white -translate-x-1/2 -translate-y-1/2 text-2xl md:text-6xl border-4 border-white rounded-full py-2 px-9 ms-bold fs-51">
      Contact
    </span>
  </div>
</section>
<!-- End of Banner -->

<!-- Form -->
<section class="flex flex-col items-center p-10 md:p-20 container mx-auto">
  <!-- Title -->
  <div class="flex-1 flex flex-col justify-center items-center text-2xl text-blue w-full">
    <span class="text-xl md:text-3xl ms-regular fs-34">Formulaire</span>
    <div class="relative">
      <span class="md:text-4xl text-2xl fs-34 ms-bold">Nous contacter</span>
      <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
    </div>
  </div>
  <!-- End of Title -->
  <!-- Content -->
  <p class="text-blue text-center pt-14 leading-6 w-4/6 ms-regular fs-15">
    Vous souhaitez un renseignement ? Vous avez une demande spécifique ?
    Vous ne trouvez pas sur notre site internet le produit qui habillera
    votre logo ou visuel pour votre <b>campagne de communication ?</b>
    <br/>
    Pas de panique ! Chez <b>Pantacom</b>, tous nos produits ne sont pas
    accessibles en ligne. Nous avons + de 25 000 références dans notre
    catalogue. Contactez-nous, un(e) spécialiste de
    <b>l'objet de communication Responsable</b> vous accompagnera de A à Z
    pour votre projet de <b>communication par l'objet !</b><br/>
    Faire confiance à <b>Pantacom</b>, c'est s'assurer d'avoir un
    <b>conseil sur-mesure</b> pour votre projet et votre cible tout en
    respectant votre budget !
  </p>
  <!-- End of Content -->

  <?php echo form_open_multipart('demande-contact', ['id' => 'form-contact']); ?>
	<div class="flex flex-col py-20 gap-5 formulaire-contact">
		<!-- include message block -->
		<?php $this->load->view('partials/_messages'); ?>
		<!-- form start -->
		<div class="flex justify-center gap-10 w-full form-contact-divs">
			<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-10 w-full div-form-contact">
				<input type="text" class="w-full focus:outline-none ms-regular fs-17" name="societe" placeholder="Société*" value="<?php echo old('name'); ?>" required>
			</div>
			<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-10 w-full div-form-contact">
				<input type="text" class="w-full focus:outline-none ms-regular fs-17" name="name" placeholder="NOM et Prénom" value="<?php echo old('nom'); ?>">
			</div>
		</div>
		<div class="flex justify-center gap-10 w-full form-contact-divs">
			<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-10 w-full div-form-contact">
				<input type="email" class="w-full focus:outline-none ms-regular fs-17" name="email" placeholder="Email*" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" value="<?php echo old('email'); ?>" required>
			</div>
			<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-10 w-full div-form-contact">
				<input type="text" class="w-full focus:outline-none ms-regular fs-17 mask-phone" name="telephone" placeholder="Téléphone*" value="<?php echo old('telephone'); ?>" required>
			</div>
		</div>
		<div class="flex justify-center gap-10 w-full">
			<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-10 w-full div-form-contact">
				<input type="text" class="w-full focus:outline-none ms-regular fs-17" name="objet" placeholder="Objet" value="<?php echo old('objet'); ?>">
			</div>
		</div>
		<div class="flex justify-center gap-10 w-full">
			<div class="lg:flex justify-between items-center border-gray border rounded-2xl py-2 pl-4 pr-3 h-56 w-full div-form-contact">
				<textarea class="w-full h-full focus:outline-none resize-none ms-regular fs-17" name="message" placeholder="Ecrivez votre message *" required ><?php echo old('message'); ?></textarea>
			</div>
		</div>
    <div style="position: absolute; left: -9999px;">
      <input type="text" id="website5" name="website5" autocomplete="off">
    </div>
    <div class="flex flex-col gap-4 w-full">
      <label style="color: #BFBFBF; font-size: 12px; font-family:'Montserrat-regular', sans-serif; font-weight: 400;"><strong>Pièce jointe (optionnel) - formats acceptés .png, .jpg, .jpeg, .gif, .pdf</strong></label>
      <div id="file-inputs-container">
        <div class="file-input-wrapper" id="file-input-1">
          <input type="file" name="file1" accept=".png, .jpg, .jpeg, .gif, .pdf" class="btn-form-file">
          <button type="button" class="remove-file-button" style="display: none;">&times;</button>
        </div>
      </div>
      <button type="button" id="add-file-button">Ajouter un fichier</button>
    </div>
		<div class="flex flex-col gap-4 w-full">
			<p class="fs-12 ms-regular ms-regular fs-17">Chez pantacom, on respecte la confidentialité de vos données<img style="width: 20px" src="<?php echo base_url(); ?>assets/img/icons8-wink.svg" />  -  Consultez notre <a href="<?php echo lang_base_url(); ?>confidentialite-des-donnees" class="link-terms" target="_blank"><strong>politique RGPD</strong></a></p>
		</div>
			<?php generate_recaptcha('contact'); ?>
		<div class="flex justify-center w-full">
			<button type="submit" class="bg-blue text-white text-xl px-16 py-1 rounded-full  ms-semibold fs-18 button-contact" id="submit-contact">
				Envoyer
			</button>
      <p class="display-none ms-regular fs-14 text-green text-confirmation-contact">
        Votre de demande de contact a bien été envoyé.
      </p>
			<?php if($_SERVER['SERVER_NAME'] == 'pantacom.fr' && !auth_check()): ?>
				<!-- Event snippet for Formulaire de contact conversion page
				In your html page, add the snippet and call gtag_report_conversion when someone clicks on the chosen link or button. -->
				
			<?php endif ?>
		</div>
	</div>
</section>
<?php echo form_close(); ?>
<!-- How to contact -->
<section class="bg-blue w-full p-10">
  <!-- Title -->
  <div class="flex-1 flex flex-col justify-center items-center text-2xl text-white w-full">
    <span class="text-xl md:text-3xl ms-regular">Contact</span>
    <div class="relative">
      <span class="md:text-4xl text-2xl ms-bold h3-contact">Comment nous contacter</span>
      <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
    </div>
  </div>
  <!-- End of Title -->
  <div class="py-14 flex flex-col lg:flex-row justify-center gap-10 lg:gap-0 liste-contact-type">
    <!-- Call -->
    <div class="text-white flex flex-col items-center gap-7 contact-type">
      <img src="assets/img/contact/phone.svg" alt="call svg" class="w-20" />
      <div class="flex flex-col items-center gap-2">
        <span class="text-2xl ms-bold">Appelez-nous</span>
        <p class="w-3/4 text-center ms-regular">
          Nous sommes à votre écoute du Lundi au Vendredi de 9h à 12h30 et
          de 14h à 18h. (10h le lundi)
        </p>
      </div>
      <button class="bg-yellow text-lg md:text-lg rounded-full px-8 py-1 ms-semibold">
        02 55 40 41 42
      </button>
    </div>
    <!-- End of Call -->
    <!-- Mail -->
    <div class="text-white flex flex-col items-center gap-7 contact-type">
      <img src="assets/img/contact/mail.svg" alt="call svg" class="w-20" />
      <div class="flex flex-col items-center gap-2">
        <span class="text-2xl ms-bold">Ecrivez-nous</span>
        <p class="w-3/4 text-center ms-regular p-contact-middle">
          Nous reviendrons vers vous le plus rapidement possible<br>
        </p>
      </div>
      <a href="mailto:contact@pantacom.fr?subject=Contact%20site%20Pantacom%20%3A" class="bg-yellow text-lg md:text-lg rounded-full px-8 py-1 ms-semibold" target="_blank">
        contact@pantacom.fr
      </a>
    </div>
    <!-- End of Mail -->
    <!-- Follow us -->
    <div class="text-white flex flex-col items-center gap-7 contact-type">
      <img src="assets/img/contact/linkdin.svg" alt="call svg" class="w-20" />
      <div class="flex flex-col items-center gap-2">
        <span class="text-2xl ms-bold">Suivez-nous</span>
        <p class="w-3/4 text-center ms-regular p-contact-middle">
          Abonnez-vous sur Linkedin pour suivre les actualités de Pantacom<br>
        </p>
      </div>
      <a href="https://www.linkedin.com/company/sarl-pantacom/?viewAsMember=true" class="bg-yellow text-lg md:text-lg rounded-full px-8 py-1 ms-semibold" target="_blank">
        Pantacom
      </a>
    </div>
    <!-- End of Follow us -->
  </div>
</section>
<!-- End of How to contact -->

<!-- Find us -->
<section class="flex flex-col items-center p-10 md:p-20 container mx-auto last-section-contact">
  <!-- Title -->
  <div class="flex-1 flex flex-col justify-center items-center text-2xl text-blue w-full">
    <span class="text-xl md:text-3xl ms-regular">Adresse</span>
    <div class="relative">
      <span class="ms-bold md:text-4xl text-2xl">Où nous trouver</span>
      <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
    </div>
  </div>
  <!-- End of Title -->
  <div class="py-20 relative text-adresse">
    <img src="assets/img/contact/img-office.png" alt="cover5 img" class="img-office-contact"/>
    <div class="w-80 h-60 bg-yellow rounded-3xl absolute left:1/4 md:left-1/2 lg:-right-56 top-1/3 flex flex-col justify-center text-white px-10 adresse-pantacom">
      <span class="ms-semibold pb-2 text-xl">Adresse</span>
      <p class="text-lg leading-6 ms-regular">
        Pantacom
        <br />
        1 Av. des Amethystes,
        <br />
        Parc de l'Aubinière,
        <br />
        44300 Nantes
        <br />
        02 55 40 41 42
        <br />
        contact@pantacom.fr
      </p>
    </div>
  </div>
  <img src="assets/img/contact/logo-pantacom.svg" alt="cover5 img" class="img-logo-pantacom-contact"/>
</section>
<!-- End of Find us -->
<script>
  $(document).ready(function () {
    const $formContact = $('#form-contact');
    const $submitBtnContact = $('#submit-contact');

    // Vérifie si le formulaire contact est présent
    if ($formContact.length && $submitBtnContact.length) {
        $submitBtnContact.prop('disabled', true).addClass('cursor-not-allowed');
    }

    var formInit = false;

    $('#form-contact input').click(function(){
      if(!formInit) {
        formInit = true;
        log_event('Contact', 'Formulaire commencé', '');
      }
    })
    function gtag_report_conversion_contact(url) {
      var callback_contact = function () {
      if (typeof(url) != 'undefined') {
        window.location = url;
      }
      };
      // Google Ads
      gtag('event', 'conversion', {
        'send_to': 'AW-622484504/mhd-CKjRqvACEJi46agC',
        'event_callback': callback_contact
      });

      // Bing Ads
      window.uetq = window.uetq || [];
      window.uetq.push('event', 'contact', {'event_category': 'contact', 'event_label': 'contact', 'event_value': '1'});

      // Linkedin Ads
      window.lintrk('track', { conversion_id: 5237745 });

      return false;
    }
  });
  function recaptchaCallbackContact() {
		const $formContact = $('#form-contact');
		const $submitBtnContact = $('#submit-contact');

		if ($formContact.length && $submitBtnContact.length) {
			$submitBtnContact.prop('disabled', false).removeClass('cursor-not-allowed');
		}
	}
</script>
<style>
	#footer {
		margin-top: 0;
	}
</style>
