'use strict';

const pkg = require('./package.json');

// SCSS

var postcss      = require('gulp-postcss');
var gulp         = require('gulp');
var sass         = require('gulp-sass');
var sourcemaps   = require('gulp-sourcemaps');
var autoprefixer = require('autoprefixer');
var connect      = require('gulp-connect-php');
var clean        = require('gulp-clean');
var browserSync  = require('browser-sync').create();
var flog         = require('fancy-log');

// JS

const buffer       = require('gulp-buffer');
const uglify       = require('gulp-uglify');
const tap          = require('gulp-tap');
const browserify   = require('browserify');
const babel        = require('babelify');
const concat       = require('gulp-concat');
const exec         = require('child_process').exec;

var svgSprite = require("gulp-svg-sprites");
 
gulp.task('sprites', function () {
    return gulp.src( pkg.paths.src.svg + '/*.svg')
        .pipe(svgSprite({
            baseSize: 16,
            preview: false,
            cssFile: pkg.paths.src.scss + "modules/_icons.scss",
            svg: {
                sprite: pkg.paths.dist.svg + "svg.svg"
            }
        }))
        .pipe(gulp.dest( './' ));
});


gulp.task('sass', function () {
    flog("-> Compiling scss:");
    gulp.src( pkg.paths.src.scss + '**/*.scss' )
    .pipe(sass({sourcemap: false, outputStyle: 'expanded', trace: false}).on('error', sass.logError ) )
    .pipe(postcss([ autoprefixer({ browsers: ['last 4 versions'] }) ]))
    .pipe( gulp.dest(pkg.paths.dist.css) )
    .pipe(browserSync.stream());
});

gulp.task('watch', function () {
  gulp.watch( pkg.paths.src.scss + '/**/*.scss' , ['sass', 'js']);
  gulp.watch( pkg.paths.src.js + '/js/**/*.js' , ['sass', 'js']);
});

gulp.task('js', () => {
  return gulp.src( pkg.paths.src.js+ '**/*.js', { read: false })
    .pipe(tap((file) => {
      file.contents = browserify(file.path, {
        debug: true
      }).transform(babel, {
        presets: [ 'es2015' ]
      }).bundle();
    }))
    .pipe(buffer())
    //.pipe(sourcemaps.init({ loadMaps: true }))
    //.pipe(uglify())
    //.pipe(sourcemaps.write('./'))
    //.pipe(concat( pkg.nameclean + '.js' ))
    .pipe(gulp.dest( pkg.paths.dist.js ));
});


gulp.task('publish', function (cb) {
})

gulp.task('default', ['sass:watch', 'serve'] );