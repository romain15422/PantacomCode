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
          green2: "#3AA110",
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
<section id="first-section-rse">
  <div class="relative">
    <img src="assets/img/rse/banniere.jpg" alt="cover img" class="w-full h-auto banniere-rse"/>
    <div class="absolute top-0 left-0 w-full h-full bg-black opacity-40"></div>
    <h1 class="h1-rse uppercase absolute top-1/2 left-1/2 text-white -translate-x-1/2 -translate-y-1/2 text-2xl lg:text-5xl border-4 border-white rounded-full py-2 px-9 ms-bold fs-51">
      Notre démarche rse
    </h1>
  </div>
</section>
<!-- End of Banner -->

<!-- What is this -->
<section class="flex flex-col items-center p-10 md:p-20 container mx-auto rse">
  <!-- Title -->
  <div class="flex-1 flex flex-col justify-center items-center text-2xl text-green2 w-full">
    <span class="ms-regular fs-34 md:text-3xl">Démarche RSE</span>
    <div class="relative">
      <span class="ms-bold fs-34 md:text-4xl text-2xl">
        Tout le monde en parle mais c'est quoi
      </span>
      <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
    </div>
  </div>
  <!-- End of Title -->
  <!-- Content -->
  <p class="text-center pt-14 text-lg leading-6 w-4/6 ms-regular fs-17">
    La <b>Responsabilité Sociétale des Entreprises (RSE)</b> consiste à
    intégrer les enjeux sociaux et environnementaux à ses activités
    commerciales et à ses relations avec ses parties prenantes. La démarche
    passe par la recherche simultanée et à long terme d'objectifs liés aux
    trois piliers du développement durable :
  </p>
  <!-- End of Content -->

  <div class="flex flex-col">
    <!-- Li 1 -->
    <div class="flex flex-col lg:flex-row items-center gap-10 py-10">
      <img src="assets/img/rse/feuille.svg" alt="leaf svg" class="w-32" />
      <div class="flex flex-col">
        <span class="ms-bold fs-20 text-green2">
          Objectifs Environnementaux
        </span>
        <ul class="ms-regular fs-17">
          <li>
            - Intégrer l'environnement dans la conception des produits et
            des bâtiments.
          </li>
          <li>- Maîtriser ses impacts sur le milieu ambiant.</li>
          <li>- Gérer les déchets...</li>
        </ul>
      </div>
    </div>
    <!-- End of Li 1 -->
    <!-- Li 2 -->
    <div class="flex flex-col lg:flex-row items-center gap-10 py-10">
      <img src="assets/img/rse/social.svg" alt="leaf svg" class="w-32" />
      <div class="flex flex-col">
        <span class="ms-bold fs-20 text-green2">
          Objectifs Sociaux et Sociétaux
        </span>
        <ul class="ms-regular fs-17">
          <li>
            - Développer les compétences des salariés, encourager la
            diversité (parité hommes/femmes, handicap...)
          </li>
          <li>
            - S'assurer que ses fournisseurs respectent des critères
            éthiques.
          </li>
          <li>- Contribuer par ses actions à l'intérêt général.</li>
        </ul>
      </div>
    </div>
    <!-- End of Li 2 -->
    <!-- Li 3 -->
    <div class="flex flex-col lg:flex-row items-center gap-10 py-10">
      <img src="assets/img/rse/stats.svg" alt="leaf svg" class="w-32"/>
      <div class="flex flex-col">
        <span class="ms-bold fs-20 text-green2">
          Objectifs Economiques
        </span>
        <ul class="ms-regular fs-17">
          <li>
            - Assurer la performance opérationnelle et financières à long
            terme de l'entreprise.
          </li>
          <li>
            - Contribuer au développement économique des zones
            d'implantation.
          </li>
          <li>
            - Utiliser le développement durable comme levier d'innovation,
            de création de valeur et de richesse...
          </li>
        </ul>
      </div>
    </div>
    <!-- End of Li 3 -->
  </div>
</section>
<!-- End of What is this -->

<!-- Cover -->
<section class="relative banner-middle-rse">
  <div class="texte-banner-middle fs-28 ms-medium text-white mt-12">
    Pantacom a mis en place
  </div>
  <div class="actions-rse">
    <div class="action-rse">
      <div>
        <img src="assets/img/rse/greenworld.svg" alt="image web vert"/>
      </div>
      <div class="fs-23 ms-medium text-white text-center mt-4 relative">
        Site Web éco-conçu
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-0 -top-2"/>
      </div>
    </div>
    <div class="action-rse">
      <div>
        <img src="assets/img/rse/recyclage.svg" alt="image recyclage"/>
      </div>
      <div class="fs-23 ms-medium text-white text-center mt-4 relative">
        Gestion des déchets
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <div class="action-rse">
      <div>
        <img src="assets/img/rse/ampoule.svg" alt="image ampoule"/>
      </div>
      <div class="fs-23 ms-medium text-white text-center mt-4 relative">
        Technologie Verte
        <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
  </div>
</section>
<!-- End of Cover -->

<!-- Content 1 -->
<section class="bg-white  flex flex-col gap-12 relative rse">
  <div class="section-environnement bg-white  flex flex-col gap-12">
    <img src="assets/img/rse/feuille.svg" alt="leaf svg" class="logo-politique-environnemental" />  
    <h2 class="text-green2 h2-rse-pol fs-25 ms-bold">
      Politique Environnementale
      <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
    </h2>
      
    <!-- Bloc 1 -->
    <p class="w-full ms-regular fs-17">
      A travers cette charte, la société pantacom, spécialiste dans le revente
      d'objets publicitaires s'engage par <b>ses activités, ses actions et son
      personnel</b> à contribuer au développement durable et à l'amélioration
      continue de sa performance environnementale. Dans le cadre de sa <b>charte
      RSE</b>, pantacom s'engage à :
    </p>
    <!-- Bloc 2 -->
    <div class="flex flex-col 2xl:flex-row gap-5 relative text-mid-env">
      <ul class="flex-1 flex flex-col gap-3">
        <li class="ms-regular fs-16">
          • <b>Limiter les consommables</b> (papier, cartouches d'encre et toner,
          etc) à leur strict minimum. Mise en place par défaut d'une
          impression automatique en recto-verso, choix préférentiel des
          documents dématérialisés aux impression papier
        </li>
        <li class="ms-regular fs-16">
          • <b>Gérer et recycler au maximum</b> les déchets de l'entreprise en
          réutilisant le recto des feuilles en brouillon ou en offrant une
          seconde vie au matériel obsolète de l'entreprise.
        </li>
        <li class="ms-regular fs-16">
          • Mettre en place le <b>tri des déchets</b> dans nos bureaux et celui des
          voisins.
        </li>
        <li class="ms-regular fs-16">
          • <b>Réduire les dépenses énergétiques</b> en adoptant une attitude
          responsable de régulation des températures (automatique ou
          manuelle), veiller à l'extinction de l'éclairage en dehors des
          heures de présence.
        </li>
        <li class="ms-regular fs-16">
          • Intégrer la <b>dimension écologique</b> dans tout investissement ou
          renouvellement de matériel en favorisant la qualité ainsi que la
          durabilité et en choisissant des partenaires et fournisseurs engagés
          pour l'environnement.
        </li>
        <li class="ms-regular fs-16">
          • <b>Réduire les rejets de CO²:</b> réduire les déplacements grâce à une
          meilleure organiseation : horaire sur-mesure pour éviter les
          embouteillages et utilisation de vélos pour deux associées.
        </li>
        <li class="ms-regular fs-16">- Mise en place de <b>télétravail</b>.</li>
        <li class="ms-regular fs-16">
          • Favoriser les <b>fournisseurs locaux</b> afin de diminuer l'impact
          environnemental lié aux transports : sept partenaires en fabrication
          dans les Pays de la Loire et dix-sept partenaires en fabrication
          française.
        </li>
      </ul>
    </div>
    <!-- Bloc 3 -->
    <p class="w-full  ms-regular fs-16">
      La création de notre site pantacom.fr en <b>éco-conception</b>. Cette technique
      de réalisation, permet de réduire l'impact écologique tout au long de la
      vie de notre site. Cette approche vise à trouver le meilleur équilibre
      entre la fonction du site et les différentes exigences du développement
      durable. Nous avons fait le choix de ne pas mettre en ligne tous nos
      produits (+ de 25 000 références) pour alléger le site internet et dnc
      minimiser <b>notre impact environnemental</b>.
      <br /><br />
      Cette démarche nous a aussi amener à revoir la qualité des photos sur le
      site afin de vous proposer des visuels d'une qualité que nous
      considérons raisonnable afin de limiter au maximum notre <b>empreinte
      écologique</b>. Cela peut être de petits gestes invisibles pour vous, on
      peut citer encore comme exemple l'utilisation d'une police standard ou
      la compression automatique de toutes nos images afin de limiter le temps
      de téléchargement par exemple. Mis bout à bout, ces changements de
      méthodes réduisent grandement notre impact écologique et le vôtre par la
      même occasion !
    </p>
  </div>
  <img class="img-balance" src="assets/img/rse/balance.png" alt="image équilibre environnemental"/>
</section>
<!-- End of Content 1 -->

<!-- Cover -->
<section class="relative banner2-middle-rse">
  <div class="ms-semibold fs-25 text-white text-center w-3/6 m-auto relative pt-28 pb-28">
    <img class="guillemetgauche" src="assets/img/rse/guillemetgauche.svg" alt="ouverture des guillemets">
    Il n'était pas envisageable pour l'équipe Pantacom de vous proposer des produits au plus proche de votre démarche RSE sans vous les proposer sur un site en accord avec nos valeurs !
    <img class="guillemetdroit" src="assets/img/rse/guillemetdroit.svg" alt="fermeture des guillemets">
  </div>
</section>
<!-- End of Cover -->

<!-- Content 2 -->
<section class="bg-white w-full py-20 px-10 md:px-20 lg:px-32 2xl:px-0 flex flex-col relative rse">
  <div class="div-top-sociale">
    <img src="assets/img/rse/social.svg" alt="leaf svg" class="logo-politique-sociale" />
    <h2 class="ms-bold fs-25 text-green2 h2-rse-soc">
      Politique Sociale et Sociétale
      <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
    </h2>
    <!-- Bloc 1 -->
    <p class="w-full ms-regular fs-17">
      Afin de développer et de promouvoir la diversité, la société est engagée dans le développement d’une culture de promotion de l’égalité des chances, de respect de l’autre et de ses différences. Cet engagement s’applique dans toutes les étapes de la gestion des ressources humaines telles que l’embauche, la formation, l’avancement ou encore la promotion professionnelle des collaborateurs, etc.
    </p>
  </div>
  <!-- Bloc 2 -->
  <div class="flex flex-col 2xl:flex-row gap-20">
    <img class="w-full h-[523px] lg:w-[906px] img-rse-hands" src="assets/img/rse/groupe.png" alt="image d'esprit de groupe"/>
    <ul class="list-rse-right flex-col gap-3">
      <li class="ms-regular fs-16 mb-3">
        • Inciter ses collaborateurs (fournisseurs et sous-traitants) à participer activement à <b>l’innovation responsable:</b> proposition régulière de nouveauté éco-responsable, …
      </li>
      <li class="ms-regular fs-16 mb-3">
        • Garantir un environnement de travail stimulant, dans le <b>respect des règles et normes de travail.</b>
      </li>
      <li class="ms-regular fs-16 mb-3">
        • <b>Promouvoir la diversité</b> et lutter contre toutes les formes de discrimination à l’embauche, à la rémunération et à l’évolution professionnelle et faciliter l’entrée dans la vie professionnelle des jeunes diplômés via l’alternance : arrivée de Louka pour un BAC +3 Responsable de Projet Marketing et Communication en septembre 2020.
      </li>
      <li class="ms-regular fs-16 mb-3">
        • Encourager les initiatives favorisant la convivialité au sein de l’entreprise.
      </li>
      <li class="ms-regular fs-16 mb-3">
        • Encourager l’engagement des collaborateurs vis-à-vis de la société.
      </li>
      <li class="ms-regular fs-16 mb-3">
        • Respecter le <b>droit du travail</b>.
      </li>
      <li class="ms-regular fs-16 mb-3">
        • S’assurer que ses fournisseurs respectent certains <b>critères éthiques:</b> respect des droits de l’homme, pas de travail dissimulé ni de travail d’enfants …
      </li>
      <li class="ms-regular fs-16 mb-3">
        • Mise en place d’un <b>partenariat avec l’ESATCO</b> de Rezé (44) pour le conditionnement et manutention : préparation de Welcome Pack.
      </li>
    </ul>
  </div>

  <!-- Bloc 3 -->
  <div class="div-top-eco">
    <img src="assets/img/rse/stats.svg" alt="leaf svg" class="logo-politique-sociale"/>
    <h2 class="text-green2 ms-bold fs-25 h2-rse-eco">
      La Responsabilité Economique
      <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
    </h2>
    <p class="w-full ms-regular fs-17 mb-5">
      Nos engagements sur la responsabilité économique de pantacom ne
      pourraient pas être tenus sans la participation active de nos
      fournisseurs ainsi que de nos collaborateurs. Il est import pour
      l'équipe de pantacom de faire respecter et promouvoir ses principes
      éthiques :
    </p>
  <div class="w-full flex gap-10 last-rse">
    <ul class="flex flex-col gap-5 w-1/2 ms-regular fs-16 last-rse">
      <li>
        <b>Optimiser la satisfaction de ses clients</b> en restant à l'écoute de
        leurs attentes et remarques dans un souci d'amélioration continue.
      </li>
      <li>Assurer la <b>qualité de service</b>.</li>
      <li>
      <b>Soutenir les fournisseurs locaux et nationaux:</b> Sept partenaires en
        fabrication dans les Pays de la Loire et dix-sept partenaires en
        fabrication française.
      </li>
      <li>Proposer des produits à <b>faible impact écologique</b>.</li>
      <li>Régler les factures dans les <b>délais impartis</b>.</li>
    </ul>
    <img class="img-fournitures" src="assets/img/rse/fournitures.png" alt="image de fournitures">
  </div>
  <p class="pt-10 text-center w-full  ms-regular fs-16">
    Comptant sur l'application au quotidien de ces "bonnes habitudes"
    <b>Pantacom</b> apporte ainsi sa contribution à la cause écologique et souhaite
    que ces gestes de quelques-uns, aujourd'hui réfléchis, deviennent demain
    les réflexes de tous.
  </p>
</div>
  <div class="pt-56 w-full flex justify-center">
    <img id="logo-roll" src="assets/img/rse/logovert.svg" alt="co green svg" class="w-56" />
  </div>
  <img class="imgbasgauche" src="<?php echo base_url(); ?>assets/img/rse/coingauche.svg" alt="co img" />
  <img class="imgbasdroite" src="<?php echo base_url(); ?>assets/img/rse/coindroit.svg" alt="co img" />
</section>
<!-- End of Content 2 -->