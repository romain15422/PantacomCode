function string_to_slug (str) {
    str = str.replace(/^\s+|\s+$/g, ''); // trim
    str = str.toLowerCase();

    // remove accents, swap ñ for n, etc
    var from = "àáäâèéëêìíïîòóöôùúüûñç·/_,:;";
    var to   = "aaaaeeeeiiiioooouuuunc------";
    for (var i=0, l=from.length ; i<l ; i++) {
        str = str.replace(new RegExp(from.charAt(i), 'g'), to.charAt(i));
    }

    str = str.replace(/[^a-z0-9' -]/g, '') // remove invalid chars
        .replace(/\s+/g, '-') // collapse whitespace and replace by -
        .replace(/-+/g, '-') // collapse dashes
        .replace(/\'/g, '-');
    return str;
}
function loadColorPastilTooltip() {

  $('.qtip').remove();

  $('.color-pastil').each(function() {
		$(this).qtip({
			content: {
				text: $(this).next('.tooltiptext')
			},
			style: {
        classes: 'qtip-light qtip-shadow'
	    }
		});
	});
}
//AJAX search
// $(document).on("input focus", "#input_search_pantacom, #input_search_pantacom_mobile", function () {
//
// 	var search_type = $('.search_type_input').val();
// 	var input_value = $(this).val();
// 	if (input_value.length < 2) {
// 		$('.search-results-ajax').hide();
// 		return false;
// 	}
// 	var data = {
// 		"search_type": search_type,
// 		"input_value": input_value,
// 		"lang_base_url": lang_base_url
// 	};
// 	data[csfr_token_name] = $.cookie(csfr_cookie_name);
// 	$.ajax({
// 		type: "POST",
//    url: base_url + "ajax_controller/ajax_search",
//
// 		data: data,
// 		success: function (response) {
// 			var obj = JSON.parse(response);
// 			if (obj.result == 1) {
// 				$(".search-results-ajax").html(obj.response);
// 				$('.search-results-ajax').show();
// 			}
// 			//search text
// 			$('.search-results-ajax ul li a').wrapInTag({
// 				words: [input_value]
// 			});
// 		}
// 	});
// });


var product_refs = null;
$(document).ready(function () {
  $.ajax({
    type: "GET",
    url: base_url + "ajax_controller/internal_ref",
    success: function (response) {
      product_refs = JSON.parse(response)
    }
  })
});


// Manage Cookie
if(!Cookies.get('userId')) {
  Cookies.set('userId', Math.random().toString(36).substr(2, 9));
}
Cookies.set('width', window.screen.width);


function log_event(event_name, event_param, event_param_secondary){
  var data = {
    'userId': Cookies.get('userId'),
    'event_name': event_name,
    'event_param': event_param,
    'event_param_secondary': event_param_secondary
  }
  data[csfr_token_name] = $.cookie(csfr_cookie_name);
  $.ajax({
      type: "POST",
      url: base_url + "ajax_controller/log_event",
      data: data,
      success: function (response) {
        console.log(response)
      }
  })
}


xhrPool = [];
var timeOut = null;
var last_search = '';

$('.search-bar-404 .input-search, .top-search-bar .input-search').on('input', function() {
  var value = $(this).val();
  $('.search-bar-404 .input-search, .top-search-bar .input-search').not(this).val(value);
});

$(document).on("input focus past click", "#input_search_pantacom, #input_search_pantacom2, #input_search_pantacom_mobile", function (event) {

  if($(window).width() < 768) {
    return false;
  }

  $('.search-results-ajax').show()
	var input_value = $(this).val();

  $('.js-input-search').val(input_value);

  $.each(xhrPool, function(idx, jqXHR) {jqXHR.abort()})

  var jqXHR = ajaxSearch()
  xhrPool.push(jqXHR)

  if(timeOut) {
    clearTimeout(timeOut)
  }
  timeOut = setTimeout(function() {
    if (typeof amplitude !== 'undefined') {
      var search = $('.js-input-search').val()
      var nbrResults = $('#response_search_results .product-item').length
      if(search) {
        if(Cookiebot.consent.statistics) {
          amplitude.getInstance().logEvent('Recherche effectuée', {'Mots recherchés': search, 'Nombre de résultats': nbrResults});
        }
      }
    }

    // Log Search
    var search = $('.js-input-search').val()
    if(last_search != search) {
      log_event('Recherche', search, '');
      last_search = search;
    }
  }, 5000);

});

function attachCloseSearch() {
  $(document).on('click', function (e) {
  	if (!$(e.target).hasClass('input-search') && $(e.target).closest(".search-results-ajax").length === 0) {
  		$(".search-results-ajax").hide();
      $(".search-results-ajax").empty();
  	}
  });
}


function ajaxSearch(category) {

  $('.search-results-ajax').show()
  $('.search-baseline-ajax-loader').show()
  var data = $('#form-product-filters-ajax').serialize()

  if(!category && $(".search-current-category").data('value')) {
    category = $(".search-current-category").data('value')
  }

  if(data  === "") {
    data = 'search=' + $('#input_search_pantacom').val()
  }

  var url = category
    ? base_url + "home_controller/category_ajax?slug=" + category + "&" + data
    : base_url + "home_controller/products_ajax?" + data


  var xhr = $.ajax({
		type: "GET",
    url: url,
		success: function (response) {
      $('.search-baseline-ajax-loader').hide()
			$(".search-results-ajax").html(response)
			$('.search-results-ajax').show()

      $('.search-results-ajax-close').click(function(){
        $(".search-results-ajax").hide();
      })
      attachAppJs()
    }
  });

  return xhr;
}

function searchInCategory(category_url) {
  var data = $('#form-product-filters-ajax').serialize()
	window.location.href = category_url + '/?' + data
}

function ajaxSearchFromString(urlString) {
  $('.search-results-ajax').show()
  var xhr = $.ajax({
		type: "GET",
    url: urlString,
		success: function (response) {
			$(".search-results-ajax").html(response)
			$('.search-results-ajax').show()
      attachAppJs()
    }
  });
  return xhr;
}


function ajaxSearchScroll(category) {
  // $('.search-results-ajax').show()
  var data = $('#form-product-filters-ajax').serialize()

  var url = category
    ? base_url + "home_controller/category_ajax?slug=" + category + "&" + data
    : base_url + "home_controller/products_ajax?" + data

  var xhr = $.ajax({
		type: "GET",
    url: url,
		success: function (response) {
			$(".search-results-ajax").html(response)
			$('.search-results-ajax').show()
      $('.sparklines').sparkline('html', { enableTagOptions: true });

      $('.search-results-ajax-close').click(function(){
        $(".search-results-ajax").hide();
      })
      attachAppJs()
    }
  });
  return xhr;
}


function attachAppJs() {
  $('.sparklines').sparkline('html', { enableTagOptions: true });
  loadRangeSlider()
  loadFilterItems()
  loadColorPastilTooltip()
  loadSearchToggle()
  quickbuy()
  attachTouchSpin()
  attachPopdalClose()
  attachQtip()
  attachSearchScroll()
  attachSearchScrollTablette()
  hideEmptyCustom()
  attachCloseSearch()

  // Reset filter
  $('.filter-reset').click(function(){
    $(this).closest('.filter-list-container').find('input[checkbox]').prop("checked", false );
  })

  // $('.sparklines').sparkline('html', { enableTagOptions: true });
}

$('.filter-reset').click(function(){
  $(this).closest('.filter-item').find('.filter-list-container input[type=checkbox]').prop('checked', false);
});

var SearchToggle = 'tile';

function loadSearchToggle() {
  $('.products-ajax-header-toggle-button').click(function(){
    SearchToggle = $(this).data('target');
    formatSearchResult()
  })
}

function hideEmptyCustom() {
  $('.filter-list-container ul').each(function(){
    if($(this).find('li').length == 0) {
      $(this).closest('.filter-item').hide()
    }
  })
}

function formatSearchResult() {
  $('.products-ajax-layout').removeClass('js-layout-line js-layout-tile').addClass('js-layout-'+SearchToggle)
  $('.js-search-query .product-item').removeClass('product-item-large')
  $('.js-search-query .description-large').addClass('display-none')
  $('.js-search-query .product-info-quantity').addClass('display-none')
  $('.js-search-query .separator-product-item').addClass('display-none')
  $('.products-ajax-layout .col-product').removeClass('col-12-product')
  $('.products-ajax-layout .col-product').removeClass('col-6 col-sm-6 col-md-4 col-lg-3 col-12')
  if(SearchToggle == 'tile') {
    $('.products-ajax-layout .col-product').addClass('col-6 col-sm-6 col-md-4 col-lg-3')
  } else {
    $('.products-ajax-layout .col-product').addClass('col-12-product')
    $('.js-search-query .product-item').addClass('product-item-large')
    $('.js-search-query .description-large').removeClass('display-none')
    $('.js-search-query .product-info-quantity').removeClass('display-none')
  }
}


function attachSearchScroll() {

  var searchPending = false;
  var offset = 0;
  var query = $('.js-search-query').data('query')
  var lastCount = 0;
  var newlastcount = -1

  query = query.replace('products_ajax', 'products_ajax_scroll')
               .replace('category_ajax', 'category_ajax_scroll')

  $('#response_search_results').off("scroll");
  $('#response_search_results').on("scroll", function() {

    var scroll = $('#response_search_results > .container').position().top + $('#response_search_results > .container').height() - $('#response_search_results').height();
    if(scroll < 300 && !searchPending && (newlastcount != lastCount)) {

      $('.search-results-ajax .search-ajax-loader-container').show()
      searchPending = true;
      offset = offset + 1;

      $.ajax({
    		type: "GET",
        url: query+'&offset='+offset,
    		success: function (response) {
    			$(".products-ajax-layout .row-product").append(response)
          searchPending = false;

          newlastcount = lastCount
          lastCount = $('#response_search_results .product-item').length

          $('.search-results-ajax .search-ajax-loader-container').hide()
          quickbuy()
          attachTouchSpin()
          attachPopdalClose()
          attachQtip()
          loadColorPastilTooltip()
          formatSearchResult()
          $('.sparklines').sparkline('html', { enableTagOptions: true });
        }
      });

    }

  });
}
function attachSearchScrollTablette() {

  var searchPending = false;
  var offset = 0;
  var query = $('.js-search-query').data('query')
  var lastCount = 0;
  var newlastcount = -1

  query = query.replace('products_ajax', 'products_ajax_scroll')
               .replace('category_ajax', 'category_ajax_scroll')

  $('#response_search_results_tablette').off("scroll");
  $('#response_search_results_tablette').on("scroll", function() {

    var scroll = $('#response_search_results_tablette > .container').position().top + $('#response_search_results_tablette > .container').height() - $('#response_search_results_tablette').height();
    if(scroll < 300 && !searchPending && (newlastcount != lastCount)) {

      $('.search-results-ajax .search-ajax-loader-container').show()
      searchPending = true;
      offset = offset + 1;

      $.ajax({
    		type: "GET",
        url: query+'&offset='+offset,
    		success: function (response) {
    			$(".products-ajax-layout .row-product").append(response)
          searchPending = false;

          newlastcount = lastCount
          lastCount = $('#response_search_results_tablette .product-item').length

          $('.search-results-ajax .search-ajax-loader-container').hide()
          quickbuy()
          attachTouchSpin()
          attachPopdalClose()
          attachQtip()
          loadColorPastilTooltip()
          formatSearchResult()
          $('.sparklines').sparkline('html', { enableTagOptions: true });
        }
      });

    }

  });
}


function showSeenSmall() {
  $('.seen-small').show()
  $('.seen-big').hide()
}

function showSeenBig() {
  $('.seen-small').hide()
  $('.seen-big').show()
}

function refreshSeenBar() {
  $.ajax({
      type: "GET",
      url: base_url + "ajax_controller/seen_bar",
      data: {'products' : $.cookie('seen')},
      success: function (response) {
        $(".seen-container").css('display', 'flex')
        $(".seen-container").html(response)
        quickbuy()
        attachTouchSpin()
        attachPopdalClose()
        attachQtip()

        $('.seen-minus').click(function(){
          $('.seen').removeClass('is-small')
        })

        var seenCookie = $.cookie('seen');
        seenCookie = seenCookie.split('-');
        if(seenCookie.length > 4) {
          $('.seen-list').addClass('owl-carousel')
          $('.seen-list').owlCarousel({
            items: 5,
            lazyLoad : true,
            nav: false,
            dots: false,
            loop: true,
            autoWidth: true,
            navText: ["<i class='icon-arrow-slider-left random-arrow-prev' aria-hidden='true'></i>", "<i class='icon-arrow-slider-right random-arrow-next' aria-hidden='true'></i>"],
          });
        }

      }
  });
}

$(document).ready(function () {

  let firstClickNavMobileServices = true;
  $('#nav-mobile-nos-services').on('click', function(e){
    if (firstClickNavMobileServices) {
      e.preventDefault();
      $('#nav-mobile-dropdown-menu').slideDown();
      $('#nav-mobile-dropdown-menu').addClass('open');
      firstClickNavMobileServices = false;
    } else {
      firstClickNavMobileServices = true;
    }
  });
  $(document).on('click', function(e){
    if (!$(e.target).closest('#nav-mobile-nos-services, #nav-mobile-dropdown-menu').length) {
      $('#nav-mobile-dropdown-menu').slideUp(0);
      $('#nav-mobile-dropdown-menu').removeClass('open');
      firstClickNavMobileServices = true;
    }
  });


  let firstClickNavTabletteServices = true;

  $('#nav-nos-services').on('click', function(e){
    if(window.matchMedia('(hover: none)').matches){
      if (firstClickNavTabletteServices) {
        e.preventDefault();
        $('#nav-dropdown-menu').slideDown();
        $('#nav-dropdown-menu').addClass('open');
        firstClickNavTabletteServices = false;
      } else {
        firstClickNavTabletteServices = true;
      }
    }
  });
  $(document).on('click', function(e){
    if(window.matchMedia('(hover: none)').matches){
      if (!$(e.target).closest('#nav-nos-services, #nav-dropdown-menu').length) {
        $('#nav-dropdown-menu').slideUp(0);
        $('#nav-dropdown-menu').removeClass('open');
        firstClickNavTabletteServices = true;
      }
    }
  });



	$('.sparklines').sparkline('html', { enableTagOptions: true });

	new Readmore('.read-more', {
	  speed: 75,
		collapsedHeight: 110,
		moreLink: '<a class="read-more-trigger" href="#">Lire la suite</a>',
	  lessLink: '<a class="read-more-trigger" href="#">Replier</a>'
	});

   // new Mmenu( "#my-menu", {}, {});

  //** seen bar
  if($.cookie('seen')) {
    refreshSeenBar()
  }

  $('.close-mega-nav-container').click(function(){
    $('.mega-nav-container').hide();
    $('.panel-meganav').addClass('background-img-panel');
    $('.mega-nav-panel-category').css('display', 'none');
  })

  // Log page view in Elasticsearch
  log_event('Page', window.location.href, document.referrer);

  /**
  * Mega Panel
  */
  $('.mega-nav-menu-item').hover(function(){
    $('.mega-nav-panel-category').hide();
    $('.mega-nav-panel-category-' + $(this).data('category-id')).show();
  })

  $('.dropdown-toggle-menu').mouseenter(function(){
    $('.mega-nav-container').stop(true, true).fadeIn(200);
  })

  $('.mega-nav-container').mouseleave(function(){
    $('.mega-nav-container').stop(true, true).fadeOut(200);
    $('.panel-meganav').addClass('background-img-panel');
    $('.mega-nav-panel-category').css('display', 'none');
    $('.mega-nav-menu-item').removeClass('active');
  })

  $('.dropdown-toggle-menu').click(function() {
    $('.mega-nav-container').stop(true, true).fadeToggle(200);
    $('.panel-meganav').addClass('background-img-panel');
    $('.mega-nav-panel-category').css('display', 'none');
    $('.mega-nav-menu-item').removeClass('active');
  });

  $('.mega-nav-panel-title, .mega-nav-panel-item a, .mega-nav-menu-item').hover(function(){
    $('.mega-nav-container .col-sm-9').css('background-image', '');
    $('.mega-nav-container').css('background-image', 'url(' + $(this).data('image') + ')');
  })

  $('.mega-nav-panel-title, .mega-nav-panel-item a, .mega-nav-menu-item').click(function(){
    $('.mega-nav-container .col-sm-9').css('background-image', '');
    $('.mega-nav-container').css('background-image', 'url(' + $(this).data('image') + ')');
  })
  $('.mega-nav-menu .mega-nav-menu-item').on('mouseover', function() {
      $('.mega-nav-menu .mega-nav-menu-item').removeClass('active');
      $(this).addClass('active');
  });


  /**
  * Category Nav
  */
  $('.filter-list > li > .rigt > .icon-arrow-down').click(function(event){
    event.stopPropagation();
    if($(this).closest('li').children('ul').is(":visible")) {
      $('.filter-list > li > ul').slideUp()

    } else {
      $('.filter-list > li > ul').slideUp()
      $(this).closest('li').children('ul').slideDown()
    }
    return false
  })

  $('.filter-list > li > ul > li > .rigt > .icon-arrow-down').click(function(event){
    event.stopPropagation();
    if($(this).closest('li').children('ul').is(":visible")) {
      $(this).closest('ul').find('ul').slideUp()
    } else {
      $(this).closest('ul').find('ul').slideUp()
      $(this).closest('li').children('ul').slideDown()
    }
    return false
  })

  // Init display selected items
  $('.filter-list input:checked').parents('ul').slideDown()


  /* Stickers nav */
  var previousScroll = 0;
	$(window).scroll(function () {
		var currentScroll = $(this).scrollTop();
		if (currentScroll < 100) {
			// showTopNav();
		} else if (currentScroll > 0 && currentScroll < $(document).height() - $(window).height()) {
			if (currentScroll > previousScroll) {
				hideNav();
			} else {
				showNav();
			}
			previousScroll = currentScroll;
		}
	});

	function hideNav() {
		$(".sticker-nav").removeClass("is-visible").addClass("is-hidden");
	}

	function showNav() {
		$(".sticker-nav").removeClass("is-hidden").addClass("is-visible").addClass("scrolling");
	}


  // $('.filter-list .custom-control-input').click(function(event){
  //   console.log($(this).prop('checked'))
  //   if($(this).prop('checked') == true) {
  //
  //     $(this).prop('checked', false);
  //     // $('#form-product-filters').submit();
  //   }
  //   // console.log($(this).prop('checked'))
  //
  // })

  // contact slider
	$(".contact-carousel-container").owlCarousel({
    items: 4,
    lazyLoad : true,
    autoplay: true,
		nav: true,
		loop: true,
		navText: ["<i class='icon-arrow-slider-left random-arrow-prev' aria-hidden='true'></i>", "<i class='icon-arrow-slider-right random-arrow-next' aria-hidden='true'></i>"],
		responsive: {
      0: {
				items: 1
			},
      480: {
        items: 2
      },
      768: {
				items: 3
			},
			992: {
				items: 4
			}
		}
	});


	// banner slider
	$(".banner-slider").owlCarousel({
		items: 4,
    lazyLoad : true,
		autoplay: false,
		nav: true,
		loop: true,
		navText: ["<i class='icon-arrow-slider-left random-arrow-prev' aria-hidden='true'></i>", "<i class='icon-arrow-slider-right random-arrow-next' aria-hidden='true'></i>"],
		responsive: {
      0: {
				items: 1
			},
      480: {
        items: 2
      },
      768: {
				items: 3
			},
			992: {
				items: 4
			}
		}
	});

	$(".banner-slider").each(function() {
		$(this).find('.owl-nav i').css('color', $(this).data('color'))
	})

	$(".banner-other-product").owlCarousel({
		items: 4,
		autoplay: false,
		nav: true,
		loop: true,
		navText: ["<i class='icon-arrow-slider-left random-arrow-prev' aria-hidden='true'></i>", "<i class='icon-arrow-slider-right random-arrow-next' aria-hidden='true'></i>"],
		responsive: {
      0: {
				items: 1
			},
      480: {
        items: 2
      },
      768: {
				items: 3
			},
			992: {
				items: 4
			}
		}
	});
  $("#slider-topweek-product").owlCarousel({
		items: 5,
		autoplay: false,
		nav: true,
		loop: true,
		navText: ["<i class='icon-arrow-slider-left random-arrow-prev' aria-hidden='true'></i>", "<i class='icon-arrow-slider-right random-arrow-next' aria-hidden='true'></i>"],
		responsive: {
      0: {
				items: 1
			},
      480: {
        items: 1
      },
      768: {
				items: 3
			},
			992: {
				items: 3
			},
      1366: {
        items: 5
      }
      
		}
	});

  // banner criteres_eco fiche produit
	$(".banner-criteres_eco").owlCarousel({
		items: 1,
    lazyLoad : true,
		autoplay: false,
		nav: true,
		loop: true,
    dots: true,
    animateOut: 'fadeOut',
    animateIn: 'fadeIn',
	});


  // Main slider quit
  if(Cookies.get('slider')) {
    $('#main-slider, .owl-close').hide();
  }
  $('.owl-close i').click(function(){
    Cookies.set('slider', 'hide');
    $('#main-slider, .owl-close').hide();
  });


  $('.qtip-text').qtip({
    style: {
      classes: 'qtip-light qtip-shadow'
    }
  });


  loadFilterItems()
  hideEmptyCustom()

	// Color pastil
	$('.js-pastil-encre').click(function(event){
		if($(this).hasClass('active')) {
			$(this).removeClass('active')
			$('input[name="encre"]').val('')
			$('input[name="encre-name"]').val('')
		} else {
			$('.js-pastil-encre').removeClass('active')
			$(this).addClass('active')
			$('input[name="encre"]').val($(this).data('encre-id'))
			$('input[name="encre-name"]').val($(this).data('name'))
		}
	})

  // Color pastil
	$('.js-pastil-coloris').click(function(event){
    event.preventDefault();
    var colorId   = $(this).data('coloris-id');
    var colorName = $(this).data('name');
		if($(this).hasClass('active')) {
			$('.js-pastil-coloris[data-coloris-id="'+colorId+'"]').removeClass('active');
			$('input[name="coloris"]').val('');
			$('input[name="coloris-name"]').val('');
		} else {
			$('.js-pastil-coloris').removeClass('active');
			$('.js-pastil-coloris[data-coloris-id="'+colorId+'"]').addClass('active');
			$('input[name="coloris"]').val(colorId);
			$('input[name="coloris-name"]').val(colorName);
		}
	})

  $('.filter-list-show-more').click(function(event){
    $('.filter-list li').show()
    $(this).hide()
    $('.filter-list-show-less').show()
  })

  $('.filter-list-show-less').click(function(event){
    $('.filter-list li:nth-child(n+10)').hide()
    $(this).hide()
    $('.filter-list-show-more').show()
  })

  $(document).ready(function() {
    var $filterList = $('.product_list_home .filter-item .filter-list-container .filter-list');
    if ($filterList.attr('style')) {
        $filterList.removeAttr('style');
    }
  });

	// Navigation mobile - Classes personnalisées sans Bootstrap
	// S'assurer que tous les sous-menus sont cachés au démarrage
	$('.nav-mobile .mobile-submenu').hide();
	
	$(document).off('click.mobilenav').on('click.mobilenav', '.nav-mobile .mobile-nav-toggle, .nav-mobile .mobile-nav-sub', function(event){
		console.log('=== CLICK HANDLER ===');
		event.stopImmediatePropagation();
		event.preventDefault();
		
		var $this = $(this);
		var nextMenu = $this.next('.mobile-submenu');
		
		console.log('Click détecté sur:', $(this).attr('class'));
		console.log('Sous-menu suivant trouvé:', nextMenu.length);
		
		// Toggle simple : si visible, fermer, sinon ouvrir
		if (nextMenu.is(':visible')) {
			console.log('Sous-menu visible, on le ferme');
			nextMenu.slideUp();
			// Fermer aussi tous les sous-menus à l'intérieur
			nextMenu.find('.mobile-submenu').slideUp();
		} else {
			console.log('Sous-menu caché, on louvre');
			// Fermer tous les autres sous-menus au même niveau
			$this.parent().siblings().find('.mobile-submenu').slideUp();
			// Fermer tous les sous-menus imbriqués d'abord
			nextMenu.find('.mobile-submenu').hide();
			// Ouvrir ce sous-menu
			nextMenu.slideDown();
		}
		
		console.log('=== FIN HANDLER ===');
		
		return false;
	});

	// On vous rappel
	$('.form-rappel').submit(function(event){
		event.preventDefault();
		var data = $(this).serializeArray()
		if (data) {
				// data[csfr_token_name] = $.cookie(csfr_cookie_name);
				// data['lang_folder'] = lang_folder;
				// data['form_lang_base_url'] = '<?php echo lang_base_url(); ?>';
				$.ajax({
						type: "GET",
						url: base_url + "ajax_controller/send_email_rappel",
						data: data,
						success: function (response) {
							$('.form-rappel').html('<span>La demande a bien été prise en compte</span>');
            }
				});
		}
		return false;
	});


  // Elasticsearch
  $('.js-trigger-popdal.popdal-rappel').click(function(event){
    log_event('Rappel', 'Popup affichée', '');
  });

  $('.popdal-rappel .popdal-close').click(function(event){
    log_event('Rappel', 'Popup fermée', '');
  });

	// Popdal
	$('.js-trigger-popdal').click(function(event){
		event.preventDefault();
		$($(this).data('target')).slideDown();

    // reload sparkines
    $('.sparklines').sparkline('html', { enableTagOptions: true });

		return false;
	});

  //main nav menu déroulant
  $('.nav-item.dropdown').hover(
    function(){ $(this).find('.dropdown-menu').stop(true, true).slideDown(); },
    function(){ $(this).find('.dropdown-menu').stop(true, true).slideUp(); }
  );

  attachPopdalClose()



	// Mask
  const ALL_PREFIXES = [
    '+1', '+7', '+20',
    '+211', '+212', '+213', '+216', '+218',
    '+220', '+221', '+222', '+223', '+224', '+225', '+226', '+227', '+228', '+229',
    '+230', '+231', '+232', '+233', '+234', '+235', '+236', '+237', '+238', '+239',
    '+240', '+241', '+242', '+243', '+244', '+245', '+246', '+247', '+248', '+249',
    '+250', '+251', '+252', '+253', '+254', '+255', '+256', '+257', '+258',
    '+260', '+261', '+262', '+263', '+264', '+265', '+266', '+267', '+268', '+269',
    '+27',
    '+290', '+291', '+297', '+298', '+299',
    '+30', '+31', '+32', '+33', '+34',
    '+350', '+351', '+352', '+353', '+354', '+355', '+356', '+357', '+358', '+359',
    '+36',
    '+370', '+371', '+372', '+373', '+374', '+375', '+376', '+377', '+378', '+379',
    '+380', '+381', '+382', '+383', '+385', '+386', '+387', '+389',
    '+39',
    '+40', '+41',
    '+420', '+421', '+423',
    '+43', '+44', '+45', '+46', '+47', '+48', '+49',
    '+500', '+501', '+502', '+503', '+504', '+505', '+506', '+507', '+508', '+509',
    '+51', '+52', '+53', '+54', '+55', '+56', '+57', '+58',
    '+590', '+591', '+592', '+593', '+594', '+595', '+596', '+597', '+598', '+599',
    '+60', '+61', '+62', '+63', '+64', '+65', '+66',
    '+670', '+672', '+673', '+674', '+675', '+676', '+677', '+678', '+679',
    '+680', '+681', '+682', '+683', '+685', '+686', '+687', '+688', '+689',
    '+690', '+691', '+692',
    '+800', '+808',
    '+81', '+82', '+84',
    '+850', '+852', '+853', '+855', '+856',
    '+86',
    '+870', '+878',
    '+880', '+881', '+882', '+883', '+886', '+888',
    '+90', '+91', '+92', '+93', '+94', '+95',
    '+960', '+961', '+962', '+963', '+964', '+965', '+966', '+967', '+968',
    '+970', '+971', '+972', '+973', '+974', '+975', '+976', '+977','+979',
    '+98',
    '+991', '+992', '+993', '+994', '+995', '+996', '+998'
  ];
  const PREFIXES = new Set(ALL_PREFIXES);

  function pairs(len) { // 2-2-…
    return Array(Math.ceil(len / 2)).fill(2).map((v, i, a) =>
          i === a.length - 1 && len % 2 ? len % 2 : v).filter(Boolean);
  }
  function pairImpair(len) {                                     // 3-2-2-2 ou 2-2-…
    return len % 2 ? [Math.min(3, len), ...pairs(len - 3)] : pairs(len);
  }
  function joinGroups(str, groups) {
    let out = '', i = 0;
    for (const g of groups) {
      if (i >= str.length) break;
      out += str.slice(i, i + g) + ' ';
      i += g;
    }
    return out.slice(0, -1);
  }
  function extractPrefix(raw) { // +X / +XX / +XXX
    if (!raw.startsWith('+')) return null;
    for (let l = 3; l >= 1; l--) {
      const cand = raw.slice(0, 1 + l);
      if (PREFIXES.has(cand)) return cand;
    }
    return null;
  }

  $('.mask-phone')
    .on('keydown', function (e) {
      const k = e.key;
      const ctrl = e.ctrlKey || e.metaKey;

      // touches système toujours autorisées
      if (['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Home', 'End'].includes(k)) return;
      // gestion copier/coller/couper
      if (ctrl && ['c', 'v', 'x', 'a'].includes(k.toLowerCase())) return;
      // chiffres
      if (/^\d$/.test(k)) return;
      // plus : autorisé uniquement si le curseur est au début et qu’il n’y a pas déjà un +
      if (k === '+' && this.selectionStart === 0 && !this.value.includes('+')) return;

      e.preventDefault();// tout le reste est bloqué
    })
   
    .on('paste', function (e) {
      e.preventDefault();
      const text = (e.originalEvent || e).clipboardData.getData('text');
      const filtered = text.replace(/[^\d+\-]/g, '');
      document.execCommand('insertText', false, filtered); // insertion « manuelle »
    });

  let t;
  const DELAY = 600;

  $('.mask-phone').on('input', function () {
    clearTimeout(t);
    const $el = $(this);
    t = setTimeout(() => formatPhone($el), DELAY);
  });

  function formatPhone($input) {
    /* Nettoyage basique : on enlève tous les caractères non autorisés (sécurité) */
    let raw = $input.val().replace(/[^\d+\-]/g, '');

    /* un seul +, placé en tête */
    raw = raw.startsWith('+') ? '+' + raw.slice(1).replace(/[+]/g, '') : raw.replace(/[+]/g, '');
    raw = raw.replace(/-/g, '');                         // on retire les tirets pour re-formater

    /* ----- Cas international (+…) ----- */
    if (raw.startsWith('+')) {
      const prefix = extractPrefix(raw);
      if (!prefix) return;                               // indicatif inconnu → on ne touche pas
      let digits = raw.slice(prefix.length).slice(0, 10);
      const groups = pairImpair(digits.length);
      $input.val(prefix + ' ' + joinGroups(digits, groups));
      return;
    }

    /* ----- Cas national (France) ----- */
    let digits = raw;

    /* Affichage : on tronque à 10 chiffres (s’il y en a plus)*/
    /* puis on formate en paires (02 54 35 64 85)*/
    digits = digits.slice(0, 10);
    $input.val(joinGroups(digits, pairs(digits.length)));
  }



	$('#btn-exitintent').click(function(event){

    event.preventDefault();

    var phone_number = $('#input-exitintent').val().trim();
    if (!phone_number || phone_number.length < 10) {
        alert('Veuillez renseigner un numéro de téléphone valide (au moins 10 caractères).');
        return;
    }

		$('input[name="shipping_company"]').val('-')
		$('input[name="shipping_email"]').val('a@a.fr')
		$('input[name="shipping_phone_number"]').val(phone_number)

    log_event('Devis', 'Popup formulaire envoyé', '');
    if (typeof amplitude !== 'undefined') {
  		amplitude.getInstance().logEvent('Demande de devis - popup quitte la page - fin');
    }
		$('#form_cart').submit();
	});


	$('#paginate-show-more').click(function(event){
		event.stopPropagation();
		event.preventDefault();

		var data = {
				'offset': $("#paginate-offset").val()
		};

		$(this).hide()
		$('.ajax-loader').show()

		$.ajax({
				type: "GET",
				url: base_url + "ajax_controller/show_more_article",
				data: data,
				success: function (response) {

					var count = (response.match(/product-item/g) || []).length;

					var scroll = $(document).scrollTop()
					$(".row.row-product").append(response)
				  $(document).scrollTop(scroll);
					$("#paginate-offset").val(parseInt($("#paginate-offset").val()) + 1)
					quickbuy()
					attachTouchSpin()


					if(count >= 52) {
						$('#paginate-show-more').show()
					}
					$('.ajax-loader').hide()

					return false
				}
		});
	});

	$('#products-scroll').click(function(event){
		event.stopPropagation();
		event.preventDefault();
    var button = $(this)
		$(this).hide()
		$('.ajax-loader').show()

    var queryString = window.location.search;
    var ponderation = sessionStorage.getItem('category_ponderation');
    var first_products_id = sessionStorage.getItem('first_products');
    if(queryString === "") {
      queryString = queryString + '?';
    }
    
    // Add ponderation
    if(ponderation !== null && $("#category-id").val() == null) {
      queryString = queryString + '&category_ponderation=' + ponderation;
      // Add firsts products ids
      queryString = queryString + '&first_products_id=' + first_products_id;
    }
    // Add category
    if($("#category-id").val()) {
      queryString = queryString + "&category_id=" + $("#category-id").val();
    }
    // Add offset
    queryString = queryString + '&offset=' + $("#paginate-offset").val();
    

    var url = base_url + "home_controller/products_scroll" + queryString;
		$.ajax({
      type: "GET",
      url: url,
      success: function (response) {
        $(".row.row-product").append(response)
        $("#paginate-offset").val(parseInt($("#paginate-offset").val()) + 1)
        quickbuy()
        attachTouchSpin()
        $('.sparklines').sparkline('html', { enableTagOptions: true });
        var htmlResponse = $.parseHTML(response);
        var productItemCount = $(htmlResponse).find('.product-item').length;
        if(productItemCount >= 48) {
          $('#category-scroll').show()
          button.show()
        }
        $('.ajax-loader').hide()
        return false
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log('Error response:', textStatus, errorThrown);
      }
		});
	});

 

	quickbuy()
	attachTouchSpin()

	refresh_cart();

	$('#form_add_cart').submit(function(event){
		event.preventDefault();

		var productTitle = $(this).attr("data-product-title")
		var productRef = $(this).attr("data-product-ref")

		var data = {
      'product_id': $("#form_add_cart input[name='product_id']").val(),
      'product_quantity': $("#form_add_cart input[name='product_quantity']").val(),
      'product_colors_id': $("#form_add_cart input[name='coloris']").val(),
      'product_colors_encre_id': $("#form_add_cart input[name='encre']").val(),
      'product_colors_name': $("#form_add_cart input[name='coloris-name']").val(),
      'product_colors_encre_name': $("#form_add_cart input[name='encre-name']").val(),
      'product_taille': $("#form_add_cart input[name='taille']").val(),
      'product_capacitegb':$("#form_add_cart input[name='capacitegb']").val()
		};
    
		data[csfr_token_name] = $.cookie(csfr_cookie_name);
		$.ajax({
      type: "POST",
      url: base_url + "add-to-cart",
      data: data,
      success: function (response) {
        refresh_cart();

        // Update cart notification number
        if(!$('.nav-item-cart .notification').html()) {
          $('.nav-item-cart > a ').append('<span class="notification">1</span>')
        } else {
          $('.nav-item-cart .notification').html(parseInt($('.nav-item-cart .notification').html()) + 1);
        }
        // Notify product added
        $('#form_add_cart .add-devis').fadeOut(500, function(){
          // This code is executed after the fadeOut completes
          // Make notify visible
          $('#form_add_cart .notify').fadeIn(500, function(){
            // Set a timeout to hide it again after 3 seconds
            setTimeout(function(){
              $('#form_add_cart .notify').fadeOut(500);
            }, 3000);
          });
          // Set a timeout to show add-devis again after 3 seconds
          setTimeout(function(){
            $('#form_add_cart .add-devis').fadeIn(500);
          }, 3000);
        });
        // Remove 'active' class from elements with the 'button-taille' and 'color-pastil' class
        $('.button-taille.active, .color-pastil.active').removeClass('active');
        $("#form_add_cart input[name='coloris']").val('');
        $("#form_add_cart input[name='coloris-name']").val('');
        $("#form_add_cart input[name='encre']").val('');
        $("#form_add_cart input[name='encre-name']").val('');
        $("#form_add_cart input[name='taille']").val('');
        $("#form_add_cart input[name='capacitegb']").val('');
        log_event('Devis', 'Article ajouté', productRef);
        if (typeof amplitude !== 'undefined') {
          if(Cookiebot.consent.statistics) {
            amplitude.getInstance().logEvent('Article ajouté à la demande de devis', {'Title': productTitle, 'Référence': productRef});
          }
        }
      }
		});
	});

  $('#form-contact').submit(function(event){
    // Empêcher la soumission du formulaire par défaut
    event.preventDefault();

    // Masquer le bouton "Envoyer"
    $('#form-contact .button-contact').addClass("display-none");

    // Récupérer les données du formulaire
    var formData = new FormData(this);

    // Effectuer une requête AJAX pour envoyer le formulaire
    $.ajax({
      type: "POST",
      url: base_url + "demande-contact",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        $('#form-contact .text-confirmation-contact').fadeIn(500);
        $('#form-contact .text-confirmation-contact').removeClass('display-none');
        $("#form-contact input[name='societe']").val('');
        $("#form-contact input[name='name']").val('');
        $("#form-contact input[name='email']").val('');
        $("#form-contact input[name='telephone']").val('');
        $("#form-contact input[name='objet']").val('');
        $("#form-contact input[name='message']").val('');
        $("#form-contact input[name='file']").val('');
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log('Error response:', textStatus, errorThrown);
      }
    });
  });
  $('#form-maquette').submit(function(event){
    event.preventDefault();
    $('#form-maquette .button-maquette').addClass("display-none");
    var formData = new FormData(this);
    formData.append(csfr_token_name, $.cookie(csfr_cookie_name));
    $.ajax({
      type: "POST",
      url: base_url + "demande-maquette",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        try {
          var jsonResponse = JSON.parse(response);
          if (jsonResponse.status === 'success') {
            var maquetteId = jsonResponse.maquette_id;
            $('.text-confirmation-maquette').text("Votre demande de maquette a bien été envoyée. Votre numéro de demande est #" + maquetteId);
            $('.text-confirmation-maquette').fadeIn(500).removeClass('display-none');
          }
        } catch (e) {
          console.error('Error parsing JSON response:', e);
          console.log('Raw response:', response);
          $('.text-confirmation-maquette').text("Une erreur est survenue. Veuillez réessayer.");
          $('.text-confirmation-maquette').fadeIn(500).removeClass('display-none');
        }
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log('Error response:', textStatus, errorThrown);
        console.log('Error response text:', jqXHR.responseText);
      }
    });
  });

  $('#form-echantillon').submit(function(event){
    event.preventDefault();
    $('#form-echantillon .button-echantillon').addClass("display-none");
    var formData = new FormData(this);
    formData.append(csfr_token_name, $.cookie(csfr_cookie_name));
    $.ajax({
      type: "POST",
      url: base_url + "demande-echantillon",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        try {
          var jsonResponse = JSON.parse(response);
          if (jsonResponse.status === 'success') {
            var echantillonId = jsonResponse.echantillon_id;
            $('.text-confirmation-echantillon').text("Votre demande d'échantillon a bien été envoyée. Votre numéro de demande est #" + echantillonId);
            $('.text-confirmation-echantillon').fadeIn(500).removeClass('display-none');
          }
        } catch (e) {
          console.error('Error parsing JSON response:', e);
          console.log('Raw response:', response);
          $('.text-confirmation-maquette').text("Une erreur est survenue. Veuillez réessayer.");
          $('.text-confirmation-maquette').fadeIn(500).removeClass('display-none');
        }
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log('Error response:', textStatus, errorThrown);
        console.log('Error response text:', jqXHR.responseText);
      }
    });
  });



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

  if (typeof amplitude !== 'undefined') {
  	$('#form_cart').submit(function(event){
  		$('.cart-item-tr').each(function() {
  			var event_properties = {'title': $(this).attr("data-title")};
        if(Cookiebot.consent.statistics) {
          var revenue = new amplitude.Revenue().setProductId($(this).attr("data-ref")).setPrice(parseInt($(this).attr("data-price"))).setQuantity(parseInt($(this).attr("data-quantity"))).setEventProperties(event_properties);
          amplitude.logRevenueV2(revenue);
        }
  		})
  	})
  }

	$('#form_add_cart_mobile').submit(function(event){
		event.preventDefault();

		var data = {
      'product_id': $("#form_add_cart_mobile input[name='product_id']").val(),
      'product_quantity': $("#form_add_cart_mobile input[name='product_quantity']").val(),
      'product_colors_id': $("#form_add_cart input[name='coloris']").val(),
      'product_colors_encre_id': $("#form_add_cart input[name='encre']").val(),
      'product_colors_name': $("#form_add_cart input[name='coloris-name']").val(),
      'product_colors_encre_name': $("#form_add_cart input[name='encre-name']").val(),
      'product_taille': $("#form_add_cart input[name='taille']").val(),
      'product_capacitegb':$("#form_add_cart input[name='capacitegb']").val()
		};

		var productTitle = $(this).attr("data-product-title")
		var productRef = $(this).attr("data-product-ref")

		data[csfr_token_name] = $.cookie(csfr_cookie_name);
		$.ajax({
      type: "POST",
      url: base_url + "add-to-cart",
      data: data,
      success: function (response) {
        refresh_cart();


        // refresh_cart_number();
        // Update cart notification number
        if(!$('.nav-item-cart .notification').html()) {
          $('.nav-item-cart > a, .cart-link-mobile').append('<span class="notification">1</span>')
        } else {
          $('.nav-item-cart .notification, .cart-link-mobile .notification').html(parseInt($('.nav-item-cart .notification').html()) + 1);
        }

        // Notify product added
        $('#form_add_cart_mobile .btn-block').fadeOut(500, function(){
          $('#form_add_cart_mobile .notify').fadeIn(500);
        });

        log_event('Devis', 'Article ajouté', productRef);
        if (typeof amplitude !== 'undefined') {
          if(Cookiebot.consent.statistics) {
            amplitude.getInstance().logEvent('Article ajouté à la demande de devis', {'Title': productTitle, 'Référence': productRef});
          }
        }

      }
		});
	});

	refresh_cart_number();


	if($('.grid-container').length) {
		$isotope = $('.grid-container').isotope({
			// layoutMode: 'packery',
			// columnWidth: 60,
		  itemSelector: '.grid-item',
			// rowHeight: 60,
			// percentPosition: true,
			masonry: {
				columnWidth: 280,
		    gutter: 10,
				// horizontal: true
		  },
		  // gutter: 10
		});

		// Recalculate last items height to fit
		if ($(window).width() > 992) {
			var items = [];
			for (i = 1; i < 5; i++) {
				$grid_item = $('.grid-item:nth-last-child('+i+')');
				items.push($grid_item.offset().top + $grid_item.height());
			}
			$bottom = Math.max.apply(Math, items);
			for (i = 1; i < 5; i++) {
				$grid_item = $('.grid-item:nth-last-child('+i+')');
				$grid_item.height($bottom - $grid_item.offset().top);
			}
		}
	}

	// var offset = $(':target').offset();
	// var scrollto = offset.top - 60; // minus fixed header height
	// $('html, body').animate({scrollTop:scrollto}, 0);
	// console.log($('.container').offset().top);


	// If detect anchor, scroll due to fixed header
	// if(window.location.hash) {
	//
	// 	$('html, body').animate({
	// 		scrollTop: $('body').offset().top + 174
	// 	}, 1000);
	//
	// }
	function scrollToAnchor(hash) {
	    var target = $(hash),
	        headerHeight = 175 + 10; // Get fixed header height

	    target = target.length ? target : $('[name=' + hash.slice(1) +']');

	    if (target.length)
	    {
	        $('html,body').animate({
	            scrollTop: target.offset().top - headerHeight
	        }, 100);
	        return false;
	    }
	}

	if(window.location.hash) {
	   scrollToAnchor(window.location.hash);
	}

	// $("a[href*=\\#]:not([href=\\#])").click(function(){
	$('a[href*=\\#]:not(.js-trigger-popdal)').click(function(){
    if (location.pathname.replace(/^\//,'') == this.pathname.replace(/^\//,'') || location.hostname == this.hostname) {
      scrollToAnchor(this.hash);
    }
	});

  attachQtip()
  loadColorPastilTooltip()

	// Ion Range Slider

  loadRangeSlider()

	// Check Cookies
	function check_cookies(){
		$.ajax({
			type: "GET",
			url: base_url + "home_controller/check_cookies",
			success: function (response) {
				$('#cookies_message').append(response)
			}
		});
	}
	check_cookies();

  $('.product_list_home .filter-item').hover(function() {
    var $liste = $(this).find('.filter-list-container .filter-list');
    var offsetItem = $(this).offset();
    var largeurEcran = $(window).width();
    var midScreen = largeurEcran / 2;

    var centreElement = offsetItem.left + $(this).outerWidth() / 2;

    if (centreElement > midScreen) {
        // Si l'élément est plus près du bord droit de l'écran
        $liste.addClass('filter-list-align-right');
    } else {
        // Si l'élément est plus près du bord gauche de l'écran
        $liste.removeClass('filter-list-align-right');
    }
  });

  $('.btn-text-seo-cat').click(function() {
    $('.text-seo-cat').toggleClass('height-auto');
    if ($(this).text() === 'Lire plus...') {
      $(this).text('Voir moins');
    } else {
        $(this).text('Lire plus...');
    }
  });
  $('#lire-suite-banniere').click(function(){
    if ($(this).text() === 'Lire la suite...') {
      $(this).text('Voir moins');
    } else {
        $(this).text('Lire la suite...');
    }
  });
});



function loadRangeSlider() {

  // Prices
  var $range = $(".js-range-slider"),
	    $inputFrom = $(".price_min"),
	    $inputTo = $(".price_max"),
	    instance,
	    min = 0,
	    max = 100,
	    from = $(".price_min").val(),
	    to = $(".price_max").val();

	$range.ionRangeSlider({
		skin: "round",
    type: "double",
    min: min,
    max: max,
    from: from,
    to: to,
    onStart: updateInputs,
    onChange: updateInputs,
		postfix: " €"
	});
	instance = $range.data("ionRangeSlider");

	function updateInputs (data) {
		from = data.from;
	    to = data.to;

	    $inputFrom.prop("value", from);
	    $inputTo.prop("value", to);

			$inputFrom.prop("name", 'p_min');
			$inputTo.prop("name", 'p_max');
	}

	$inputFrom.on("input", function () {
	    var val = $(this).prop("value");


	    // validate
	    if (val < min) {
	        val = min;
	    } else if (val > to) {
	        val = to;
	    }

	    instance.update({
	        from: val
	    });
	});

	$inputTo.on("input", function () {
	    var val = $(this).prop("value");

	    // validate
	    if (val < from) {
	        val = from;
	    } else if (val > max) {
	        val = max;
	    }
	    instance.update({
	        to: val
	    });
	});


  // Quantity
  var $qte = $(".js-qte-slider"),
	    $inputFromQte = $(".qte_min"),
	    $inputToQte = $(".qte_max"),
	    instanceQte,
	    qteMin = 0,
	    qteMax = 5000,
	    qteFrom = $(".qte_min").val(),
	    qteTo = $(".qte_max").val();

  $(".js-qte-slider").ionRangeSlider({
    skin: "round",
    type: "double",
    min: qteMin,
    max: qteMax,
    from: qteFrom,
    to: qteTo,
    step: 25,
    onStart: updateInputsQte,
    onChange: updateInputsQte,
    max_postfix: ' et +'
    // postfix: " pièces"
  });
  instanceQte = $qte.data("ionRangeSlider");

  function updateInputsQte (data) {
    from = data.from;
      to = data.to;

      $inputFromQte.prop("value", from);
      $inputToQte.prop("value", to);

      $inputFromQte.prop("name", 'qte_min');
      $inputToQte.prop("name", 'qte_max');
  }

  $inputFromQte.on("input", function () {
      var val = $(this).prop("value");
      // validate
      if (val < min) {
          val = min;
      } else if (val > to) {
          val = to;
      }
      instanceQte.update({
          from: val
      });
  });

  $inputToQte.on("input", function () {
      var val = $(this).prop("value");
      // validate
      if (val < from) {
          val = from;
      } else if (val > max) {
          val = max;
      }
      instanceQte.update({
          to: val
      });
  });



}

// Filter Items
function loadFilterItems() {
  $('.filter-item.collapse .title').click(function(event){
    var parent = $(this).parent('.filter-item.collapse');
    if(parent.hasClass('active')) {
      parent.find('.filter-list-container').slideUp()
      parent.removeClass('active')
    } else {
      parent.find('.filter-list-container').slideDown()
      parent.addClass('active')
    }
  })

  $('.filter-item.collapse').each(function() {
    if($(this).find('input:checked').length > 0) {
      $(this).find('.filter-list-container').slideDown()
    }
  })
}





// Quickbuy
function quickbuy() {
  $(".quickbuy-product .button-quickbuy-add").off("click");

  $(".quickbuy-product .button-quickbuy-add").click(function(event) {
    event.preventDefault();

    var button = $(this);
    var quickbuyContainer = button.closest(".quickbuy-product");

    var productId = quickbuyContainer.find(".quantity_touchspin_product_item").data("product-id");
    var productTitle = quickbuyContainer.find(".quantity_touchspin_product_item").data("product-title");
    var productRef = quickbuyContainer.find(".quantity_touchspin_product_item").data("product-ref");

    var quantity = quickbuyContainer.find(".quantity_touchspin_product_item").val();
    var minQuantity = quickbuyContainer.find(".quantity_touchspin_product_item").data("min");

    if (quantity < minQuantity) {
      quantity = minQuantity;
      quickbuyContainer.find(".quantity_touchspin_product_item").val(quantity);
    }

    var data = {
      "product_id": productId,
      "product_quantity": quantity,
      "lang_folder": lang_folder
    };
    data[csfr_token_name] = $.cookie(csfr_cookie_name);

    $.ajax({
      type: "POST",
      url: base_url + "ajax_controller/add_to_cart",
      data: data,
      success: function(response) {
        quickbuyContainer.find(".popdal").show();
        refresh_cart();

        setTimeout(refresh_seen_cookies, 4000);

        // Update cart notification number
        var cartNotification = $(".nav-item-cart .notification");
        if (!cartNotification.html()) {
          $('.nav-item-cart > a, .cart-link-mobile').append('<span class="notification">1</span>');
        } else {
          var cartCount = parseInt(cartNotification.html()) + 1;
          cartNotification.html(cartCount);
        }

        log_event('Devis', 'Article ajouté', productRef);

        if (typeof amplitude !== 'undefined') {
          if(Cookiebot.consent.statistics) {
            amplitude.getInstance().logEvent('Article ajouté à la demande de devis', {'Title': productTitle, 'Référence': productRef});
          }
        }
      }
    });

    return false;
  });
}
//faire apparaitre et disparaitre le button quickbuy
$(document).ready(function() {
  $(".product-item").hover(
    function() {
      $(this).find(".quickbuy-product, .button-quickbuy").removeClass("display-none");
      $(this).find(".quickbuy-add").addClass("display-none");
    },
    function() {
      $(this).find(".quickbuy-product, .button-quickbuy").addClass("display-none");
      $(this).find(".quickbuy-add").removeClass("display-none");
    }
  );

  $(".button-quickbuy").click(
    function() {
      $(this).siblings(".quickbuy-add").removeClass("display-none");
      $(this).addClass("display-none");
    }
  );
});


function refresh_cart(){
	$.ajax({
		type: "GET",
		url: base_url + "cart_controller/get_cart",
		success: function (response) {
			$('.popdal-cart-content').html(response)
		}
	});
}

function remove_seen(ref) {
  var seenCookie = $.cookie('seen');
  seenCookie = seenCookie.split('-');
  seenCookie = seenCookie.filter(function(item) {
    return item !== ref
  })
  seenCookie = seenCookie.join('-');

  // set expiration time
  var date = new Date();
  var minutes = 30;
  date.setTime(date.getTime() + (minutes * 60 * 1000));
  $.cookie('seen', seenCookie, { expires: date });
  refreshSeenBar();
}

function refresh_seen_cookies() {
  $.ajax({
		type: "GET",
		url: base_url + "cart_controller/get_cart_seen",
		success: function (response) {
      var cart = JSON.parse(response);
      var seenCookie = $.cookie('seen');
      if(seenCookie) {
        seenCookie = seenCookie.split('-');
        cart.map(function(value) {
          seenCookie = seenCookie.filter(function(item) {
            return item !== value
          })
        })
      }
      seenCookie = seenCookie.join('-');
      // set expiration time
      var date = new Date();
      var minutes = 30;
      date.setTime(date.getTime() + (minutes * 60 * 1000));
      $.cookie('seen', seenCookie, { expires: date });
      refreshSeenBar();
		}
	});
}


function attachTouchSpin(){

	$(".quantity_touchspin_product_item").each(function(){
    var min = $(this).data('min')
    $(this).TouchSpin({
  			min: min,
  			max: 1000000,
  			verticalbuttons: true,
  			verticalupclass: 'icon-arrow-up',
  			verticaldownclass: 'icon-arrow-down'
  	});
  })

  $('.bootstrap-touchspin-injected > input').each(function(){
    $(this).trigger("touchspin.updatesettings", {min: $(this).data('min')})
  })

	$(".quantity_touchspin_product_item").change(function () {
			var quantity = $(this).val();
			var productId = $(this).attr('data-product-id')

      if(quantity > $(this).data('min')) {
        $(this).val(quantity)
        return false;
      }
			var data = {
					'product_id': productId,
					'quantity': quantity
			};
			data[csfr_token_name] = $.cookie(csfr_cookie_name);
			$.ajax({
					type: "POST",
					url: base_url + "ajax_controller/update_cart_product_quantity_ajax",
					data: data,
					success: function (response) {
						refresh_cart();
					}
			});
	});
}


// Get Cart Number
function refresh_cart_number(){
	$.ajax({
		type: "GET",
		url: base_url + "cart_controller/get_cart_number",
		success: function (response) {
			if(response != '0') {
				$('.nav-item-cart > a ').append('<span class="notification">'+response+'</span>')
			}
		}
	});
}
function attachPopdalClose() {
  $('.popdal-close').click(function(){
    $('.popdal').slideUp()
  });
}

$(document).on('click', '.popdal-close-envie', function() {
  $('.popdal-envies').slideUp();
});

function attachQtip() {
  $('.mark-product-container').each(function() {
    $(this).qtip({
      content: {
        text: $(this).next('.tooltiptext')
      },
      style: {
        classes: 'qtip-light qtip-shadow'
      },
      position: {
        my: 'bottom center',
        at: 'top center',
      }
    });
  });
}
//button taille et capaciteGB
$('.button-taille').click(function(event){
  if($(this).hasClass('active')) {
    $(this).removeClass('active')
    $(this).removeClass('opacity-button')
    $('input[name="taille"]').val('')
    $('input[name="capacitegb"]').val('')
  } else {
    $('.button-taille').removeClass('active')
    $('.button-taille').removeClass('opacity-button')
    $(this).addClass('active')
    $(this).addClass('opacity-button')
    $('input[name="taille"]').val($(this).data('taille'))
    $('input[name="capacitegb"]').val($(this).data('capacitegb'))
  }
})

//annulation de l'ajout display none sur le carousel de la home page
$(document).ready(function() {
  var mainSlider = $('#main-slider');
  
  if (mainSlider.css('display') === 'none') {
    mainSlider.css('display', 'block');
  }
});

// préchargement du slider de la home page
$(window).on('load', function() {
  $('.item-slide').addClass('active');
});

$(document).ready(function() {
  var clickCount = 0;
  $('#add-more-marquage').on('click', function() {
      clickCount++;
      var marquageCount = clickCount * 10;
      var elementToShow = $('#marquageCount' + marquageCount);
      elementToShow.removeClass('display-none');
      var nextElement = $('#marquageCount' + (marquageCount + 10));
      if (!nextElement.length) {
        $('#add-more-marquage').hide();
      }
  });
});

$("#carousel1").owlCarousel({
  loop: true,
  margin: 40,
  nav: true,
  dots: false,
  responsive: {
    0: {
      items: 1,
    },
    1000: {
      items: 5,
    },
  },
});

$("#carousel2").owlCarousel({
  loop: true,
  margin: 30,
  nav: true,
  dots: false,
  responsive: {
    0: {
      items: 1,
    },
    768:{
      items: 2,
    },
    1366: {
      items: 3,
    },
  },
});

$("#carousel3").owlCarousel({
  loop: true,
  margin: 30,
  nav: true,
  dots: false,
  responsive: {
    0: {
      items: 1,
    },
    768:{
      items: 2,
    },
    1366: {
      items: 3,
    },
  },
});

$("#carousel4").owlCarousel({
  loop: true,
  margin: 30,
  nav: true,
  dots: false,
  responsive: {
    0: {
      items: 1,
    },
    1000: {
      items: 2,
    },
  },
});
$("#courousel-relativ-prod").owlCarousel({
  loop: true,
  margin: 30,
  nav: true,
  dots: false,
  responsive: {
    0: {
      items: 1,
    },
    768: {
      items: 3,
    },
    1366: {
      items: 4,
    },
  },
});
$(document).ready(function() {
  $('.mega-nav-menu-item').hover(
      function() {
          $('.panel-meganav').removeClass('background-img-panel');
      },
  );
});

var lastClickedButton = null;

var lastShownSection = "section1"; 

function showSection(faqId) {
  if (lastShownSection) {
    $("#" + lastShownSection).hide();
    $("button[data-section='" + lastShownSection + "']").removeClass("btn-faq-active");
  }
  
  $("#" + faqId).css("display", "flex");
  $("button[data-section='" + faqId + "']").addClass("btn-faq-active");
  lastShownSection = faqId;
}

$('.articles-faq').click(function() {
  const arrow = $(this).find('.img-fleche-faq');
  arrow.toggleClass('img-fleche-faq-turn');
  const content = $(this).find('.article-content-faq');
  content.slideToggle();
});

$('.article-expertise').click(function() {
  const arrow = $(this).find('.img-fleche-faq');
  arrow.toggleClass('img-fleche-faq-turn');
  const content = $(this).find('.article-content-expertises');
  content.slideToggle();
});

$(document).ready(function() {
  var changeTimeout;

  $(document).on('click', '.add-1-quantity', function(){
    if (changeTimeout) {
      clearTimeout(changeTimeout);
    }
    var currentUrl = window.location.href;
    if (/\/cart\/mes-envies\/?$/.test(currentUrl)) {
      reload = true;
    } else {
      reload = false;
    }
    var input = $(this).siblings('.quantity-devis');
    var currentValue = parseInt(input.val(), 10);
    var newValue = currentValue + 1;
    var cartItemId = $(this).data('cart-item-id');
    var min = $(this).data('min');
    if(newValue < min) {
      newValue = min;
      $(this).val(newValue);
    }
    input.val(newValue);
    input.attr('value', newValue);
    updateTotal();
    changeTimeout = setTimeout(function() {
      var data = {
        'quantity': newValue,
        'cart_item_id': cartItemId
      };
      data[csfr_token_name] = $.cookie(csfr_cookie_name);
      $.ajax({
        url: base_url + 'cart_controller/updateCartItemQuantity',
        type: 'POST',
        data: data,
        success: function() {
          if (reload) {
            location.reload();
          }
        },
        error: function(response) {
          console.log(response);
        }
      });
    }, 1000);
  });

  $(document).on('click', '.remove-1-quantity', function(){
    if (changeTimeout) {
      clearTimeout(changeTimeout);
    }
    var currentUrl = window.location.href;
    if (/\/cart\/mes-envies\/?$/.test(currentUrl)) {
      reload = true;
    } else {
      reload = false;
    }
    var input = $(this).siblings('.quantity-devis');
    var currentValue = parseInt(input.val(), 10);
    var newValue = currentValue - 1;
    var cartItemId = $(this).data('cart-item-id');
    var min = $(this).data('min');
    if(newValue < min) {
      newValue = min;
      $(this).val(newValue);
    }
    input.val(newValue);
    input.attr('value', newValue);
    updateTotal();
    changeTimeout = setTimeout(function() {
      var data = {
        'quantity': newValue,
        'cart_item_id': cartItemId
      };
      data[csfr_token_name] = $.cookie(csfr_cookie_name);
      $.ajax({
        url: base_url + 'cart_controller/updateCartItemQuantity',
        type: 'POST',
        data: data,
        success: function() {
          if (reload) {
            location.reload();
          }
        },
        error: function(response) {
          console.log(response);
        }
      });
    }, 1000);
  });
  $(document).on('change', '.quantity-devis', function() {
    var newValue = parseInt($(this).val(), 10);
    var cartItemId = $(this).data('cart-item-id');
    var min = $(this).data('min');
    if(newValue < min || isNaN(newValue)) {
      newValue = min;
      $(this).val(newValue);
    }
    if (isNaN(newValue) || newValue < 1) {
      alert('Veuillez entrer une quantité valide.');
      return;
    }
    var currentUrl = window.location.href;
    if (/\/cart\/mes-envies\/?$/.test(currentUrl)) {
      reload = true;
    } else {
      reload = false;
    }
    updateTotal();
    var data = {
      'quantity': newValue,
      'cart_item_id': cartItemId
    };
    data[csfr_token_name] = $.cookie(csfr_cookie_name);
    $.ajax({
      url: base_url + 'cart_controller/updateCartItemQuantity',
      type: 'POST',
      data: data,
      dataType: 'json',
      success: function() {
        if (reload) {
          location.reload();
        }
      },
      error: function(jqXHR, textStatus, errorThrown) {
        console.log('Erreur lors de la mise à jour : ', textStatus, errorThrown);
      }
    });
  });
  function updateTotal() {
    let total = 0;
    $('.quantity-devis').each(function() {
      let qty = parseInt($(this).val(), 10);
      let unitPrice = parseFloat($(this).closest('.tr-item').find('.price').data('unit-price')) / 100;
      let totalprice = qty * unitPrice;
      if (isNaN(totalprice)) {
        totalprice = 0;
      }
      total += totalprice;
    });
    $('.item-total-label-amount').text(total.toFixed(2) + ' €');
  }

  let fileCount = 1;
  $('#add-file-button').click(function() {
    fileCount++;
    const newFileInputWrapper = $(`
      <div class="file-input-wrapper" id="file-input-${fileCount}">
        <input type="file" id="file${fileCount}" name="file${fileCount}" accept=".eps, .ai, .pdf, .svg" class="btn-file-input-m">
        <label for="file${fileCount}" class="btn-file-label-m">Choisir un fichier</label>
        <span id="file-name-m" class="file-name-m">Aucun fichier choisi</span>
        <button type="button" class="remove-file-button">&times;</button>
      </div>
    `);
    $('#file-inputs-container').append(newFileInputWrapper);
    updateRemoveButtons();
  });

  $('#file-inputs-container').on('click', '.remove-file-button', function() {
    $(this).closest('.file-input-wrapper').remove();
    updateFileNames();
  });

  function updateFileNames() {
    $('.file-input-wrapper').each(function(index) {
      $(this).attr('id', `file-input-${index + 1}`);
      $(this).find('input[type="file"]').attr('name', `file${index + 1}`);
    });
    fileCount = $('.file-input-wrapper').length;
  }

  $('#file-inputs-container').on('change', 'input[type="file"]', function() {
    var fileName = $(this).val().split('\\').pop();
    $(this).next('label').next('.file-name-m').text(fileName ? fileName : 'Aucun fichier choisi');
  });

  /***********************************JS LANDING***************************************************/

  // Variables pour suivre l'état du survol des sous-catégories et des third-catégories
  var isHoveringSubmenu = false;
  var isHoveringThirdMenu = false;
  var isHoveringButton = false;

  // Gestion des événements de survol pour mettre à jour les drapeaux
  $('.menu-souscategorie').on('mouseenter', function() {
    isHoveringSubmenu = true;
  }).on('mouseleave', function() {
    isHoveringSubmenu = false;
    var submenu = $(this);
    setTimeout(function() {
      if (!isHoveringSubmenu && !isHoveringThirdMenu && !isHoveringButton) {
        submenu.css('display', 'none');
      }
    }, 200);
  });

  $('.list-thirdcategorie').on('mouseenter', function() {
    isHoveringThirdMenu = true;
  }).on('mouseleave', function() {
    isHoveringThirdMenu = false;
    var thirdMenu = $(this);
    var submenu = $(this).closest('.menu-souscategorie');
    setTimeout(function() {
      if (!isHoveringThirdMenu && !isHoveringSubmenu && !isHoveringButton) {
        thirdMenu.css('display', 'none');
        submenu.css('display', 'none');
      }
    }, 200);
  });

  // Afficher les sous-catégories au survol d'une catégorie principale
  $('.btn-menu-categories').on('mouseenter', function() {
    isHoveringButton = true;
    var button = $(this);
    var submenu = button.next('.menu-souscategorie');
    var widths = calculateButtonWidths();
    var visibleButtons = findVisibleButtons(widths);
    var buttonIndex = $('.btn-menu-categories').index(this);

    // Fermer toutes les sous-catégories et third-catégories ouvertes
    $('.menu-souscategorie').css('display', 'none');
    $('.list-thirdcategorie').css('display', 'none');

    // Afficher la sous-catégorie seulement si le bouton est complètement visible
    if (buttonIndex >= visibleButtons.leftMost && buttonIndex <= visibleButtons.rightMost) {
      submenu.css('display', 'block');
    }
  }).on('mouseleave', function() {
    isHoveringButton = false;
    var submenu = $(this).next('.menu-souscategorie');
    setTimeout(function() {
      if (!isHoveringSubmenu && !isHoveringThirdMenu && !isHoveringButton) {
        submenu.css('display', 'none');
      }
    }, 200);
  });

  // Afficher les third-catégories au survol d'une sous-catégorie
  $('.lien-souscategorie').hover(
    function() {
      // Fermer toutes les third-catégories ouvertes et retirer le style des liens de sous-catégorie
      $('.list-thirdcategorie').css('display', 'none');
      $('.lien-souscategorie a').css({
        'font-family': '',
        'font-weight': ''
      });

      var thirdMenu = $(this).children('.list-thirdcategorie');
      var submenu = $(this).closest('.menu-souscategorie');
      var rect = this.getBoundingClientRect();

      // Ajuster la position de la third-catégorie
      var offsetTop = $(this).position().top;
      offsetTop = offsetTop - 10;

      // Afficher la third-catégorie à gauche ou à droite en fonction de la position
      if (rect.left > window.innerWidth / 2) { // Si le lien est dans la moitié droite de l'écran
        thirdMenu.css({
          'display': 'block',
          'left': 'auto',
          'right': '100%', // Afficher à gauche de la sous-catégorie
          'top': offsetTop + 'px' // Aligner verticalement avec le lien de la sous-catégorie
        });
      } else {
        thirdMenu.css({
          'display': 'block',
          'left': '100%',
          'right': 'auto',
          'top': offsetTop + 'px' // Aligner verticalement avec le lien de la sous-catégorie
        });
      }

      // Ajouter le style pour indiquer la sous-catégorie active
      $(this).children('a').css({
        'font-family': 'Montserrat-bold, sans-serif',
        'font-weight': '600'
      });
    },
    function() {
      var thirdMenu = $(this).children('.list-thirdcategorie');
      var submenu = $(this).closest('.menu-souscategorie');
      setTimeout(function() {
        if (!isHoveringSubmenu && !isHoveringThirdMenu && !isHoveringButton) {
          thirdMenu.css('display', 'none');
          submenu.css('display', 'none');
          // Retirer le style lorsque la third-catégorie ne s'affiche plus
          $('.lien-souscategorie a').css({
            'font-family': '',
            'font-weight': ''
          });
        }
      }, 200);
    }
  );

  // Pour garder la third-catégorie affichée si l'utilisateur survole la third-catégorie elle-même
  $('.list-thirdcategorie').hover(
    function() {
      $(this).css('display', 'block');
      $(this).closest('.menu-souscategorie').css('display', 'block'); // Garder la sous-catégorie parente ouverte
    },
    function() {
      var thirdMenu = $(this);
      var submenu = $(this).closest('.menu-souscategorie');
      setTimeout(function() {
        if (!isHoveringThirdMenu && !isHoveringSubmenu && !isHoveringButton) {
          thirdMenu.css('display', 'none');
          submenu.css('display', 'none');
          // Retirer le style lorsque la third-catégorie ne s'affiche plus
          $('.lien-souscategorie a').css({
            'font-family': '',
            'font-weight': ''
          });
        }
      }, 200);
    }
  );

  function calculateButtonWidths() {
    var container = $('.menu-categories');
    var children = container.children('.menu-categorie');
    var widths = [];

    children.each(function() {
      widths.push($(this).outerWidth(true));
    });
    return widths;
  }

  function findVisibleButtons(widths) {
    if (!widths || !widths.length) {
      console.error('Invalid widths array:', widths);
      return { leftMost: null, rightMost: null };
    }
    var container = $('.menu-categories');
    var containerLeft = parseInt(container.css('left')) || 0;
    var containerWidth = container.parent().outerWidth();
    var visibleButtons = {
      leftMost: null,
      rightMost: null
    };
    var currentLeft = -containerLeft;
    var cumulativeWidth = 0;

    for (var i = 0; i < widths.length; i++) {
      var buttonLeft = cumulativeWidth;
      var buttonRight = cumulativeWidth + widths[i];
      cumulativeWidth += widths[i];

      if (buttonLeft >= currentLeft && buttonRight <= currentLeft + containerWidth) {
        if (visibleButtons.leftMost === null) {
          visibleButtons.leftMost = i;
        }
        visibleButtons.rightMost = i;
      } else if (visibleButtons.leftMost !== null) {
        break;
      }
    }
    return visibleButtons;
  }

  function getNextButtonToShow(direction, visibleButtons, widths) {
    if (direction === 'left') {
      if (visibleButtons.leftMost > 0) {
        return visibleButtons.leftMost - 1;
      }
    } else if (direction === 'right') {
      if (visibleButtons.rightMost < widths.length - 1) {
        return visibleButtons.rightMost + 1;
      }
    }
    return null;
  }

  function scrollByWidth(index, direction, widths) {
    var container = $('.menu-categories');
    var currentLeft = parseInt(container.css('left')) || 0;
    var scrollAmount = 0;

    if (index !== null && index >= 0 && index < widths.length) {
      if (direction === 'left') {
        scrollAmount = widths[index];
      } else if (direction === 'right') {
        scrollAmount = -widths[index];
      }
    }

    var newLeft = currentLeft + scrollAmount;

    // Ensure the newLeft value doesn't scroll the container out of bounds
    var containerWidth = container.parent().outerWidth();
    var totalWidth = widths.reduce((acc, width) => acc + width, 0);

    if (newLeft > 0) {
      newLeft = 0;
    } else if (Math.abs(newLeft) > totalWidth - containerWidth) {
      newLeft = -(totalWidth - containerWidth);
    }

    container.animate({
      left: newLeft
    }, 200, function() {});
  }

  function initializeSliderLanding() {
    $('#slide-left').click(function() {
      var widths = calculateButtonWidths();
      var visibleButtons = findVisibleButtons(widths);
      var nextButtonIndex = getNextButtonToShow('left', visibleButtons, widths);
      if (nextButtonIndex !== null) {
        scrollByWidth(nextButtonIndex, 'left', widths);
      }
    });

    $('#slide-right').click(function() {
      var widths = calculateButtonWidths();
      var visibleButtons = findVisibleButtons(widths);
      var nextButtonIndex = getNextButtonToShow('right', visibleButtons, widths);
      if (nextButtonIndex !== null) {
        scrollByWidth(nextButtonIndex, 'right', widths);
      }
    });
  }
  initializeSliderLanding();

  $('.menu-categories, .menu-categorie').hover(
    function() {
      $('.menu-categories-wrapper').addClass('sticky-menu-hover');
      $('.container-landing').addClass('container-landing-hover');
    }, 
    function() {
      $('.menu-categories-wrapper').removeClass('sticky-menu-hover');
      $('.container-landing').removeClass('container-landing-hover');
    }
  );
});
window.addEventListener('storage', function(event) {
  
  if (event.key === 'category_product' &&  Number(event.newValue) !== 0) {
    var categoryId = JSON.parse(window.localStorage.getItem("category_product"));
    var categoryPonderation = [];
    var categoryPonderation = sessionStorage.getItem('category_ponderation');
    categoryPonderation = categoryPonderation ? JSON.parse(categoryPonderation) : [];
    categoryPonderation.push(categoryId);
    if (categoryPonderation.length > 5) {
      categoryPonderation.shift();
    }
     if(Cookiebot.consent.preferences){
      sessionStorage.setItem('category_ponderation', JSON.stringify(categoryPonderation));
    }
  }
  if (event.key === 'category_product_name' &&  Number(event.newValue) !== 0) {
    var categoryId = JSON.parse(window.localStorage.getItem("category_product_name"));
    var categoryPonderation = [];
    var categoryPonderation = sessionStorage.getItem('category_ponderation_name');
    categoryPonderation = categoryPonderation ? JSON.parse(categoryPonderation) : [];
    categoryPonderation.push(categoryId);
    if (categoryPonderation.length > 5) {
      categoryPonderation.shift();
    }
     if(Cookiebot.consent.preferences){
      sessionStorage.setItem('category_ponderation_name', JSON.stringify(categoryPonderation));
      $(document).trigger('sessionStorageChanged');
    }
    
  }
});

$(document).ready(function() {
  $('.yt-placeholder').on('click', function() {
    var $container = $(this);
    if (Cookiebot.consent.marketing) {
      createYouTubeIframe($container);
    } else {
      if (typeof Cookiebot !== 'undefined') {
        Cookiebot.renew();
        $('#cookie-modal').removeClass('display-none');
      }
    }
  });

  function hideCookieModalIfVisible() {
    const $modal = $('#cookie-modal');
    if (!$modal.hasClass('display-none')) {
      console.log('✅ Cookie modal is visible, hiding it now.');
      $modal.addClass('display-none');
    }
  }

  function bindCookiebotButtons() {
    const buttonSelectors = [
      '#CybotCookiebotDialogBodyLevelButtonMarketing',
      '#CybotCookiebotDialogBodyLevelButtonMarketingInline',
      '#CybotCookiebotDialogBodyLevelButtonLevelOptinAllowAll'
    ];
    buttonSelectors.forEach(selector => {
      $(selector).on('click', hideCookieModalIfVisible);
    });
  }

  window.addEventListener('CookiebotOnDialogDisplay', bindCookiebotButtons);

  $('.close-modale-cookie-yt').on('click', function() {
    if(!$('#cookie-modal').hasClass('display-none')) {
      $('#cookie-modal').addClass('display-none');
    }
  });


  function createYouTubeIframe($container) {
   var videoUrl = $container.attr('data-videourl');
    if (!videoUrl) {
      console.warn('data-videourl non trouvé sur le conteneur', $container);
      return;
    }
    var w = $container.attr('width');
    var h = $container.attr('height');

    var $iframe = $('<iframe>');
    $iframe
      .addClass('cookieconsent-optin-marketing')
      .attr('width', w)                            
      .attr('height', h)                           
      .attr('src', videoUrl)                       
      .attr('frameborder', '0')                    
      .attr('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share')
      .attr('allowfullscreen', '');                

    $container.empty().append($iframe);
  }
});