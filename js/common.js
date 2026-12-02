jQuery(document).ready(function($){
	var easylineFragmentSelectors = {
		'#header-cart-count': true,
		'#updated_header_mini_cart': true
	};

	function easylineIsSafeRedirectUrl(url) {
		if (!url || typeof url !== 'string') {
			return false;
		}
		if (url.charAt(0) === '/' && url.charAt(1) !== '/') {
			return true;
		}
		try {
			var parsed = new URL(url, window.location.origin);
			return parsed.origin === window.location.origin;
		} catch (e) {
			return false;
		}
	}

	function easylineApplyFragments(fragments) {
		if (!fragments) {
			return;
		}
		jQuery.each(fragments, function (key, value) {
			if (!easylineFragmentSelectors[key]) {
				return;
			}
			jQuery(key).replaceWith(value);
		});
	}

	function equal_height(el) {
		if (!el || !el.length) {
			return;
		}
		// Reset first so resize/re-run does not measure previously forced heights.
		el.css("height", "auto");
		var maxHeight = 0;
		el.each(function () {
			var h = $(this).outerHeight();
			if (h > maxHeight) {
				maxHeight = h;
			}
		});
		el.height(maxHeight);
	}
	function resize_func(){
	  if($(window).width()>991){
			$(".content-page .col-md-10.col-xs-12 > div").css("min-height",$(".sidebar").height());
	  } else{
			$(".language").after($("#searchform"));
			$(".footer").before($(".banners"));
	  }
	  if(($(window).width() < 991) && ($(window).width() > 480)){
			$(".logo > a").after($(".btn-cart"));
			$(".logo > a:not(.btn-cart)").before($(".header .phone"));
	  }
	  if($(window).width()>767){
			// Keep card shells equal; do not stretch __desc (that created a huge gap above the CTA).
			$(".shop .content .products:not(.blog-cat-archive) .product-item-shop__desc").css("height", "auto");
			equal_height($(".category .content .products .product-item-image .title"));
			equal_height($(".category .content .products .product-item-image").not(".blog-cat-archive .product-item-image"));
	  } else {
			$(".shop .content .products:not(.blog-cat-archive) .product-item-shop__desc").css("height", "auto");
			$(".category .content .products .product-item-image").not(".blog-cat-archive .product-item-image").css("height", "auto");
	  }
	  if($(window).width() < 480){
			$(".language").after($(".btn-cart"));
	  }
	}
	$(window).resize(function(){
	  resize_func();
	});

	var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	$('form.add-to-cart-wrap').on('submit', function (e) {
		e.preventDefault();

		var $form = $(this);
		var productID = $form.find('button[name="add-to-cart"]').val();
		var quantity = $form.find('input.qty').val();

		var data = {
			action: 'woocommerce_ajax_add_to_cart',
			product_id: productID,
			quantity: quantity
		};

		$(document.body).trigger('adding_to_cart', [$form, data]);

		$.post(wc_add_to_cart_params.ajax_url, data, function (response) {
			if (response.error && response.product_url) {
				if (easylineIsSafeRedirectUrl(response.product_url)) {
					window.location = response.product_url;
				}
				return;
			}

			// Trigger WooCommerce cart fragments update
			$(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $form]);
		});
	});

	if($("#shipping_method_0_free_shipping3").length > 0){
		$("#shipping_method_0_flat_rate4").parent().hide();
	} else{
		$("#shipping_method_0_flat_rate4").parent().show();
	}
	$( document.body ).on( 'updated_cart_totals', function(){
	if($("#shipping_method_0_free_shipping3").length > 0){
		$("#shipping_method_0_flat_rate4").parent().hide();
	}  else{
		$("#shipping_method_0_flat_rate4").parent().show();
	}
	});

	function initImage() {
		if (typeof $.fn.apImageZoom !== 'function') {
			return;
		}
		$('.mfp-img').apImageZoom({
			// autoCenter: false,
				// loadingAnimation: 'throbber',
			// maxZoom: false,
			// hammerPluginEnabled: false,
			//hardwareAcceleration: false,
			cssWrapperClass: 'custom-wrapper-class',
			minZoom: 'contain',
			maxZoom: 2.0
		});
	};
	if (typeof $.fn.apImageZoom === 'function' && $('#popup_img2').length) {
		$('#popup_img2').apImageZoom({
			// autoCenter: false,
			// loadingAnimation: 'throbber',
			// maxZoom: false,
			// hammerPluginEnabled: false,
			// hardwareAcceleration: false,
			maxZoom: 2.0,
			minZoom: 'contain',
			cssWrapperClass: 'custom-wrapper-class'
		});
	}

	var lang_separate = $(".language .language-chooser li").eq(1).find("a").find("span");
	lang_separate.text(' / '+lang_separate.text());



	$(".toggle_mnu").on("click", function () {
		var $btn = $(this);
		var $sandwich = $btn.find(".sandwich");
		var isExpanded = $btn.attr("aria-expanded") === "true";
		var nextExpanded = !isExpanded;
		$btn.attr("aria-expanded", nextExpanded ? "true" : "false");
		$sandwich.toggleClass("active", nextExpanded);
		var $menu = $("#primary-menu");
		if (prefersReducedMotion) {
			$menu.toggle(nextExpanded);
		} else {
			$menu.stop(true, true).slideToggle(200);
		}
	});

	$(".header .top-line .cart").on("focusin", function () {
		$(this).addClass("is-open");
	}).on("focusout", function (e) {
		var $cart = $(this);
		setTimeout(function () {
			if (!$cart.find(":focus").length) {
				$cart.removeClass("is-open");
			}
		}, 0);
	});
	$(".popup").magnificPopup({
		type : "image",
		callbacks: {
			open: function() {
				initImage();
			},
			close: function() {
				// Will fire when popup is closed
			}
		}
	});
	$(".product_img").magnificPopup({
		type : "image"
	});
	$(".zoom").on("click", function(){
		var src = $("#popup_img").attr("src");
		var src1 = $("#popup_img1").attr("src");
		$.magnificPopup.open({
			items: {
				src: src
			},
			type : "image",
			callbacks: {
				open: function() {
					initImage();
				},
				close: function() {
				// Will fire when popup is closed
				}
			}
		});
		$.magnificPopup.open({
			items: {
				src: src1
			},
			type : "image",
			callbacks: {
				open: function() {
					initImage();
				},
				close: function() {
				// Will fire when popup is closed
				}
			}
		});
	});
	$("#question").each(function () {
		var i = $(this);
		$(i).validate({
			rules: {
				name_user: {
					required: true
				},
				phone_user: {
					required: true
				}
			},
			messages: {},
			//errorPlacement: function(error, element){},
			submitHandler: function submitHandler(form) {
			var thisForm = $(i);
			var ajaxUrl = (typeof easylineAjax !== 'undefined' && easylineAjax.url) ? easylineAjax.url : '/wp-admin/admin-ajax.php';
			var ajaxNonce = (typeof easylineAjax !== 'undefined' && easylineAjax.nonce) ? easylineAjax.nonce : '';
			$.ajax({
				type: 'POST',
				url: ajaxUrl,
				data: 'action=zakaz&nonce=' + encodeURIComponent(ajaxNonce) + '&' + thisForm.serialize(),
				success: function success(data) {
					$(thisForm).trigger("reset");
					$(thisForm).addClass('success');
					$("#question .thanks").slideToggle();
				}
			});
			},
			success: function success(label) {
				label.text('').addClass('valid');
			},
			highlight: function highlight(element, errorClass) {
				$(element).addClass('err');
			},
			unhighlight: function unhighlight(element, errorClass, validClass) {
				$(element).removeClass('err');
			}
		});
	});
	if($("body").hasClass("ltr")){
		var rtl = false;
	} else {
		var rtl = true;
	}
	$('.home-banner-slider').slick({
		slidesToShow: 1,
		slidesToScroll: 1,
		dots: true,
		rtl: rtl,
		arrows: false,
		focusOnSelect: true,
		fade: true,
		infinite: true,
		autoplay: false,
		autoplaySpeed: 3000,
		adaptiveHeight: true
	});

	$('.banners').slick({
		slidesToShow: 1,
		slidesToScroll: 1,
		dots: true,
		rtl: rtl,
		arrows: false,
		focusOnSelect: false,
		autoplay: !prefersReducedMotion,
		autoplaySpeed: 5000
	});

	$('.category-shop-slider .products').slick({
		slidesToShow: 1,
		slidesToScroll: 1,
		dots: true,
		rtl: rtl,
		arrows: false,
		adaptiveHeight: true
	});

	$('.slider-shop').slick({
		slidesToShow: 4,
		slidesToScroll: 1,
		dots: false,
		rtl: rtl,
		arrows: false,
		responsive: [{
			breakpoint: 1660,
			settings: {
			slidesToShow: 3,
			slidesToScroll: 1
			}
		},
		{
			breakpoint: 1400,
			settings: {
			slidesToShow: 2,
			slidesToScroll: 1
			}
		},
		{
			breakpoint: 600,
			settings: {
			slidesToShow: 1,
			slidesToScroll: 1,
			arrows: true
			}
		}]
	});

	$('.slider').slick({
		slidesToShow: 1,
		slidesToScroll: 1,
		dots: true,
		rtl: rtl,
		arrows: false,
		autoplay: !prefersReducedMotion,
		autoplaySpeed: 5000,
		pauseOnFocus: true,
		pauseOnHover: true
	});
	$('.slider').on('afterChange', function(event, slick, currentSlide, nextSlide){
		$(".slider-image").height($(".content-page .slider-wrap .slider").height());
	});

	function easylineSanitizeSlickA11y($root) {
		$root.find('.slick-track').removeAttr('role tabindex aria-label');
		$root.find('.slick-slide').removeAttr('role');
	}
	$('.slick-initialized').each(function () {
		easylineSanitizeSlickA11y($(this));
	});
	$(document).on('init reInit setPosition afterChange', '.slick-slider', function () {
		easylineSanitizeSlickA11y($(this));
	});

	// menu
	$(".right-menu .menu-item-has-children > a").each(function () {
		var $link = $(this);
		var $li = $link.parent();
		if ($li.children(".menu-item-toggle-wrap").length || $link.next().hasClass("submenu-toggle")) {
			return;
		}
		var rawId = $li.attr("id") || ("sm-" + Math.random().toString(36).slice(2, 9));
		var submenuId = String(rawId).replace(/[^a-zA-Z0-9_-]/g, "");
		if (!submenuId) {
			submenuId = "submenu-toggle-target";
		}
		if (submenuId.indexOf("submenu-") !== 0 && submenuId.indexOf("menu-item-") !== 0) {
			submenuId = "submenu-" + submenuId;
		}
		var $submenu = $li.children("ul").first();
		if ($submenu.length && !$submenu.attr("id")) {
			$submenu.attr("id", submenuId);
		} else if ($submenu.attr("id")) {
			submenuId = String($submenu.attr("id")).replace(/[^a-zA-Z0-9_-]/g, "");
		}
		var $toggleBtn = $("<button/>", {
			type: "button",
			"class": "submenu-toggle",
			"aria-expanded": "false",
			"aria-controls": submenuId,
			html: "<span aria-hidden='true'>^</span><span class='screen-reader-text'>Toggle submenu</span>"
		});
		var $wrap = $("<span/>", { "class": "menu-item-toggle-wrap" });
		$link.before($wrap);
		$wrap.append($link);
		$wrap.append($toggleBtn);
	});
	$("body").on("click", ".right-menu .menu-item-has-children .submenu-toggle", function (e) {
		e.preventDefault();
		var $toggle = $(this);
		var $submenu = $toggle.closest(".menu-item-has-children").children("ul").first();
		var isExpanded = $toggle.attr("aria-expanded") === "true";
		$toggle.attr("aria-expanded", isExpanded ? "false" : "true");
		if (prefersReducedMotion) {
			$submenu.toggle(!isExpanded);
		} else {
			$submenu.stop(true, true).slideToggle(200);
		}
	});
	$(".right-menu .menu-item-has-children.current-menu-item, .right-menu .menu-item-has-children.current-menu-parent, .right-menu .menu-item-has-children.current-menu-ancestor").each(function () {
		$(this).children("ul").show();
		$(this).find(".submenu-toggle").attr("aria-expanded", "true");
	});
	$(".slider-image").height($(".content-page .slider-wrap .slider").height());
	$(".menu-wrap-top li").each(function(){
		if($(this).hasClass("current-menu-wrap-top__item")){
			$(this).parent().show();
		}
	});
	$(".close-popup").click(function(e){
		e.preventDefault();
		$.magnificPopup.close();
	});
	$(".faq-list-item__title").on("click", function (e) {
		e.preventDefault();
		var $trigger = $(this);
		var $content = $trigger.next(".faq-list-item__content");
		var $icon = $trigger.find(".slide-icon");
		var isExpanded = $trigger.attr("aria-expanded") === "true";

		if ($content.length) {
			if ($trigger.is("button") || typeof $trigger.attr("aria-expanded") !== "undefined") {
				$trigger.attr("aria-expanded", isExpanded ? "false" : "true");
				if (isExpanded) {
					$content.attr("hidden", true).removeClass("is-open").stop(true, true).slideUp(200);
				} else {
					$content.removeAttr("hidden").addClass("is-open").stop(true, true).hide().slideDown(200);
				}
			} else {
				$content.fadeToggle();
			}
		}

		$icon.toggleClass("active");
		$icon.find("span").each(function () {
			if ($(this).hasClass("hide")) {
				$(this).fadeIn();
				$(this).removeClass("hide");
			} else {
				$(this).hide();
				$(this).addClass("hide");
			}
		});
	});

	resize_func();

	jQuery( "body" ).on("click",".ajax-update-cart button.plus, .ajax-update-cart button.minus, .ajax-update-cart a.plus, .ajax-update-cart a.minus",function(e){
		e.preventDefault();
		var count = $(this).parent().find("input");
		var new_count = +count.val();
		if ($(this).hasClass("plus")){
			new_count = +count.val() + 1;
			count.val(new_count);
		} else {
			if (count.val() > 1) {
				new_count = +count.val() - 1;
				count.val(new_count);
			}
		}
		var ajaxUrl = (typeof easylineAjax !== 'undefined' && easylineAjax.url) ? easylineAjax.url : '/wp-admin/admin-ajax.php';
		var ajaxNonce = (typeof easylineAjax !== 'undefined' && easylineAjax.nonce) ? easylineAjax.nonce : '';
		$.post(ajaxUrl, {
			action: 'set_quantity_custom',
			nonce: ajaxNonce,
			new_count: new_count,
			id: count.attr('data-id')
		}, function (response) {
			if (response && response.success && response.data && response.data.fragments) {
				easylineApplyFragments(response.data.fragments);
			}
		});
	});

	jQuery(document).on('click', '.add-to-cart', function (e) {
		e.preventDefault();

		var $button = jQuery(this);
		var product_id = $button.data('product_id') || $button.val();
		var quantity = $button.closest('form').find('input.qty').val() || 1;

		// Trigger WC native AJAX
		jQuery.post(wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'add_to_cart'), {
			product_id: product_id,
			quantity: quantity,
		}, function (response) {
			if (!response || !response.fragments) return;

			// Theme selectors always; WC cart-fragments script updates the rest.
			easylineApplyFragments(response.fragments);
			jQuery(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $button]);

			// Your custom popup
			$.magnificPopup.open({
				items: {
					src: '#thanks'
				},
				type: 'inline'
			});
		});
	});

	jQuery( ".add_wishlist" ).each(function() {});
	jQuery( ".add_wishlist" ).click(function(e) {
		var product_id = jQuery(this).attr('data-product-id');
		var el = jQuery(this);
		e.preventDefault();
		add_wishlist(product_id);
		return false;
	});
	function add_wishlist(p_id) {
		var productId = parseInt(p_id, 10);
		if (!productId || productId < 1) {
			return;
		}
		$.magnificPopup.open({
			items: {
			src: '#thanks_wishlist'
		},
			type : "inline"
		});
		try {
			var wishlistUrl = new URL(window.location.href);
			wishlistUrl.searchParams.set('add_to_wishlist', String(productId));
			$.get(wishlistUrl.toString(), function() {});
		} catch (err) {
			$.get(window.location.pathname + '?add_to_wishlist=' + encodeURIComponent(String(productId)), function() {});
		}
	}

	function addToCart(p_id) {
		if (typeof wc_add_to_cart_params === 'undefined') {
			return;
		}
		jQuery.post(wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'add_to_cart'), {
			product_id: p_id,
			quantity: $("#quantity").val() || 1
		}, function (response) {
			if (response && response.fragments) {
				easylineApplyFragments(response.fragments);
				jQuery(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, null]);
			}
			$.magnificPopup.open({
				items: { src: '#thanks' },
				type: 'inline'
			});
		});
	}
	// $(".header .top-line .main-menu ul .sub > a").click(function (e) {
	//   e.preventDefault();
	// });
	$("body").on("click", ".quantity .plus, .quantity .minus", function (e) {
		e.preventDefault();
		var count = $(this).parent().find("input.qty, input[type='number']").first();
		if ($(this).hasClass("plus") || $(this).hasClass("plus-one")) {
			count.val(+count.val() + 1);
		} else if (count.val() > 1) {
			count.val(+count.val() - 1);
		}
	});
	$("body .mfp-close-btn-in .mfp-image-holder figure img").click(function(){
		$(this).toggleClass('active');
	});
	// initMap() - функция инициализации карты
	if (window.google) {
	function initMap() {
		// Координаты центра на карте. Широта: 56.2928515, Долгота: 43.7866641
		var centerLatLng = new google.maps.LatLng(32.485284, 34.945482);
		// Обязательные опции с которыми будет проинициализированна карта
		var mapOptions = {
			center: centerLatLng, // Координаты центра мы берем из переменной centerLatLng
			zoom: 13               // Зум по умолчанию. Возможные значения от 0 до 21
		};
		// Создаем карту внутри элемента #map
		var map = new google.maps.Map(document.getElementById("map"), mapOptions);
		var marker = new google.maps.Marker({
			position: centerLatLng,              // Координаты расположения маркера. В данном случае координаты нашего маркера совпадают с центром карты, но разумеется нам никто не мешает создать отдельную переменную и туда поместить другие координаты.
			map: map                            // Карта на которую нужно добавить маркер
		});
	}
	// Ждем полной загрузки страницы, после этого запускаем initMap()
	window.addEventListener("load", initMap);
	}
});
