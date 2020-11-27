<script>
$(document).ready(function() {
var bgImages = [
  'img/index/img01.jpg',
  'img/index/img02.jpg',
  'img/index/img03.jpg'
];
var randBg = bgImages[Math.floor(Math.random() * bgImages.length)];
$('.bg-slider').css('background-image', 'url(' + randBg + ')');
});
</script>