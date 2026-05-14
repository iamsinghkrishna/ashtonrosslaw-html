jQuery(document).ready(function () {
    jQuery('#sub_category').owlCarousel({
        loop: true,
        margin: 0,
        nav: true,
        autoplay: true,
        dots: false,
        responsive: {
            0: {
                items: 1,
                center: true
            },
            768: {
                items: 3
            },
            1024: {
                items: 4
            },
            1440: {
                items: 6
            }
        }
    });
});

jQuery(document).ready(function() {
    jQuery('.team_member_col').mouseover(function() {
        jQuery(this).addClass('active');
    });
    jQuery('.team_member_col').mouseout(function() {
        jQuery(this).removeClass('active');
    });
});

jQuery(document).ready(function() {
    jQuery('.team-profile-box').mouseover(function() {
        jQuery(this).addClass('active');
    });
    jQuery('.team-profile-box').mouseout(function() {
        jQuery(this).removeClass('active');
    });
});

jQuery(document).ready(function() {
    if (jQuery('.team-banner .team-profile-box').length === 0) {
        jQuery('.service_related_team').hide();
    }

    if (jQuery('#sub_category .slide-item').length === 0) {
        jQuery('.sub_category_slider_sec').hide();
    }
});


jQuery(".banner-slider ul.elementor-icon-list-items").addClass("owl-carousel");  
jQuery(document).ready(function(){
  jQuery('.banner-slider ul.elementor-icon-list-items').owlCarousel({
     items: 1, // Only one item displayed at a time
    loop: true, // Loop through items infinitely
    autoplay: true, // Enable autoplay
    autoplayTimeout: 7000, // 3 seconds between slides
    autoplayHoverPause: false, // Disable pause on hover
    animateOut: 'fadeOut', // Fade out effect
    smartSpeed: 500, // Smooth transition speed
    dots: false, // Enable pagination dots
    nav: false, // Enable next/prev navigation
    mouseDrag: false, // Disable drag with mouse
    touchDrag: false // Disable drag on touch devices
  });

  
});

jQuery(document).ready(function() {

    jQuery('.e-filter-item').not('[data-filter="__all"]').hide(); // Hide all except the default
    jQuery('.e-filter-item[data-filter="__all"]').on('click', function() {
        jQuery('.e-filter-item').not('[data-filter="__all"]').toggle(); 
        jQuery('.e-filter-item[data-filter="__all"]').text("Filter by Category").attr('aria-pressed', 'true');
    });

    // Handle category selection dynamically
    jQuery('.e-filter-item').on('click', function() {
          jQuery('.e-filter-item[data-filter="__all"]').text("Filter by Category").attr('aria-pressed', 'true');

        const filterValue = jQuery(this).data('filter');

        // Ensure it's a category button and not the default
        if (filterValue !== '__all') { 
            jQuery(this).hide();
            const selectedText = jQuery(this).text();
            jQuery('.e-filter-item[data-filter="__all"]').text(selectedText).attr('aria-pressed', 'true');
            // Hide all category buttons
            jQuery('.e-filter-item').not('[data-filter="__all"]').hide();
        }
    });

    // Close dropdown if clicking outside
    jQuery(document).on('click', function(event) {
        if (!jQuery(event.target).closest('.e-filter').length) {
            jQuery('.e-filter-item').not('[data-filter="__all"]').hide(); // Hide dropdown if clicked outside
        }
    });
});


jQuery(document).ready(function() {
    jQuery(".accordian-tab a").on("click", function() {
         const icon =jQuery(this).find(".icon");
         if (jQuery(this).hasClass("active")) {
            jQuery(this).removeClass("active");
            jQuery(this).siblings(".content").slideUp(200);
             icon.attr("src", "/wp-content/uploads/2024/09/plus-icon.svg");
         } else {
            jQuery(".accordian-tab a").removeClass("active");
            jQuery(".content").slideUp(200);
            jQuery(".icon").attr("src", "/wp-content/uploads/2024/09/plus-icon.svg");
             
            jQuery(this).addClass("active");
            jQuery(this).siblings(".content").slideDown(200);
             icon.attr("src", "/wp-content/uploads/2024/09/minus-black.svg");
         }
     });
 });


  // search box js
  // const dropdownToggle = document.getElementById('dropdownToggle');
  // const dropdownList = document.getElementById('dropdownList');
  // const dropdownInput = document.getElementById('dropdownInput');
  // const selectedValueInput = document.getElementById('selectedValue');

  // // Toggle dropdown visibility
  // dropdownToggle.addEventListener('click', function () {
  //     dropdownList.classList.toggle('show');
  // });

  // // Set the selected dropdown value
  // dropdownList.addEventListener('click', function (e) {
  //     if (e.target && e.target.matches("div[data-value]")) {
  //         dropdownInput.value = e.target.textContent;
  //         selectedValueInput.value = e.target.getAttribute("data-value");
  //         dropdownList.classList.remove('show');
  //     }
  // });


//   jQuery(document).ready(function() {
//   // Check if it's the homepage
//   if (window.location.pathname === '/' || window.location.pathname === '/') {
    
//     // Toggle dropdown visibility
//     jQuery('#dropdownToggle').on('click', function() {
//       jQuery('#dropdownList').toggleClass('show');
//     });

//     // Set the selected dropdown value
//     jQuery('#dropdownList').on('click', 'div[data-value]', function() {
//       var selectedText = jQuery(this).text();
//       var selectedValue = jQuery(this).data('value');
      
//       jQuery('#dropdownInput').val(selectedText);
//       jQuery('#selectedValue').val(selectedValue);
      
//       jQuery('#dropdownList').removeClass('show');
//     });
//   }
// });


  // Close dropdown if clicked outside
  document.addEventListener('click', function (e) {
      if (!dropdownList.contains(e.target) && !dropdownToggle.contains(e.target)) {
          dropdownList.classList.remove('show');
      }
  });
// lanaguge menu js
jQuery(document).ready(function(){
   jQuery('.togglemenu-btn').click(function(e){ 
    jQuery(this).parent().toggleClass('active');
   });
   jQuery('.mega_menu .service-sub-menu').click(function(e){ 
    jQuery('.dropdown-content').toggleClass('active');
   });
   jQuery('.dropdown-title .dropdown-icon').click(function(e){ 
    if(jQuery(this).parent().parent().hasClass('active')){
        jQuery('.dropdown-content .dropdown-group').removeClass('active');
        // jQuery(this).parent().parent().removeClass('active');
    }
    else{
        jQuery('.dropdown-content .dropdown-group').removeClass('active');
        jQuery(this).parent().parent().addClass('active');
    }
   });     
});
jQuery(document).ready(function(){
   jQuery('ul.language-menu li').click(function(e){
    jQuery('ul.language-menu li').removeClass('active');  
    jQuery(this).addClass('active');
   });
});
jQuery(document).ready(function(){
    jQuery('.open-btn').click(function(e){
        jQuery('.main-mobile-wrapper').toggleClass('active');
    });
    jQuery('.close-btn').click(function(e){
        jQuery('.main-mobile-wrapper').toggleClass('active');
    });
}); 
jQuery(document).ready(function(){
   jQuery('.language-wrapper').after().click(function(e){
    jQuery('.language-wrapper').toggleClass('open');
   });
});
   // search box js en


jQuery(window).scroll(function(){
  if (jQuery(window).scrollTop() >= 84) {
    jQuery('.elementor-location-header').addClass('sticky');
   }
   else {
    jQuery('.elementor-location-header').removeClass('sticky');
   }
});

// Show the first tab and hide the rest
jQuery('#tabs-nav li:first-child').addClass('active');
jQuery('.tab-content').hide();
jQuery('.tab-content:first').show();

// Click function
jQuery('#tabs-nav li').click(function(){
  jQuery('#tabs-nav li').removeClass('active');
  jQuery(this).addClass('active');
  jQuery('.tab-content').hide();
  
  var activeTab = jQuery(this).find('a').attr('href');
  jQuery(activeTab).fadeIn();
  return false;
});




 document.addEventListener('DOMContentLoaded', function() {
            // Handle dropdown toggle
            document.getElementById('dropdownToggle').addEventListener('click', function() {
                document.getElementById('dropdownList').classList.toggle('show');
            });

            // Handle selection of a dropdown option
            document.getElementById('dropdownList').addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('dropdown-item')) {
                    // Set the selected value in the input field
                    document.getElementById('dropdownInput').value = e.target.innerText;

                    // Set the selected post URL in the hidden input
                    document.getElementById('selectedPostUrl').value = e.target.getAttribute('data-url');

                    // Close the dropdown after selection
                    document.getElementById('dropdownList').classList.remove('show');
                }
            });

            // Redirect to selected post URL on search button click
            document.getElementById('searchButton').addEventListener('click', function() {
                var selectedUrl = document.getElementById('selectedPostUrl').value;
                if (selectedUrl) {
                    window.location.href = selectedUrl;
                } else {
                    alert("Please select a service from the dropdown.");
                }
            });
        });

// $("id-select2"). prop("disabled", true);

// jQuery(document).ready(function($) {
//     // Initialize the swiper
//     var swiper = new Swiper('.elementor-main-swiper', {
//         effect: 'fade', // Apply fade effect
//         fadeEffect: {
//             crossFade: true // Enable crossfade for smoother transitions
//         },
//         loop: true, // Enable looping for infinite scrolling
//         autoplay: {
//             delay: 5000, // Time between transitions in milliseconds (5 seconds)
//             disableOnInteraction: false // Keep autoplay even after user interaction
//         },
//         speed: 500, // Transition speed between slides
//         pagination: {
//             el: '.swiper-pagination', // Pagination element
//             clickable: true // Allow pagination bullets to be clickable
//         },
//         navigation: {
//             nextEl: '.elementor-swiper-button-next', // Navigation button for next
//             prevEl: '.elementor-swiper-button-prev' // Navigation button for previous
//         }
//     });
// });



jQuery(document).ready(function() {
    // Add a click event listener to the button
    jQuery('#toggleButton').click(function() {
        // Toggle the 'active' class on the div
        jQuery('.dropdown-content').addClass('active');
    });
    jQuery('#close-button').click(function() {
        // Toggle the 'active' class on the div
        jQuery('.dropdown-content').removeClass('active');
    });
});