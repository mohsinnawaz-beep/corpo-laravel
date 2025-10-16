const dotenvExpand = require('dotenv-expand');
const glob = require('glob');
const path = require('path');
const ReplaceInFileWebpackPlugin = require('replace-in-file-webpack-plugin');
const CopyWebpackPlugin = require('copy-webpack-plugin');
const rimraf = require('rimraf');
dotenvExpand(require('dotenv').config({ path: '../../.env' }));
const webpack = require('webpack');

const mix = require('laravel-mix');
require('laravel-mix-merge-manifest');

mix.setPublicPath('../../public').mergeManifest();
if (mix.inProduction()) {
    mix.version();
}

const currentModule = path.basename(process.cwd()).toLowerCase();

/** Default */
mix.js(__dirname + '/Resources/assets/js/app.js', currentModule + '/js')
    .scripts(__dirname + '/Resources/js/config.js', '../../public/'+ currentModule +'/js/config.js')
    .copy(__dirname + '/Resources/assets/js/ajax-request.js', '../../public/'+ currentModule +'/js/ajax-request.js')
    .scripts(__dirname + '/Resources/assets/js/common.js', '../../public/'+ currentModule +'/js/common.js')
    .scripts(__dirname +  '/Resources/assets/js/intl-tel-input-utils.js', '../../public/'+ currentModule+'/js/intl-tel-input-utils.js')
    .sass( __dirname + '/Resources/assets/sass/app.scss', currentModule + '/css');

// 3rd party plugins css/js */
mix.sass(__dirname + '/Resources/plugins/plugins.scss', currentModule + '/plugins/global/plugins.bundle.css').then(() => {
    /** remove unused preprocessed fonts folder */
    rimraf(path.resolve('../../public/' + currentModule + '/fonts'), () => {});
    rimraf(path.resolve('../../public/' + currentModule + '/images'), () => {});
}).sourceMaps(!mix.inProduction())
    .options({processCssUrls: false}).js([__dirname + '/Resources/plugins/plugins.js'], currentModule + '/plugins/global/plugins.bundle.js');

/** Metronic css/js */
mix.sass(__dirname + '/Resources/metronic/sass/style.scss', currentModule + '/css/style.bundle.css', {
    sassOptions: {includePaths: [__dirname + '/node_modules']},
})
    .options({processCssUrls: false})
    .js(__dirname + '/Resources/js/scripts.js', currentModule + '/js/scripts.bundle.js');

/** Custom 3rd party plugins */
(glob.sync('Resources/plugins/custom/**/*.js') || []).forEach(file => {
    mix.js(file, currentModule + `/${file.replace('Resources/plugins', '/plugins').replace('.js', '.bundle.js')}`);
});
(glob.sync('Resources/plugins/custom/**/*.scss') || []).forEach(file => {
    mix.sass(file, currentModule + `/${file.replace('Resources/plugins', '/plugins').replace('.scss', '.bundle.css')}`);
});

/** Metronic css pages (single page use) */
(glob.sync('Resources/metronic/sass/pages/**/!(_)*.scss') || []).forEach(file => {
    file = file.replace(/[\\\/]+/g, '/');
    mix.sass(file, file.replace('Resources/metronic/sass', currentModule + '/css').replace(/\.scss$/, '.css'));
});

/** Metronic js pages (single page use) */
(glob.sync('Resources/metronic/js/pages/**/*.js') || []).forEach(file => {
    mix.js(file, currentModule + `/${file.replace('Resources/metronic/', '')}`);
});

/** Metronic media */
mix.copyDirectory(__dirname + '/Resources/metronic/media', '../../public/'+ currentModule +'/media');

/** Metronic theme */
(glob.sync('Resources/metronic/sass/themes/**/!(_)*.scss') || []).forEach(file => {
    file = file.replace(/[\\\/]+/g, '/');
    mix.sass(file, file.replace('Resources/metronic/sass', currentModule + '/css').replace(/\.scss$/, '.css'));
});

/** Webpack Configuration */
mix.webpackConfig({
    resolve: {
        alias: {
            'jquery': path.resolve(__dirname, 'node_modules/jquery/src/jquery'),
            'jQuery': path.resolve(__dirname, 'node_modules/jquery/src/jquery')
        }
    },
    plugins: [
        new ReplaceInFileWebpackPlugin([
            {
                dir: path.resolve(`../../public/${currentModule}/plugins/global`),
                test: /\.css$/,
                rules: [
                    { search: /url\((\.\.\/)?webfonts\/(fa-.*?)"?\)/g, replace: 'url(./fonts/@fortawesome/$2)' },
                    { search: /url\(("?\.\/)?font\/(Flaticon\..*?)"?\)/g, replace: 'url(./fonts/flaticon/$2)' },
                    { search: /url\(("?\.\/)?font\/(Flaticon2\..*?)"?\)/g, replace: 'url(./fonts/flaticon2/$2)' },
                    { search: /url\(("?\.\/)?(Ki\..*?)"?\)/g, replace: 'url(./fonts/keenthemes-icons/$2)' },
                    { search: /url\(("?\.\.\/)?fonts\/(la-.*?)"?\)/g, replace: 'url(./fonts/line-awesome/$2)' },
                    { search: /url\(("?\.\.\/)?font\/(socicon\..*?)"?\)/g, replace: 'url(./fonts/socicon/$2)' },
                    { search: /url\(("?\.\.\/)?fonts\/(lg\..*?)"?\)/g, replace: 'url(./fonts/lightgallery/$2)' },
                    { search: /url\(("?\.\.\/)?img\/(loading.gif)"?\)/g, replace: 'url(./img/lightgallery/$2)' }
                ]
            }
        ]),
        new CopyWebpackPlugin({
            patterns: [
                { from: path.resolve(__dirname, 'node_modules/tinymce/skins'), to: `../public/${currentModule}/plugins/custom/tinymce/skins`},
                { from: path.resolve(__dirname, 'node_modules/tinymce/icons'), to: `../public/${currentModule}/plugins/custom/tinymce/icons` },
                { from: path.resolve(__dirname, 'node_modules/tinymce/plugins'), to: `../public/${currentModule}/plugins/custom/tinymce/plugins` },
                { from: path.resolve(__dirname, 'node_modules/tinymce/models'), to: `../public/${currentModule}/plugins/custom/tinymce/models` },
                { from: path.resolve(__dirname, 'node_modules/tinymce/themes'), to: `../public/${currentModule}/plugins/custom/tinymce/themes` },
            ]
        })
    ]
});

/** Webpack.mix does not copy fonts, manually copy */
(glob.sync('Resources/metronic/plugins/**/*.+(woff|woff2|eot|ttf)') || []).forEach(file => {
    var folder = file.match(/Resources\/metronic\/plugins\/(.*?)\//)[1];
    mix.copy(file, `../../public/` + currentModule + `/plugins/global/fonts/${folder}/${path.basename(file)}`);
});
(glob.sync('node_modules/+(@fortawesome|socicon|line-awesome)/**/*.+(woff|woff2|eot|ttf)') || []).forEach(file => {
    var folder = file.match(/node_modules\/(.*?)\//)[1];
    mix.copy(file, `../../public/` + currentModule + `/plugins/global/fonts/${folder}/${path.basename(file)}`);
});

/** Copy over fonts for lightgallery */
(glob.sync('node_modules/+(lightgallery)/**/*.+(svg|woff|woff2|eot|ttf)') || []).forEach(file => {
    var folder = file.match(/node_modules\/(.*?)\//)[1];
    mix.copy(file, `../../public/` + currentModule + `/plugins/global/fonts/${folder}/${path.basename(file)}`);
});

/** Copy over images for lightgallery */
(glob.sync('node_modules/+(lightgallery)/**/*.+(jpg|jpeg|png|gif|svg)') || []).forEach(file => {
    var folder = file.match(/node_modules\/(.*?)\//)[1];
    mix.copy(file, `../../public/` + currentModule + `/plugins/global/img/${folder}/${path.basename(file)}`);
});
glob.sync('node_modules/+(intl-tel-input)/**/*.+(jpg|jpeg|png|gif|svg)').forEach(file => {
    const folder = file.match(/node_modules\/(.*?)\//)[1];
    mix.copy(file, `../../public/` + currentModule+ `/plugins/global/img/${folder}/${path.basename(file)}`);
});

/** Optional: Import datatables.net */
mix.scripts([
    'node_modules/datatables.net/js/jquery.dataTables.js',
    'node_modules/datatables.net-bs4/js/dataTables.bootstrap4.js',
    'node_modules/datatables.net-autofill/js/dataTables.autoFill.min.js',
    'node_modules/datatables.net-autofill-bs4/js/autoFill.bootstrap4.min.js',
    'node_modules/jszip/dist/jszip.min.js',
    'node_modules/pdfmake/build/pdfmake.min.js',
    'node_modules/pdfmake/build/vfs_fonts.js',
    'node_modules/datatables.net-buttons/js/dataTables.buttons.min.js',
    'node_modules/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js',
    'node_modules/datatables.net-buttons/js/buttons.colVis.js',
    'node_modules/datatables.net-buttons/js/buttons.flash.js',
    'node_modules/datatables.net-buttons/js/buttons.html5.js',
    'node_modules/datatables.net-buttons/js/buttons.print.js',
    'node_modules/datatables.net-colreorder/js/dataTables.colReorder.min.js',
    'node_modules/datatables.net-fixedcolumns/js/dataTables.fixedColumns.min.js',
    'node_modules/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js',
    'node_modules/datatables.net-keytable/js/dataTables.keyTable.min.js',
    'node_modules/datatables.net-responsive/js/dataTables.responsive.min.js',
    'node_modules/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js',
    'node_modules/datatables.net-rowgroup/js/dataTables.rowGroup.min.js',
    'node_modules/datatables.net-rowreorder/js/dataTables.rowReorder.min.js',
    'node_modules/datatables.net-scroller/js/dataTables.scroller.min.js',
    'node_modules/datatables.net-select/js/dataTables.select.min.js',
], '../../public/' + currentModule + '/plugins/custom/datatables/datatables.bundle.js');
mix.styles([
    'node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css',
    'node_modules/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css',
    'node_modules/datatables.net-autofill-bs4/css/autoFill.bootstrap4.min.css',
    'node_modules/datatables.net-colreorder-bs4/css/colReorder.bootstrap4.min.css',
    'node_modules/datatables.net-fixedcolumns-bs4/css/fixedColumns.bootstrap4.min.css',
    'node_modules/datatables.net-fixedheader-bs4/css/fixedHeader.bootstrap4.min.css',
    'node_modules/datatables.net-keytable-bs4/css/keyTable.bootstrap4.min.css',
    'node_modules/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css',
    'node_modules/datatables.net-rowgroup-bs4/css/rowGroup.bootstrap4.min.css',
    'node_modules/datatables.net-rowreorder-bs4/css/rowReorder.bootstrap4.min.css',
    'node_modules/datatables.net-scroller-bs4/css/scroller.bootstrap4.min.css',
    'node_modules/datatables.net-select-bs4/css/select.bootstrap4.min.css',
], '../../public/' + currentModule + '/plugins/custom/datatables/datatables.bundle.css');
