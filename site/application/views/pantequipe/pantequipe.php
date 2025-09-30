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
<section class="first-section-pantequipe">
  <div class="relative">
    <img src="<?php echo base_url().'assets/img/pantequipe/banniere.svg'?>" alt="cover img" class="w-full h-auto"/>
    <div class="absolute top-0 left-0 w-full h-full bg-black opacity-40"></div>
    <h1 class="uppercase absolute top-1/2 left-1/2 text-white -translate-x-1/2 -translate-y-1/2 text-2xl md:text-6xl border-4 border-white rounded-full py-2 px-9 ms-bold fs-51">
      Pant'Équipe
    </h1>
  </div>
</section>
<!-- End of Banner -->

<!-- Explain -->
<section class="flex flex-col items-center p-10 md:p-20 container mx-auto">
  <!-- Title -->
  <div class="flex-1 flex flex-col justify-center items-center text-2xl text-blue w-full">
    <span class="text-xl md:text-3xl ms-regular fs-34">Pantacom</span>
    <div class="relative">
      <span class="font-bold md:text-4xl text-2xl ms-bold fs-34">C'est quoi ?</span>
      <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
    </div>
  </div>
  <!-- End of Title -->
  <!-- Content -->
  <div class="flex flex-col lg:flex-row pt-10 lg:pt-20 gap-10 items-center">
    <img src="<?php echo base_url().'assets/img/pantequipe/cercle.svg'?>" alt="co img" class="object-contain lg:w-1/4 w-auto"/>
    <p class="text-blue text-lg leading-6 ms-regular fs-18 text-pantequipe">
      La Société pantacom c'est une rencontre entre personnes entreprenant
      la même envie :
      <br /><br />
      <b>« Rendre l'objet de communication plus Green ! »</b>
      <br /><br />
      Après une expérience, de tous les membres, dans le domaine de la
      communication par l'objet, nous avons eu l'ambition de proposer des
      <b>objets publicitaires responsables :</b>
      <br /><br />
      Par leur matière (fibre de bambou, blé, bois recyclés, ...)
      <br />
      Par leur provenance (sourcing local, national et Europe).
      <br />
      Et par leur utilisation durable (gourdes, lunchbox, couverts,...)
      <br />
      Nous reston persuadés que l'avenir de la communication se devra d'êter
      en respect avec une démarche RSE et c'est pour cela que nous en
      faisons les fondements de notre démarche.
      <br /><br />
      Pourquoi le nom pantacom ?
      <br />
      <b>« Pant »</b> pour Pantone, le code couleur de référence dans notre
      métier.
      <br />
      <b>« Com »</b> pour Communication.
    </p>
  </div>
  <!-- End of Content -->
  <div
    class="flex flex-col lg:flex-row items-center justify-between gap-10 pt-20 container mx-auto"
  ></div>
</section>
<!-- End of Explain -->

<!-- Valeurs -->
<section class="bg-blue w-full p-10">
  <!-- Title -->
  <div class="flex-1 flex flex-col justify-center items-center text-2xl text-white w-full py-5">
    <div class="relative">
      <span class="font-bold md:text-4xl text-2xl ms-bold fs-34">Nos valeurs</span>
      <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
    </div>
  </div>
  <!-- End of Title -->
  <!-- Valeurs -->
  <div class="box-value">
    <!-- Card -->
    <div class="flex flex-col gap-2 justify-center items-center value">
      <img src="<?php echo base_url(); ?>assets/img/pantequipe/excellence.svg" alt="excellence img" class="object-contain w-18 h-auto"/>
      <div class="relative">
        <span class="font-bold text-white ms-medium fs-23">Excellence</span>
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <!-- End of Card -->
    <!-- Card -->
    <div class="flex flex-col gap-2 justify-center items-center value">
      <img src="<?php echo base_url(); ?>assets/img/pantequipe/engagement.svg" alt="engagement img" class="object-contain w-18 h-auto"/>
      <div class="relative">
        <span class="font-bold text-white ms-medium fs-23">Engagement</span>
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <!-- End of Card -->
    <!-- Card -->
    <div class="flex flex-col gap-2 justify-center items-center value">
      <img src="<?php echo base_url(); ?>assets/img/pantequipe/impact.svg" alt="impact img" class="object-contain w-18 h-auto"/>
      <div class="relative">
        <span class="font-bold text-white ms-medium fs-23">Impact</span>
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <!-- End of Card -->
    <!-- Card -->
    <div class="flex flex-col gap-2 justify-center items-center value">
      <img src="<?php echo base_url(); ?>assets/img/pantequipe/cohesion.svg" alt="cohesion img" class="object-contain w-18 h-auto"/>
      <div class="relative">
        <span class="font-bold text-white ms-medium fs-23">Cohésion</span>
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <!-- End of Card -->
    <!-- Card -->
    <div class="flex flex-col gap-2 justify-center items-center value">
      <img src="<?php echo base_url(); ?>assets/img/pantequipe/confiance.svg" alt="confiance img" class="object-contain w-18 h-auto"/>
      <div class="relative">
        <span class="font-bold text-white ms-medium fs-23">Confiance</span>
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <!-- End of Card -->
    <!-- Card -->
    <div class="flex flex-col gap-2 justify-center items-center value">
      <img src="<?php echo base_url(); ?>assets/img/pantequipe/transparence.svg" alt="transparence img" class="object-contain w-18 h-auto"/>
      <div class="relative">
        <span class="font-bold text-white ms-medium fs-23">Transparence</span>
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <!-- End of Card -->
    <!-- Card -->
    <div class="flex flex-col gap-2 justify-center items-center value">
      <img src="<?php echo base_url(); ?>assets/img/pantequipe/passion.svg" alt="passion img" class="object-contain w-18 h-auto"/>
      <div class="relative">
        <span class="font-bold text-white ms-medium fs-23">Passion</span>
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <!-- End of Card -->
    <!-- Card -->
    <div class="flex flex-col gap-2 justify-center items-center value">
      <img src="<?php echo base_url(); ?>assets/img/pantequipe/savoir.svg" alt="savoir img" class="object-contain w-18 h-auto"/>
      <div class="relative">
        <span class="font-bold text-white ms-medium fs-23">Savoir</span>
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <!-- End of Card -->
    <!-- Card -->
    <div class="flex flex-col gap-2 justify-center items-center value">
      <img src="<?php echo base_url(); ?>assets/img/pantequipe/convivialite.svg" alt="phone2 img" class="object-contain w-18 h-auto"/>
      <div class="relative">
        <span class="font-bold text-white ms-medium fs-23">Convivialité</span>
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <!-- End of Card -->
  </div>
  <!-- End of Valeurs -->
</section>
<!-- End of Valeurs -->

<!-- Equipe -->
<section class="bg-white w-full p-10">
  <!-- Title -->
  <div class="flex-1 flex flex-col justify-center items-center text-2xl text-blue w-full py-5">
    <div class="relative">
      <span class="md:text-4xl text-2xl ms-bold">L'Équipe</span>
      <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
    </div>
  </div>
  <!-- End of Title -->

  <!-- Description -->
  <div class="w-full flex justify-center description-team">
    <p class="ms-regular fs-18 text-center text-blue">
      Découvrez ci-dessous <b>notre équipe</b> composée de plusieurs talents
      dans différents domaine qui apporteront
      <b>leurs connaissances et leurs expertises</b> pour mener à bien votre
      projet !
    </p>
  </div>
  <!-- End of Description -->
    <div class="owl-carousel team-slider banner-other-product">
       <!-- User 1 -->
       <div class="worker">
        <div class="relative worker-img">
          <img src="<?php echo base_url(); ?>assets/img/pantequipe/danitza.png" alt="user img" />
        </div>
        <div class="flex flex-col  text-blue text-center w-5/6">
          <span class="ms-bold fs-26">Danitza</span>
          <span class="ms-regualar fs-15">Expert-Conseil Objets Médias</span>
        </div>
      </div>
      <!-- End of User 1 -->
      <!-- User 1 -->
      <div class="worker">
      <div class="relative worker-img">
        <img src="<?php echo base_url(); ?>assets/img/pantequipe/adelineb.png" alt="user img" />
      </div>
      <div class="flex flex-col  text-blue text-center w-5/6">
        <span class="ms-bold fs-26">Adeline</span>
        <span class="ms-regualar fs-15">Chargée de production</span>
      </div>
      </div>
      <!-- End of User 1 -->
       <!-- User 1 -->
       <div class="worker">
        <div class="relative worker-img">
          <img src="<?php echo base_url(); ?>assets/img/pantequipe/ambre.png" alt="user img" />
        </div>
        <div class="flex flex-col  text-blue text-center w-5/6">
          <span class="ms-bold fs-26">Ambre</span>
          <span class="ms-regualar fs-15">Experte-Conseil Objets Médias</span>
        </div>
      </div>
      <!-- End of User 1 -->
       <!-- User 1 -->
       <div class="worker">
        <div class="relative worker-img">
          <img src="<?php echo base_url(); ?>assets/img/pantequipe/adelinec.png" alt="user img" />
        </div>
        <div class="flex flex-col  text-blue text-center w-5/6">
          <span class="ms-bold fs-26">Adeline</span>
          <span class="ms-regualar fs-15">Directrice Administrative et Financière</span>
        </div>
      </div>
      <!-- End of User 1 -->
       <!-- User 1 -->
       <div class="worker">
        <div class="relative worker-img">
          <img src="<?php echo base_url(); ?>assets/img/pantequipe/theo.png" alt="user img" />
        </div>
        <div class="flex flex-col  text-blue text-center w-5/6">
          <span class="ms-bold fs-26">Théo</span>
          <span class="ms-regualar fs-15">Designer Graphiste</span>
        </div>
      </div>
      <!-- End of User 1 -->
       <!-- User 1 -->
       <div class="worker">
        <div class="relative worker-img">
          <img src="<?php echo base_url(); ?>assets/img/pantequipe/damien.png" alt="user img" />
        </div>
        <div class="flex flex-col  text-blue text-center w-5/6">
          <span class="ms-bold fs-26">Damien</span>
          <span class="ms-regualar fs-15">Développeur Full-Stack</span>
        </div>
      </div>
      <!-- End of User 1 -->
       <!-- User 1 -->
      <div class="worker">
        <div class="relative worker-img">
          <img src="<?php echo base_url(); ?>assets/img/pantequipe/romain.png" alt="user img" />
        </div>
        <div class="flex flex-col  text-blue text-center w-5/6">
          <span class="ms-bold fs-26">Romain</span>
          <span class="ms-regualar fs-15">Co-gérant</span>
          <span class="ms-regualar fs-15">Associé fondateur</span>
        </div>
      </div>
      <!-- End of User 1 -->
       <!-- User 1 -->
       <div class="worker">
        <div class="relative worker-img">
          <img src="<?php echo base_url(); ?>assets/img/pantequipe/elodie.png" alt="user img" />
        </div>
        <div class="flex flex-col  text-blue text-center w-5/6">
          <span class="ms-bold fs-26">Élodie</span>
          <span class="ms-regualar fs-15">Co-gérante</span>
          <span class="ms-regualar fs-15">Associée fondatrice</span>
        </div>
      </div>
      <!-- End of User 1 -->
      </div>
    </div>
</section>
<!-- End of Equipe -->

<!-- Info banner -->
<section class="fond-jaune flex justify-center items-center py-28">
  <div class="relative w-full md:w-1/3">
    <img src="<?php echo base_url(); ?>assets/img/pantequipe/guillemetgauche.svg" alt="quote1 icon" class="absolute -top-10 md:-left-20 left-0"/>
    <h2 class="text-3xl font-bold text-white text-center ms-bold fs-36">
      Rendre l'objet de communication plus Green !
    </h2>
    <img src="<?php echo base_url(); ?>assets/img/pantequipe/guillemetdroit.svg" alt="quote2 icon" class="absolute -bottom-10 md:-right-20 right-0"/>
  </div>
</section>
<!-- End of Info banner -->

<!-- Carousel -->
<section class="bg-white flex">
  <img src="<?php echo base_url(); ?>assets/img/pantequipe/photoslider1.svg" alt="cover img" class="w-1/2" />
  <img src="<?php echo base_url(); ?>assets/img/pantequipe/photoslider2.svg" alt="cover img" class="w-1/2" />
</section>
<!-- End of Carousel -->

<section class="pt-20 relative bg-white">
  <!-- Title -->
  <div class="flex-1 flex flex-col justify-center items-center text-2xl text-blue w-full">
    <span class="text-xl md:text-3xl ms-regular fs-34">Un projet ?</span>
    <div class="relative">
      <span class="font-bold md:text-4xl text-2xl ms-bold fs-34">Contactez-nous</span>
      <img
        src="<?php echo base_url().'assets/img/petal.svg'?>"
        alt="petal icon"
        class="absolute -right-5 -top-2"
      />
    </div>
  </div>
  <!-- End of Title -->

  <!-- Contact -->
  <div class="flex flex-col lg:flex-row justify-center items-center gap-20 pt-16 container px-2O mx-auto pantequipe-contact">
    <!-- Call -->
    <div class="flex flex-col items-center gap-7 text-blue w-1/2">
      <img src="<?php echo base_url(); ?>assets/img/pantequipe/phone.svg" alt="call icon" class="w-20 h-20"/>
      <div class="relative">
        <span class="text-2xl ms-bold fs-23">
            Appelez-nous
        </span>
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
      <p class="text-center ms-regular fs-16">
        Nous sommes à votre écoute du Lundi au Vendredi de 9h à 12h30 et de
        14h à 18h.
      </p>
      <a href="tel:+33255404142" class="bg-yellow text-white text-lg md:text-2xl font-bold rounded-full px-8 py-1  ms-semibold fs-18 phone-contact">
        02 55 40 41 42
      </a>
    </div>
    <!-- End of Call -->
    <!-- Mail -->
    <div class="flex flex-col items-center gap-7 text-blue w-1/2">
      <img src="<?php echo base_url(); ?>assets/img/pantequipe/mail.svg" alt="mail icon" class="w-20 h-20" />
      <div class="relative">
        <span class="text-2xl ms-bold fs-23">Ecrivez-nous</span>
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
      <p class="text-center ms-regular fs-16">
        Nous reviendrons vers vous le plus rapidement possible.
      </p>
      <a href ="mailto:contact@pantacom.fr?subject=Contact%20site%20Pantacom%20%3A" class="bg-yellow text-white text-lg md:text-2xl ms-semibold fs-18 rounded-full px-8 py-1" target="_blank">
        contact@pantacom.fr
      </a>
    </div>
    <!-- End of Mail -->
  </div>
  <!-- End of Contact -->
  <div  class="flex justify-center py-20">
    <img id="logo-roll" src="<?php echo base_url(); ?>assets/img/pantequipe/cercle.svg" alt="co img" class="h-56" />
  </div>
  <img class="imgbasgauche" src="<?php echo base_url(); ?>assets/img/pantequipe/imagebasgauche.svg" alt="co img" />
  <img class="imgbasdroite" src="<?php echo base_url(); ?>assets/img/pantequipe/imagebasdroite.svg" alt="co img" />
</section>