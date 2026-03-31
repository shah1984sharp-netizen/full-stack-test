$(document).ready(function () {

    let currentIndex = 0;

    function showSlide(index) {

        let slides = $(".slide");

        if (index >= slides.length)
            currentIndex = 0;

        if (index < 0)
            currentIndex = slides.length - 1;

        slides.hide();

        slides.eq(currentIndex).show();

        let image = slides.eq(currentIndex).data("image");

        $("#mainImage").attr("src", "uploads/" + image);
    }

    $(".next").click(function () {
        currentIndex++;
        showSlide(currentIndex);
    });

    $(".prev").click(function () {
        currentIndex--;
        showSlide(currentIndex);
    });

    $(".tab-item").click(function () {

        $(".tab-item").removeClass("active");
        $(this).addClass("active");

        let tabId = $(this).data("id");

        $(".slide").hide();

        $(".tab-" + tabId).first().show();

        currentIndex = 0;

        let image = $(".tab-" + tabId).first().data("image");

        $("#mainImage").attr("src", "uploads/" + image);
    });

    showSlide(0);
});