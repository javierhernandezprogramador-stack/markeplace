/*import {src, dest, watch, series} from 'gulp';

import * as dartSass from 'sass'
import gulpSass from 'gulp-sass'

import terser from 'gulp-terser';//para mimificar el js

//Importaciones requeridas para convertir imagenes

import fs from 'fs'
import { glob } from 'glob'
import sharp from 'sharp'


//Fin de la conversiones de imagenes

const sass = gulpSass(dartSass);

export function css( done ) {
    src('src/scss/app.scss', {sourcemaps: true})
    .pipe(sass().on('error', sass.logError) )
    .pipe( dest('build/css', {sourcemaps: true}) )

    done()
}

export function js( done ) {
    src('src/js/app.js')
        .pipe(terser())
        .pipe( dest('build/js') )

    done()
}

//Codigo para convertir imagenes
*/
// export async function imagenes(done) {
//     const srcDir = './src/img';
//     const buildDir = './build/img';
//     //const images =  await glob('./src/img/**/*')

//     images.forEach(file => {
//         const relativePath = path.relative(srcDir, path.dirname(file));
//         const outputSubDir = path.join(buildDir, relativePath);
//         procesarImagenes(file, outputSubDir);
//     });
//     done();
// }

// function procesarImagenes(file, outputSubDir) {
//     if (!fs.existsSync(outputSubDir)) {
//         fs.mkdirSync(outputSubDir, { recursive: true })
//     }
//     const baseName = path.basename(file, path.extname(file))
//     const extName = path.extname(file)

//     if (extName.toLowerCase() === '.svg') {
//         const outputFile = path.join(outputSubDir, `${baseName}${extName}`);
//         fs.copyFileSync(file, outputFile);
//     } else {
//         const outputFile = path.join(outputSubDir, `${baseName}${extName}`);
//         const outputFileWebp = path.join(outputSubDir, `${baseName}.webp`);
//         const outputFileAvif = path.join(outputSubDir, `${baseName}.avif`);
//         const options = { quality: 80 };

//         sharp(file).jpeg(options).toFile(outputFile);
//         sharp(file).webp(options).toFile(outputFileWebp);
//         sharp(file).avif().toFile(outputFileAvif);
//     }
// }

// //Fin de codigo para convertir imagenes

// export function dev() {
//     watch('src/scss/**/*.scss', css);
//     watch('src/js/**/*.js', js);
//     watch('src/img/**/*.{png,jpg}', imagenes)
// }

// export default series (js, css, imagenes, dev);

import path from 'path'

//Importacions requeridas para imagenes
import fs from 'fs'
import { glob } from 'glob'
import sharp from 'sharp'

//Fin de importaciones requeridad para imagenes

import { src, dest, watch, series } from 'gulp'
import * as dartSass from 'sass'
import gulpSass from 'gulp-sass'

import concat from 'gulp-concat'
import terser from 'gulp-terser'
import rename from 'gulp-rename'

const sass = gulpSass(dartSass)

const paths = {
    scss: 'src/scss/**/*.scss',
    js: 'src/js/**/*.js'
}

export function css( done ) {
    src(paths.scss, {sourcemaps: true})
        .pipe( sass({
            outputStyle: 'compressed'
        }).on('error', sass.logError) )
        .pipe( dest('./build/css', {sourcemaps: '.'}) );
    done()
}

export function js( done ) {
    src(paths.js)
      .pipe(concat('bundle.js'))
      .pipe(terser())
      .pipe(rename({ suffix: '.min' }))
      .pipe(dest('./build/js'))
    done()
}

export async function imagenes(done) {
    const srcDir = '/src/img';
    const buildDir = '/build/img';
    const images =  await glob('./src/img/**/*')

    images.forEach(file => {
        const relativePath = path.relative(srcDir, path.dirname(file));
        const outputSubDir = path.join(buildDir, relativePath);
        procesarImagenes(file, outputSubDir);
    });
    done();
}

function procesarImagenes(file, outputSubDir) {
    if (!fs.existsSync(outputSubDir)) {
        fs.mkdirSync(outputSubDir, { recursive: true })
    }
    const baseName = path.basename(file, path.extname(file))
    const extName = path.extname(file)

    if (extName.toLowerCase() === '.svg') {
        const outputFile = path.join(outputSubDir, `${baseName}${extName}`);
        fs.copyFileSync(file, outputFile);
    } else {
        const outputFile = path.join(outputSubDir, `${baseName}${extName}`);
        const outputFileWebp = path.join(outputSubDir, `${baseName}.webp`);
        const outputFileAvif = path.join(outputSubDir, `${baseName}.avif`);
        const options = { quality: 80 };

        sharp(file).jpeg(options).toFile(outputFile);
        sharp(file).webp(options).toFile(outputFileWebp);
        sharp(file).avif().toFile(outputFileAvif);
    }
}

export function dev() {
    watch( paths.scss, css );
    watch( paths.js, js );
watch('src/img/**/*.{png,jpg}', imagenes)
}

export default series( js, css, imagenes, dev )