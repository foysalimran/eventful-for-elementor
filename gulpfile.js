// Load plugins
const gulp = require("gulp");
const plumber = require("gulp-plumber");
const sass = require("gulp-sass")(require("sass"));
const notify = require("gulp-notify");
const wpPot = require("gulp-wp-pot");
const clean = require("gulp-clean");
const rename = require("gulp-rename");
const sourcemaps = require("gulp-sourcemaps");
const zip = require("gulp-zip");
const cleanCSS = require("gulp-clean-css");
const uglify = require("gulp-uglify");
const package = require("./package.json");
const rtlcss = require('gulp-rtlcss');

// Paths
const paths = {
  scss: {
    src: "src/Frontend/assets/css/**/*.css",
    dest: "src/Frontend/assets/css/",
  },
  adminCss: {
    src: "src/Admin/HelpPage/assets/css/**/*.css",
    dest: "src/Admin/HelpPage/assets/css/",
  },
  js: {
    src: "src/Frontend/assets/js/**/*.js",
    dest: "src/Frontend/assets/js/",
  },
  adminJS: {
    src: "src/Admin/HelpPage/assets/js/**/*.js",
    dest: "src/Admin/HelpPage/assets/js/",
  },
};

// Error handler
const onError = function (err) {
  notify.onError({
    title: "Gulp",
    subtitle: "Failure!",
    message: "Error: <%= error.message %>",
    sound: "Basso",
  })(err);
  this.emit("end");
};

// Generate .pot file
gulp.task("makepot", function () {
  return (
    gulp
      .src("**/*.php")
      .pipe(
        plumber({
          errorHandler: onError,
        })
      )
      .pipe(
        wpPot({
          domain: "eventful-for-elementor",
          package: "Eventful for Elementor",
        })
      )
      // Change Plugin File Name
      .pipe(gulp.dest("languages/eventful-for-elementor.pot"))
  );
});

gulp.task('rtl', function () {
	// eventful.main.css and the per-widget / pre-made files split from it in 2.3.0.
	return gulp.src(['src/Frontend/assets/css/eventful.*.css', '!src/Frontend/assets/css/*-rtl.css', '!src/Frontend/assets/css/*.min.css'])
		.pipe(rtlcss())
    .pipe(rename({ suffix: '-rtl' }))
		.pipe(gulp.dest('src/Frontend/assets/css'));
});

// Clean zip and build directories
gulp.task("clean-zip", function () {
  return gulp
    .src("./*.zip", {
      read: false,
      allowEmpty: true,
    })
    .pipe(clean());
});

gulp.task("clean-build", function () {
  return gulp
    .src("./build", {
      read: false,
      allowEmpty: true,
    })
    .pipe(clean());
});

// Copy files to build directory
gulp.task("copy", function () {
  return gulp
    .src([
      "./**/*.*",
      "!./build/**",
      "!src/Frontend/assets/**/*.map",
      "!src/Frontend/assets/react/**",
      "!src/Frontend/assets/scss/**",
      "!src/Admin/Framework/assets/scss/**",
      "!src/Frontend/assets/sass/**",
      "!src/Frontend/assets/.sass-cache",
      "!./node_modules/**",
      "!./v2-library/**",
      "!./test/**",
      "!./.docz/**",
      "!./**/*.zip",
      "!.github",
      "!.vscode",
      "!./readme.md",
      "!.DS_Store",
      "!./**/.DS_Store",
      "!./**/.gitignore",
      "!./LICENSE.txt",
      "!./RELEASING.md",
      "!./*.lock",
      "!./*.js",
      "!./*.json",
      "!yarn-error.log",
      "!bin/**",
      "!tests/**",
      "!.env",
      "!vendor/bin/**",
      "!vendor/doctrine/**",
      "!vendor/myclabs/**",
      "!vendor/nikic/**",
      "!vendor/phar-io/**",
      "!vendor/phpdocumentor/**",
      "!vendor/phpspec/**",
      "!vendor/phpunit/**",
      "!vendor/sebastian/**",
      "!vendor/theseer/**",
      "!vendor/webmozart/**",
      "!vendor/yoast/**",
      "!vendor/dealerdirect/**",
      "!vendor/phpcsstandards/**",
      "!vendor/squizlabs/**",
      "!vendor/wp-coding-standards/**",
      "!.phpunit.result.cache",
      "!.travis.yml",
      "!phpunit.xml.dist",
      "!phpunit.xml",
      "!phpcs.xml",
      "!phpcs.xml.dist",
      "!src/Frontend/blocks/src/**",
      "!src/Frontend/blocks/node_modules/**",
      "!src/Frontend/blocks/package.json",
      "!src/Frontend/blocks/yarn.lock",
      "!src/Frontend/blocks/package-lock.json",
      "composer.json",
    ])
    .pipe(gulp.dest("build/eventful-for-elementor/"));
});

// Create a zip file
gulp.task("make-zip", function () {
  return gulp
    .src("./build/**/*.*")
    .pipe(zip(`eventful-for-elementor-v${package.version}.zip`))
    .pipe(gulp.dest("./"));
});
// Clean only minified JavaScript files
gulp.task("cleanMinifiedCSS", function () {
  return gulp
    .src(`${paths.scss.dest}/*.min.css`, { read: false, allowEmpty: true })
    .pipe(clean());
});
gulp.task("cleanMinifiedAdminCSS", function () {
  return gulp
    .src(`${paths.adminCss.dest}/*.min.css`, { read: false, allowEmpty: true })
    .pipe(clean());
});

// Clean only minified JavaScript files
gulp.task("cleanMinifiedJs", function () {
  return gulp
    .src(`${paths.js.dest}/*.min.js`, { read: false, allowEmpty: true })
    .pipe(clean());
});
gulp.task("cleanMinifiedAdminJs", function () {
  return gulp
    .src(`${paths.adminJS.dest}/*.min.js`, { read: false, allowEmpty: true })
    .pipe(clean());
});
// Minify CSS
gulp.task("minify-css", function () {
  return gulp
    .src(paths.scss.src)
    .pipe(sass().on("error", sass.logError))
    .pipe(cleanCSS())
    .pipe(rename({ suffix: ".min" }))
    .pipe(gulp.dest(paths.scss.dest));
});
gulp.task("admin-minify-css", function () {
  return gulp
    .src(paths.adminCss.src)
    .pipe(sass().on("error", sass.logError))
    .pipe(cleanCSS())
    .pipe(rename({ suffix: ".min" }))
    .pipe(gulp.dest(paths.adminCss.dest));
});

// Minify JS
gulp.task("minify-js", function () {
  return gulp
    .src(paths.js.src)
    .pipe(uglify())
    .pipe(rename({ suffix: ".min" }))
    .pipe(gulp.dest(paths.js.dest));
});
gulp.task("admin-minify-js", function () {
  return gulp
    .src(paths.adminJS.src)
    .pipe(uglify())
    .pipe(rename({ suffix: ".min" }))
    .pipe(gulp.dest(paths.adminJS.dest));
});

// Watch for changes
gulp.task("watch", function () {
  gulp.watch(paths.scss.src, gulp.series("cleanMinifiedCSS", "admin-minify-css"));
  gulp.watch(paths.adminCss.src, gulp.series("cleanMinifiedAdminCSS", "minify-css"));
  gulp.watch(paths.js.src, gulp.series("cleanMinifiedJs", "admin-minify-js"));
  gulp.watch(paths.adminJS.src, gulp.series("cleanMinifiedAdminJs", "minify-js"));
  gulp.watch(paths.scss.src, gulp.series(...task_keys));
});

// Export tasks
exports.default = gulp.series(
  "clean-zip",
  "clean-build",
  "cleanMinifiedCSS",
  "cleanMinifiedAdminCSS",
  "minify-css",
  "admin-minify-css",
  "cleanMinifiedJs",
  "cleanMinifiedAdminJs",
  "admin-minify-js",
  "minify-js",
  "makepot",
  "rtl",
  "copy",
  "make-zip"
);

exports.minifyCss = gulp.series("cleanMinifiedCSS", "minify-css");
exports.minifyAdminCss = gulp.series("cleanMinifiedAdminCSS", "admin-minify-css");
exports.minifyJs = gulp.series("cleanMinifiedJs", "minify-js");
exports.minifyAdminJs = gulp.series("cleanMinifiedAdminJs", "admin-minify-js");
exports.watch = gulp.series("watch");