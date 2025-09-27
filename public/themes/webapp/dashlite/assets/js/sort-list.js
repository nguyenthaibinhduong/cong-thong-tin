jQuery(document).ready(function () {
  var el = jQuery(".thumbnailmultiple");
  var _el = null;
  el.each((key, element) => {
    _el = element;
  });

  console.log(el);

  var sortable = new Sortable(_el ??  el, {
    onChange: function (evt) {
      var imageUrls = [];
      $(".thumbnailmultiple")
        .find("img")
        .each(function () {
          var src = $(this).attr("src");
          imageUrls.push(src);
        });
      var cleanedUrls = imageUrls.map(function (url) {
        return url.replace(/^\//, "");
      });
      var jsonValue = JSON.stringify(cleanedUrls);

      var $input = $(".sort-gallery .mediafilename");

      $input.val(jsonValue);
    },
  });
});
