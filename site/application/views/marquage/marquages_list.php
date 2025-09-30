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
<!-- Wrapper -->
<div id="wrapper">
    <!-- Banner -->
    <section>
        <div class="relative">
            <img src="assets/img/cover3.png" alt="cover img" class="img-banner" />
            <h1 class="uppercase absolute top-1/2 left-1/2 text-white -translate-x-1/2 -translate-y-1/2 text-2xl md:text-6xl border-4 border-white rounded-full py-2 px-9 font-bold">
                Marquage
            </h1>
        </div>
    </section>
    <!-- End of Banner -->
    <section class="flex flex-col items-center mx-auto section-list-marquage">
        <!-- Search bar -->
        <div class="bg-white flex border-[#C8C8C8] border pl-5 pr-3 text-xs md:text-base search-bar-marquages">
            <div class="flex justify-between items-center">
                <input type="text" id="search-marquage" placeholder="" class="w-full focus:outline-none"/>
                <button class="btn btn-default btn-search"><i class="icon-search"></i></button>
            </div>
            <div id="marquage-results"></div>
        </div>
        
        <!-- End of Search bar -->
        <!-- Card list -->
        <?php $count = 0;?>
        <?php foreach($marquages as $marquage): ?>
            <?php if($marquage->id != 111 && $marquage->id != 112 && $marquage->id != 113):?>
                <?php if ($count % 10 === 0 && $count !== 0): ?>
                    <div class="py-10 flex justify-center lg:justify-between flex-wrap display-none" id="marquageCount<?php echo $count; ?>">
                <?php endif; ?>
                <?php if($count === 0):?>
                    <div class="py-10 flex justify-center lg:justify-between flex-wrap">
                <?php endif;?>
                <!-- Card -->
                    <?php
                        $content = $marquage->description_tile;
                        if (strlen($content) > 150) {
                            $content = substr($content, 0, 150);
                            $lastSpace = strrpos($content, ' ');
                            $content = substr($content, 0, $lastSpace) . ' ...';
                        }
                    ?>
                    <a href="<?php echo base_url()?>techniques-de-marquage/<?php echo $marquage->slug ?>" class="bg-white rounded-xl flex flex-row lg:flex-row gap-5 shadow-md mt-5 hover:scale-105 transition-transform tuile-marquage-list">
                        <img src="<?php echo $marquage->badge ?>" alt="cover img" class="img-tuile-marquage rounded-xl"/>
                        <div class="flex flex-col w-full div-text-tile">
                            <h3 class="ms-semibold fs-19 titre-tile-marquages"><?php echo $marquage->title ?></h3>
                            <div class="text-sm p-tile-marquages">
                                <?php echo $content ?>
                            </div>
                            <p class="ms-bold fs-13 voir-plus-tile" >Voir plus</p>
                        </div>
                    </a>
                    <?php if (($count + 1) % 10 === 0 || $count === count($marquages)): ?>
                        </div>
                    <?php endif; ?>
                <?php $count++; ?>
            <?php endif; ?>
        <?php endforeach; ?>
        <!-- End of Card list -->
    </section>
    <!-- More -->
    <div class="flex justify-center my-16">
        <div class="shadow-md hover:shadow-lg rounded-full border-2 border-yellow background-white group hover:scale-110 hover:bg-yellow w-14 h-14 transition-all cursor-pointer" id="add-more-marquage">
            <ion-icon name="add-outline" class="w-full h-full text-yellow group-hover:text-white transition-colors"></ion-icon>
        </div>
    </div>
    <!-- End of More -->
</div>
<!-- Wrapper End-->
<script
    type="module"
    src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"
></script>
<script
    nomodule
    src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"
></script>
<script>
    $(document).ready(function() {
        const MIN_SEARCH_LENGTH_FOR_COMMON_LETTERS_CHECK = 4;
        var marquages = <?php echo json_encode($marquages); ?>;
        var displayedMarquages = marquages;
        // Fonction pour afficher les suggestions de recherche
        function showMarquageResults(searchQuery) {
            var html = '<ul class="search-list-marquage">';
            for (var i = 0; i < displayedMarquages.length; i++) {
                var className = (i % 2 === 0) ? 'li-paire' : 'li-impaire';
                var highlightedTitle = highlightMatches(displayedMarquages[i].title, searchQuery);
                html += '<li class="li-list-marquage ' + className + '"><a href="<?php echo base_url(); ?>techniques-de-marquage/' + displayedMarquages[i].slug + '">' + highlightedTitle + '</a></li>';
            }
            html += '</ul>';
            $('#marquage-results').html(html);
        }

        function highlightMatches(text, searchQuery) {
            var words = searchQuery.split(/\s+/).filter(Boolean); // Split the query into individual words
            for (var i = 0; i < words.length; i++) {
                var word = words[i];
                var regex = new RegExp('(' + escapeRegExp(word) + ')', 'gi');
                text = text.replace(regex, "<strong>$1</strong>");
            }
            return text;
        }

        function escapeRegExp(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); // $& signifie le match complet
        }

        // Fonction pour filtrer les marquages en fonction de la recherche
        function filterMarquages(searchQuery) {
            // S'assurer que searchQuery est défini, sinon utiliser une chaîne vide
            searchQuery = searchQuery || '';
            if (searchQuery === "") {
                displayedMarquages = marquages;
            } else {
                var normalizedSearch = normalizeString(searchQuery);
                displayedMarquages = marquages.filter(function (marquage) {
                    var normalizedTitle = normalizeString(marquage.title);
                    var commonLettersCount = countCommonLetters(normalizedTitle, normalizedSearch);

                    if (searchQuery.length < MIN_SEARCH_LENGTH_FOR_COMMON_LETTERS_CHECK) {
                        return normalizedTitle.includes(normalizedSearch) || hasCommonLetters(normalizedTitle, normalizedSearch);
                    } else {
                        // Pour les saisies de 4 caractères ou plus, afficher les marquages qui incluent la saisie
                        // et ceux qui ont au moins autant de lettres en commun que la longueur de la saisie moins 3
                        var minCommonLetters = searchQuery.length - MIN_SEARCH_LENGTH_FOR_COMMON_LETTERS_CHECK + 1;
                        // Modification de la condition ici
                        return (normalizedTitle.includes(normalizedSearch) || ( commonLettersCount >= minCommonLetters));
                    }
                });

                displayedMarquages.sort(function (a, b) {
                    var normalizedA = normalizeString(a.title);
                    var normalizedB = normalizeString(b.title);
                    var scoreA = calculateMatchScore(normalizedA, normalizedSearch);
                    var scoreB = calculateMatchScore(normalizedB, normalizedSearch);
                    var consecutiveScoreA = calculateConsecutiveMatchScore(normalizedA, normalizedSearch);
                    var consecutiveScoreB = calculateConsecutiveMatchScore(normalizedB, normalizedSearch);

                    if (consecutiveScoreB !== consecutiveScoreA) {
                        return consecutiveScoreB - consecutiveScoreA;
                    }

                    if (scoreB !== scoreA) {
                        return scoreB - scoreA;
                    }

                    return a.title.localeCompare(b.title);
                });
            }
            showMarquageResults(searchQuery);
        }


        function countCommonLetters(str1, str2) {
            var letters1 = str1.split("");
            var letters2 = str2.split("");
            var count = 0;
            var letterSet = new Set();

            for (var i = 0; i < letters1.length; i++) {
                letterSet.add(letters1[i]);
            }

            for (var j = 0; j < letters2.length; j++) {
                if (letterSet.has(letters2[j])) {
                    count++;
                }
            }

            return count;
        }
        // Fonction pour vérifier si deux chaînes ont des lettres en commun
        function hasCommonLetters(str1, str2) {
            var letters1 = str1.split("");
            var letters2 = str2.split("");
            for (var i = 0; i < letters1.length; i++) {
                if (letters2.includes(letters1[i])) {
                    return true;
                }
            }
            return false;
        }
        // Fonction pour calculer le score de correspondance entre le titre du marquage et la saisie de la barre de recherche
        function calculateMatchScore(title, searchQuery) {
            var normalizedQuery = normalizeString(searchQuery);
            var queryLetters = normalizedQuery.split('');
            var score = 0;

            // Vérifier le nombre de lettres en commun avec la saisie de la barre de recherche
            for (var i = 0; i < queryLetters.length; i++) {
                if (title.includes(queryLetters[i])) {
                    score++;
                }
            }

            return score;
        }


        function calculateConsecutiveMatchScore(title, searchQuery) {
            var searchLetters = normalizeString(searchQuery).split('');
            var titleLetters = normalizeString(title).split('');
            var score = 0;

            for (var i = 0; i < searchLetters.length; i++) {
                for (var j = 0; j < titleLetters.length; j++) {
                    var currentScore = 0;
                    var k = 0; // Index pour vérifier les lettres consécutives dans le titre

                    while (i + k < searchLetters.length && j + k < titleLetters.length) {
                        var letter = searchLetters[i + k];
                        var titleLetter = titleLetters[j + k];

                        if (letter === titleLetter) {
                            currentScore++;
                            k++;
                        } else {
                            break;
                        }
                    }

                    if (currentScore > score) {
                        score = currentScore;
                    }
                }
            }

            return score;
        }


        // Normaliser une chaîne de caractères en enlevant les accents et en mettant en minuscule
        function normalizeString(str) {
            return str.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
        }

        // Événement lors de la saisie de l'utilisateur dans l'input
        $('#search-marquage').on('input', function () {
            var searchQuery = $(this).val();
            filterMarquages(searchQuery);
            console.log(searchQuery);
        });

        // Événement lors du clic sur une suggestion de recherche
        $(document).on('click', '#marquage-results li', function () {
            var selectedMarquage = $(this).text();
            $('#search-marquage').val(selectedMarquage);
            $('#marquage-results').html('');
        });

        // Événement lors du clic dans la barre de recherche
        $('#search-marquage').on('click', function () {
            var searchQuery = $(this).val();
            filterMarquages(searchQuery);
        });

        var currentIndex = -1;
        $('#search-marquage').on('keydown', function(event) {
            var $results = $('#marquage-results li');
            // Si le premier élément de la liste n'est pas visible ou qu'il n'y a pas de résultats, retournez immédiatement.
            if (!$results.first().is(':visible') || $results.length === 0) {
                return;
            }
            if (event.keyCode === 40 || event.keyCode === 38) { // Flèches bas ou haut
                // Supprimez d'abord la classe 'active' de tous les éléments
                $results.removeClass('active');
                // Mise à jour de currentIndex basée sur la touche appuyée
                if (event.keyCode === 40) { // Flèche bas
                    if (currentIndex < 5) { // Assurez-vous que l'index ne dépasse pas 5
                        currentIndex++;
                    }
                } else if (event.keyCode === 38) { // Flèche haut
                    if (currentIndex > 0) { // Assurez-vous que l'index ne descend pas en dessous de 0
                        currentIndex--;
                    }
                }
                // Ajout de la classe 'active' à l'élément actuel
                $($results[currentIndex]).addClass('active');
                event.preventDefault();
            } else if (event.keyCode === 13 && currentIndex !== -1) { // Touche Entrée
                window.location.href = $($results[currentIndex]).find('a').attr('href');
            }
        });

        $('#marquage-results').on('mouseover', 'li', function() {
            if (currentIndex !== -1) {
                $('#marquage-results li').eq(currentIndex).removeClass('active');
            }
            currentIndex = $(this).index();
            $(this).addClass('active');
        });

        $(document).on('click', function(event) {
            if (!$(event.target).closest('#marquage-results').length && !$(event.target).is('#search-marquage')) {
                currentIndex = -1;
                $('#marquage-results li').removeClass('active');
            }
        });

        $(document).on('click', function(event) {
            if (!$(event.target).closest('.search-bar-marquages').length) {
                $('#marquage-results').children().hide();
            }
        });
        $(window).on('resize', function() {
            var width = $(window).width();
            var $inputField = $('#search-marquage'); // Assurez-vous de remplacer 'myInput' par l'ID de votre champ de saisie

            if (width < 768) { // 768px est un seuil courant pour les appareils mobiles
                $inputField.attr('placeholder', 'Rechercher...');
            } else {
                $inputField.attr('placeholder', 'Rechercher une technique de marquage...');
            }
        }).trigger('resize'); // Déclenche l'événement resize au chargement de la page
    });
</script>