
(function ($) {
    "use strict";
    $(document).ready(function () {
        $("#listingAuthorContctBtn").on('click', function (e) {
            e.preventDefault();
            // project demo mode check
            var isDemo = "0"
            var demoNotify = "You can change nothing in demo mode!"
            if (isDemo == 0) {
                toastr.error(demoNotify);
                return;
            }
            // end

            $("#listcontact-spinner").removeClass('d-none')
            $("#listingAuthorContctBtn").addClass('custom-opacity')
            $("#listingAuthorContctBtn").attr('disabled', true);
            $("#listingAuthorContctBtn").removeClass('site-btn-effect')

            $.ajax({
                url: "https://demo.websolutionus.com/findestate/user-contact-message",
                type: "post",
                data: $('#listingAuthContactForm').serialize(),
                success: function (response) {
                    if (response.success) {
                        $("#listingAuthContactForm").trigger("reset");
                        toastr.success(response.success)
                        $("#listcontact-spinner").addClass('d-none')
                        $("#listingAuthorContctBtn").removeClass('custom-opacity')
                        $("#listingAuthorContctBtn").attr('disabled', false);
                        $("#listingAuthorContctBtn").addClass('site-btn-effect')
                    }
                    if (response.error) {
                        toastr.error(response.error)
                        $("#listcontact-spinner").addClass('d-none')
                        $("#listingAuthorContctBtn").removeClass('custom-opacity')
                        $("#listingAuthorContctBtn").attr('disabled', false);
                        $("#listingAuthorContctBtn").addClass('site-btn-effect')

                    }
                },
                error: function (response) {
                    if (response.responseJSON.errors.name) {
                        $("#listcontact-spinner").addClass('d-none')
                        $("#listingAuthorContctBtn").removeClass('custom-opacity')
                        $("#listingAuthorContctBtn").attr('disabled', false);
                        $("#listingAuthorContctBtn").addClass('site-btn-effect')

                        toastr.error(response.responseJSON.errors.name[0])

                    }

                    if (response.responseJSON.errors.email) {
                        toastr.error(response.responseJSON.errors.email[0])
                        $("#listcontact-spinner").addClass('d-none')
                        $("#listingAuthorContctBtn").removeClass('custom-opacity')
                        $("#listingAuthorContctBtn").attr('disabled', false);
                        $("#listingAuthorContctBtn").addClass('site-btn-effect')

                    }

                    if (response.responseJSON.errors.phone) {
                        toastr.error(response.responseJSON.errors.phone[0])
                        $("#listcontact-spinner").addClass('d-none')
                        $("#listingAuthorContctBtn").removeClass('custom-opacity')
                        $("#listingAuthorContctBtn").attr('disabled', false);
                        $("#listingAuthorContctBtn").addClass('site-btn-effect')
                    }

                    if (response.responseJSON.errors.subject) {
                        toastr.error(response.responseJSON.errors.subject[0])
                        $("#listcontact-spinner").addClass('d-none')
                        $("#listingAuthorContctBtn").removeClass('custom-opacity')
                        $("#listingAuthorContctBtn").attr('disabled', false);
                        $("#listingAuthorContctBtn").addClass('site-btn-effect')
                    }

                    if (response.responseJSON.errors.message) {
                        toastr.error(response.responseJSON.errors.message[0])
                        $("#listcontact-spinner").addClass('d-none')
                        $("#listingAuthorContctBtn").removeClass('custom-opacity')
                        $("#listingAuthorContctBtn").attr('disabled', false);
                        $("#listingAuthorContctBtn").addClass('site-btn-effect')
                    } else {
                        toastr.error('Please Complete the recaptcha to submit the form')
                        $("#listcontact-spinner").addClass('d-none')
                        $("#listingAuthorContctBtn").removeClass('custom-opacity')
                        $("#listingAuthorContctBtn").attr('disabled', false);
                        $("#listingAuthorContctBtn").addClass('site-btn-effect')
                    }

                    if (response.responseJSON.errors.g - recaptcha) {
                        toastr.error('Please Complete the recaptcha to submit the form')
                        $("#listcontact-spinner").addClass('d-none')
                        $("#listingAuthorContctBtn").removeClass('custom-opacity')
                        $("#listingAuthorContctBtn").attr('disabled', false);
                        $("#listingAuthorContctBtn").addClass('site-btn-effect')
                    }


                }

            });


        })
    });

})(jQuery);


function serviceReview(rating) {

    $("#service_rating").val(rating);
    $(".service_rat").each(function () {
        var service_rat = $(this).data('service_rating')
        if (service_rat > rating) {
            $(this).removeClass('fas fa-star').addClass('fal fa-star');
        } else {
            $(this).removeClass('fal fa-star').addClass('fas fa-star');
        }
    })

    var service_rating = $("#service_rating").val();
    var location_rating = $("#location_rating").val();
    var money_rating = $("#money_rating").val();
    var clean_rating = $("#clean_rating").val();
    var avg = (service_rating * 1) + (location_rating * 1) + (money_rating * 1) + (clean_rating * 1);
    avg = avg / 4;
    $("#avarage_rating").val(avg);
    $("#avg_rating").text(avg)
}

function locationReview(rating) {

    $("#location_rating").val(rating);
    $(".location_rat").each(function () {
        var location_rat = $(this).data('location_rating')
        if (location_rat > rating) {
            $(this).removeClass('fas fa-star').addClass('fal fa-star');
        } else {
            $(this).removeClass('fal fa-star').addClass('fas fa-star');
        }

    })


    var service_rating = $("#service_rating").val();
    var location_rating = $("#location_rating").val();
    var money_rating = $("#money_rating").val();
    var clean_rating = $("#clean_rating").val();
    var avg = (service_rating * 1) + (location_rating * 1) + (money_rating * 1) + (clean_rating * 1);
    avg = avg / 4;
    $("#avarage_rating").val(avg);
    $("#avg_rating").text(avg)

}

function moneyReview(rating) {
    $("#money_rating").val(rating);
    $(".money_rat").each(function () {
        var money_rat = $(this).data('money_rating')
        if (money_rat > rating) {
            $(this).removeClass('fas fa-star').addClass('fal fa-star');
        } else {
            $(this).removeClass('fal fa-star').addClass('fas fa-star');
        }

    })

    var service_rating = $("#service_rating").val();
    var location_rating = $("#location_rating").val();
    var money_rating = $("#money_rating").val();
    var clean_rating = $("#clean_rating").val();
    var avg = (service_rating * 1) + (location_rating * 1) + (money_rating * 1) + (clean_rating * 1);
    avg = avg / 4;
    $("#avarage_rating").val(avg);
    $("#avg_rating").text(avg)

}

function cleanReview(rating) {

    $("#clean_rating").val(rating);
    $(".clean_rat").each(function () {
        var clean_rat = $(this).data('clean_rating')
        if (clean_rat > rating) {
            $(this).removeClass('fas fa-star').addClass('fal fa-star');
        } else {
            $(this).removeClass('fal fa-star').addClass('fas fa-star');
        }

    })
    var service_rating = $("#service_rating").val();
    var location_rating = $("#location_rating").val();
    var money_rating = $("#money_rating").val();
    var clean_rating = $("#clean_rating").val();
    var avg = (service_rating * 1) + (location_rating * 1) + (money_rating * 1) + (clean_rating * 1);
    avg = avg / 4;
    $("#avarage_rating").val(avg);
    $("#avg_rating").text(avg)
}
