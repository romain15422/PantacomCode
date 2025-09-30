// npm install --save-dev gulp gulp-concat gulp-rename gulp-uglify gulp-uglifycss

var gulp = require('gulp');
var gulp_concat = require('gulp-concat');
var gulp_rename = require('gulp-rename');
var gulp_uglify = require('gulp-uglify');
var uglifycss = require('gulp-uglifycss');

var notify = require("gulp-notify");


var destDir = './../site/assets/dist/';
var tempDir = './temp/';
var assetsDir = './../site/assets/';

//To concat and Uglify All JS
gulp.task('js-uglify', function(){
    return gulp.src([
      assetsDir + 'vendor/bootstrap/js/popper.min.js',
      assetsDir + 'vendor/bootstrap/js/bootstrap.min.js',
      assetsDir + 'vendor/owl-carousel/owl.carousel.min.js',
      assetsDir + 'js/plugins-1.4.js',
      assetsDir + 'vendor/mmenu-js/dist/mmenu.polyfills.js',
      assetsDir + 'vendor/mmenu-js/dist/mmenu.js',
      // assetsDir + 'vendor/ckeditor/ckeditor.js',
      // assetsDir + 'vendor/ckeditor/lang/fr.js',
      assetsDir + 'vendor/qTip2/dist/jquery.qtip.min.js',
      assetsDir + 'vendor/ion.rangeSlider/js/ion.rangeSlider.min.js',
      assetsDir + 'vendor/touchspin/jquery.bootstrap-touchspin.min.js',
      assetsDir + 'vendor/jQuery-Mask-Plugin/dist/jquery.mask.js',
      assetsDir + 'vendor/Readmore.js/dist/readmore.js',
      assetsDir + 'vendor/jquery.exitintent/jquery.exitintent.min.js',
      assetsDir + 'vendor/jquery.sparkline.min.js',
      assetsDir + 'js/pantacom.js',
      assetsDir + 'js/script.js'
    ])
    .pipe(gulp_concat('concat.js'))
    .pipe(gulp.dest(tempDir))
    .pipe(gulp_rename('pantacom.all.min.js'))
    .pipe(gulp_uglify())
    .pipe(gulp.dest(destDir))
    .pipe(notify("End JS"));
});

//To Concat and Uglify all CSS
gulp.task('css-uglify', function () {
  return gulp.src([
    // './vendor/font-icons/css/font-icons.min.css',
    assetsDir + '/vendor/bootstrap/css/bootstrap.min.css',
    assetsDir + '/css/style.css',
    assetsDir + '/css/style.min.css',
    assetsDir + '/vendor/owl-carousel/owl.carousel.min.css',
    assetsDir + '/css/plugins-1.4.css',
    assetsDir + '/css/colors/bayoux.min.css',
    assetsDir + '/vendor/mmenu-js/dist/mmenu.css',
    assetsDir + '/vendor/qTip2/dist/jquery.qtip.min.css',
    assetsDir + '/vendor/ion.rangeSlider/css/ion.rangeSlider.min.css',
    assetsDir + '/css/style-pantacom.css'
  ])
  .pipe(gulp_concat('concat.css'))
  .pipe(gulp.dest(tempDir))
  .pipe(gulp_rename('pantacom.all.min.css'))
  .pipe(uglifycss({
    "maxLineLen": 80,
    "uglyComments": true
  }))
  .pipe(gulp.dest(destDir))
  .pipe(notify("End CSS"));
});


gulp.task('default', gulp.series('css-uglify', 'js-uglify'));

gulp.watch(assetsDir + '**/*.css', gulp.series('css-uglify'));
gulp.watch(assetsDir + '**/*.js', gulp.series('js-uglify'));
